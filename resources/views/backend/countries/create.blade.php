@extends('backend.layout.inner-app')
@section('title', 'Create Country | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header">
        <h1>Create Country</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header"><h4>Country Details</h4></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.countries.store') }}">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="name">Name *</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="iso_alpha_2_code">ISO Alpha 2 Code *</label>
                        <input type="text" name="iso_alpha_2_code" id="iso_alpha_2_code" class="form-control" value="{{ old('iso_alpha_2_code') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="intl_dial_code">International Dial Code *</label>
                        <input type="text" name="intl_dial_code" id="intl_dial_code" class="form-control" value="{{ old('intl_dial_code') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="rolled_out" value="0">
                            <input type="checkbox" class="custom-control-input" id="rolled_out" name="rolled_out" value="1" {{ old('rolled_out', false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="rolled_out">Rolled out</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="true" {{ old('is_active', true) ? 'checked' : '' }} required>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
