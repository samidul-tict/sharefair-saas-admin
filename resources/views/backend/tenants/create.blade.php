@extends('backend.layout.inner-app')
@section('title', 'Create Tenant | Share Fair')
@section('proxima')

    <section class="section">
        <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h1>New Tenant</h1>
                {{-- Breadcrumb --}}
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.tenants.index') }}">Tenant</a></li>
                        <li class="breadcrumb-item active" aria-current="page">New</li>
                    </ol>
                </nav>
            </div>

            {{-- Buttons --}}
            <div class="d-flex align-items-center gap-2">
                <!--<a href="{{ route('admin.tenants.index') }}" class="btn btn-primary">-->
                <!--    <i class="fas fa-plus mr-1"></i> Back-->
                <!--</a>-->
            </div>
        </div>
        <div class="section-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    <p>* fields are required.</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.tenants.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-4 mb-3">
                                <label>Admin Name *</label>
                                <input type="text" name="account_name" class="form-control" value="{{ old('account_name') }}" required>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label>Admin Email *</label>
                                <input type="email" name="account_email" class="form-control" value="{{ old('account_email') }}" required>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label>Admin Phone Number *</label>
                                <input type="text" name="account_phone_number" class="form-control" value="{{ old('account_phone_number') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4 mb-3">
                                <label>Business Name *</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label>Business Email *</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label>Business Phone Number *</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label>EIN *</label>
                                <input type="text" name="ein" class="form-control" value="{{ old('ein') }}" required>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label>Domain URL Alias *</label>
                                <input type="text" name="domain_url_alias" class="form-control" value="{{ old('domain_url_alias') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Address Line 1 *</label>
                                <input type="text" name="address_line_1" class="form-control" value="{{ old('address_line_1') }}" required>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Address Line 2</label>
                                <input type="text" name="address_line_2" class="form-control" value="{{ old('address_line_2') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-3">
                                <label>Country *</label>
                                <select id="country" name="country" class="form-control" required>
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->iso_alpha_2_code }}" {{ old('country') == $country->iso_alpha_2_code ? 'selected' : '' }}>{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>State *</label>
                                <select id="state" name="state" class="form-control" required>
                                    <option value="">Select State</option>
                                </select>
                            </div>

                            <div class="form-group col-md-3">
                                <label>City *</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Zip Code</label>
                                <input type="text" name="zip_code" class="form-control" value="{{ old('zip_code') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Theme</label>
                                <select name="theme_id" class="form-control">
                                    <option value="">Select Theme</option>
                                    @foreach($themes as $theme)
                                        <option value="{{ $theme->id }}" {{ old('theme_id') == $theme->id ? 'selected' : '' }}>{{ $theme->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Company Logo</label>
                                <input type="file" name="company_logo_url" class="form-control" value="{{ old('company_logo_url') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Plan *</label>
                                <select name="plan_id" class="form-control" required>
                                    <option value="">Select Plan</option>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active"
                                        value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Active</label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const countryDropdown = document.getElementById('country');
                const stateDropdown = document.getElementById('state');
                const oldCountry = @json(old('country'));
                const oldState = @json(old('state'));

                function loadStates(countryId, selectStateCode) {
                    stateDropdown.innerHTML = '<option value="">Loading...</option>';
                    if (!countryId) {
                        stateDropdown.innerHTML = '<option value="">Select State</option>';
                        return Promise.resolve();
                    }
                    return fetch(`/admin/get-states/${countryId}`)
                        .then(response => response.json())
                        .then(data => {
                            stateDropdown.innerHTML = '<option value="">Select State</option>';
                            data.forEach(state => {
                                const opt = document.createElement('option');
                                opt.value = state.state_code;
                                opt.textContent = state.name;
                                if (selectStateCode && state.state_code == selectStateCode) {
                                    opt.selected = true;
                                }
                                stateDropdown.appendChild(opt);
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching states:', error);
                            stateDropdown.innerHTML = '<option value="">Select State</option>';
                        });
                }

                countryDropdown.addEventListener('change', function () {
                    loadStates(this.value, null);
                });

                // On load: if we have old country/state (validation error), repopulate state dropdown
                if (oldCountry) {
                    loadStates(oldCountry, oldState);
                }
            });
        </script>
    @endpush
@endsection