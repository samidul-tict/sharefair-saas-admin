@extends('backend.layout.inner-app')
@section('title', 'Edit State | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header">
        <h1>Edit State</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header"><h4>State Details</h4></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.states.update', $state->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label>Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $state->name) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>State Code *</label>
                        <input type="text" name="state_code" class="form-control" value="{{ old('state_code', $state->state_code) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Country *</label>
                        <select name="country_id" class="form-control" required>
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->iso_alpha_2_code }}" {{ (old('country_code', $state->country_code) == $country->iso_alpha_2_code) ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label>Tax Percentage (%) *</label>
                        <input type="number" step="0.01" min="0" max="100" name="tax_percentage" class="form-control" value="{{ old('tax_percentage', $state->tax_percentage) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="rolled_out" value="0">
                            <input type="checkbox" class="custom-control-input" id="rolled_out" name="rolled_out" value="1" {{ old('rolled_out', $state->rolled_out) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="rolled_out">Rolled out</label>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $state->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.states.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
