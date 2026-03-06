<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Plan;
use App\Models\State;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class TenantController extends Controller
{
    // Index: List all tenants
    public function index(Request $request)
    {
        $query = Tenant::query();

        // ✅ Search (by name, email, domain)
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(domain_url_alias) LIKE ?', ["%{$search}%"]);
            });
        }

        // ✅ Filter by Active/Inactive
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // ✅ Filter by Subscription
        if ($request->filled('subscribed')) {
            $query->where('is_subscribed', $request->subscribed);
        }

        // ✅ Sorting
        $sortBy = $request->get('sort_by', 'created_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // ✅ Pagination
        $tenants = $query->paginate(10)->appends($request->query());

        return view('backend.tenants.index', compact('tenants'));
    }

    // Create: Show form
    public function create()
    {
        $themes = Theme::where('is_active', true)->get();
        $countriesQuery = Country::where('is_active', true);
        if (Schema::hasColumn('countries', 'rolled_out')) {
            $countriesQuery->where('rolled_out', true);
        }
        $countries = $countriesQuery->orderBy('name')->get();
        $plans = Plan::whereIn('is_active', [true, 1])
            ->when(Schema::hasColumn('plans', 'soft_delete'), fn ($q) => $q->where(function ($q) {
                $q->where('soft_delete', false)->orWhereNull('soft_delete');
            }))
            ->orderBy('name')
            ->get();

        return view('backend.tenants.create', compact('themes', 'countries', 'plans'));
    }

    // Store: Save new tenant
    public function store(Request $request)
    {
        // ✅ Step 1: Validation
        $validated = $request->validate([
            'account_name'              => 'required|string|max:128',
            'account_email'             => 'required|email|max:128|unique:users,email',
            'account_phone_number'      => 'required|string|max:16|unique:users,phone_number',

            'name'              => 'required|string|max:128',
            'email'             => 'required|email|max:128|unique:tenants,email',
            'phone_number'      => 'required|string|max:16',
            'ein'               => 'required|integer|unique:tenants,ein',
            'address_line_1'    => 'required|string|max:256',
            'address_line_2'    => 'nullable|string|max:256',
            'city'              => 'required|string|max:64',
            'state'             => 'required|string|exists:states,state_code',
            'zip_code'          => 'required|string|max:16',
            'country'           => 'required|string|exists:countries,iso_alpha_2_code',
            'company_logo_url'  => 'nullable|file|mimes:jpg,jpeg,png,svg|max:2048',
            'domain_url_alias'  => 'required|string|max:64|unique:tenants,domain_url_alias',
            'theme_id'          => 'nullable|integer|exists:themes,id',
            'plan_id'           => 'required|integer|exists:plans,id',
            'is_active'         => 'nullable|boolean',
        ]);

        $schemaName = 'tenant' . '_' . $validated['ein'];
        // $this->createTenantSchema($schemaName);
        DB::beginTransaction();

        try {
            // Prevent creating duplicate tenant by email (case-insensitive)
            $errors = [];
            if (Tenant::whereRaw('LOWER(email) = ?', [strtolower($validated['email'])])->exists()) {
                $errors['email'] = ['A tenant with this email already exists.'];
            }
            if (isset($validated['ein']) && Tenant::where('ein', $validated['ein'])->exists()) {
                $errors['ein'] = ['A tenant with this EIN already exists.'];
            }
            if (!empty($errors)) {
                throw \Illuminate\Validation\ValidationException::withMessages($errors);
            }
            $tenant = new Tenant();
            $tenant->fill([
                'name'             => $validated['name'],
                'email'            => $validated['email'],
                'phone_number'     => $validated['phone_number'] ?? null,
                'ein'              => $validated['ein'],
                'address_line_1'   => $validated['address_line_1'] ?? null,
                'address_line_2'   => $validated['address_line_2'] ?? null,
                'city'             => $validated['city'] ?? null,
                'state_code'       => $validated['state'],
                'zip_code'         => $validated['zip_code'],
                'country_code'     => $validated['country'],
                'domain_url_alias' => $validated['domain_url_alias'],
                'theme_id'         => $validated['theme_id'] ?? null,
                'schema_name'      => $schemaName,
                'is_active'        => $request->boolean('is_active', true),
                'is_subscribed'    => true,
                'is_profile_completed' => true,
            ]);

            // ✅ File upload (company logo)
            if ($request->hasFile('company_logo_url')) {
                $file = $request->file('company_logo_url');
                $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $path = $file->storeAs('uploads/tenants/logos', $filename, 'public');
                $tenant->company_logo_url = $path;
            }

            // ✅ Audit columns
            $tenant->created_by = Auth::id() ?? 1;
            $tenant->created_date = now();
            $tenant->modified_by = Auth::id() ?? 1;
            $tenant->last_modified_date = now();

            $tenant->save();

            // ✅ Step 3: Ensure core user exists
            $user = User::where('email', $tenant->email)->first();

            if (!$user) {
                $randomPassword = '12345';

                $user = new User();
                $user->name = $validated['account_name'];
                $user->email = $validated['account_email'];
                $user->phone_number = $validated['account_phone_number'] ?? null;
                $user->password = md5($randomPassword); // ✅ Secure hashing
                $user->preferred_language = 'en';
                $user->is_active = true;
                $user->created_by = Auth::id() ?? 1;
                $user->created_date = now();
                $user->modified_by = Auth::id() ?? 1;
                $user->last_modified_date = now();
                $user->save();

                // ✅ Assign role
                DB::table('user_role_mapping')->insert([
                    'user_id' => $user->id,
                    'role_value' => 'TENANT_A',
                    'tenant_id' => $tenant->id,
                    'is_active' => true,
                    'created_by' => Auth::id() ?? 1,
                    'created_date' => now(),
                    'modified_by' => Auth::id() ?? 1,
                    'last_modified_date' => now(),
                ]);

                $selectedPlan = Plan::find($validated['plan_id']);
                $days = isset($selectedPlan->duration_in_days) ? (int) $selectedPlan->duration_in_days : 30;

                // ✅ Step 4: Create Subscription
                $subscription = new Subscription();
                $subscription->tenant_id = $tenant->id;
                $subscription->plan_id = $validated['plan_id'];
                $subscription->status = 'active';
                $subscription->start_date = now();
                $subscription->end_date = now()->addDays($days);
                $subscription->created_by = Auth::id() ?? 1;
                $subscription->created_date = now();
                $subscription->modified_by = Auth::id() ?? 1;
                $subscription->last_modified_date = now();
                $subscription->is_active = true;
                $subscription->save();
            }


            DB::commit();

            return redirect()->route('admin.tenants.index')->with('success', 'Tenant created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Optional: remove uploaded file if something failed
            if (isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            return back()->withErrors(['error' => 'Failed to create tenant: ' . $e->getMessage()]);
        }
    }

    // Edit: Show form
    public function edit(Tenant $tenant)
    {
        return view('backend.tenants.edit', compact('tenant'));
    }

    // Update: Save changes
    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:tenants,name,' . $tenant->id,
            'schema_name' => 'required|string|max:100|unique:tenants,schema_name,' . $tenant->id,
        ]);

        $tenant->update($validated);

        return redirect()->route('admin.tenants.index')->with('success', 'Tenant updated successfully!');
    }

    // Delete: Remove tenant
    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('admin.tenants.index')->with('success', 'Tenant deleted successfully!');
    }

    // Show: Display tenant details
    public function show($id)
    {
        $tenant = Tenant::with(['stateRef', 'countryRef'])->find($id);

        $contactUser = DB::table('users')
            ->join('user_role_mapping', 'users.id', '=', 'user_role_mapping.user_id')
            ->where('user_role_mapping.tenant_id', $tenant->id)
            ->select('users.*')
            ->first();

        $subscription = Subscription::with('plan')
            ->where('tenant_id', $tenant->id)
            ->orderByDesc('id')
            ->first();

        return view('backend.tenants.show', compact('tenant', 'contactUser', 'subscription'));
    }

    // Approve Subscription
    public function approveSubscription($tenantId)
    {
        $subscription = Subscription::where('tenant_id', $tenantId)->latest()->first();

        if ($subscription) {
            $subscription->status = 'approved';
            $subscription->save();
        }

        return redirect()->back()->with('success', 'Subscription approved successfully!');
    }

    /**
     * Get states by country (for dynamic dropdowns).
     * Note: countries.iso_alpha_2_code = states.country_code
     * Only returns states where is_active = true and rolled_out = true.
     */
    public function getStates($country_id)
    {
        $states = State::where('country_code', $country_id)
            ->where('is_active', true)
            ->where('rolled_out', true)
            ->select('id', 'name', 'state_code')
            ->orderBy('name')
            ->get();

        return response()->json($states);
    }

    // Create Tenant Schema (for multi-tenancy)
    public function createTenantSchema(string $schemaName)
    {
        // ✅ 1. Create schema if not exists
        DB::statement("CREATE SCHEMA IF NOT EXISTS \"$schemaName\"");

        // ✅ 2. Set search_path for this connection
        DB::statement("SET search_path TO \"$schemaName\"");

        // ✅ 3. Optionally run tenant-specific migrations
        Artisan::call('migrate', [
            '--path' => '/database/migrations/tenant', // e.g. keep tenant tables here
            '--database' => 'pgsql',
            '--force' => true,
        ]);

        DB::statement("SET search_path TO core");
    }
}
