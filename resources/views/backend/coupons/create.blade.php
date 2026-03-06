@extends('backend.layout.inner-app')
@section('title', 'Create Coupon | Share Fair')
@section('proxima')

<style>
.ck-editor__editable_inline {min-height: 300px;  /* You can adjust: 300px, 400px, etc. */}
</style>

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>New Coupon</h1>
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.coupons.index') }}">Coupon</a></li>
                    <li class="breadcrumb-item active" aria-current="page">New</li>
                </ol>
            </nav>
        </div>

        {{-- Buttons --}}
        <div class="d-flex align-items-center gap-2">
            <!--<a href="{{ route('admin.coupons.index') }}" class="btn btn-primary">-->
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
            <div class="card-header"><h4>Coupon Details</h4></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.coupons.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="form-group col-md-4 mb-3">
                            <label>Coupon Code *</label>
                            <input type="text" name="code" value="{{ old('code', $coupon->code ?? '') }}" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4 mb-3">
                            <label>Discount Type *</label>
                            <select name="discount_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="PERCENTAGE" {{ old('discount_type', $coupon->discount_type ?? '') == 'PERCENTAGE' ? 'selected' : '' }}>Percentage</option>
                                <option value="FIXED_AMOUNT" {{ old('discount_type', $coupon->discount_type ?? '') == 'FIXED_AMOUNT' ? 'selected' : '' }}>Flat</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4 mb-3">
                            <label>Discount Value *</label>
                            <input type="number" step="0.01" name="discount" value="{{ old('discount', $coupon->discount ?? '') }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 mb-3">
                            <label>User Use Limit *</label>
                            <input type="number" name="user_use_limit" value="{{ old('user_use_limit', $coupon->user_use_limit ?? '') }}" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4 mb-3">
                            <label>Start Date *</label>
                            <input type="date" name="start_date" value="{{ old('start_date', $coupon->start_date ?? '') }}" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4 mb-3">
                            <label>End Date *</label>
                            <input type="date" name="end_date" value="{{ old('end_date', $coupon->end_date ?? '') }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Policy</label>
                        <textarea name="policy" rows="5" class="form-control">{{ old('policy', $coupon->policy ?? '') }}</textarea>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} required>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#content'))
        .then(editor => {
            console.log('Editor initialized', editor);
        })
        .catch(error => {
            console.error(error);
        });
</script>

@endsection


