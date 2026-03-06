@extends('backend.layout.inner-app')
@section('title', 'Plan | Share Fair')
@section('proxima')

<style>
.ck-editor__editable_inline {min-height: 300px;  /* You can adjust: 300px, 400px, etc. */}
</style>

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>New Plan</h1>
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.plans.index') }}">Plan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">New</li>
                </ol>
            </nav>
        </div>

        {{-- Buttons --}}
        <div class="d-flex align-items-center gap-2">
            <!--<a href="{{ route('admin.plans.index') }}" class="btn btn-primary">-->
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
            <div class="card-header"><h4>Plan Details</h4></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.plans.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label>Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $plan->name ?? '') }}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Base Price</label>
                            <input type="number" name="base_price" step="0.01" class="form-control" value="{{ old('base_price', $plan->base_price ?? '') }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Selling Price</label>
                            <input type="number" name="selling_price" step="0.01" class="form-control" value="{{ old('selling_price', $plan->selling_price ?? '') }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Duration (Days)</label>
                            <input type="number" name="duration_in_days" class="form-control" value="{{ old('duration_in_days', $plan->duration_in_days ?? '') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $plan->description ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Policy</label>
                        <textarea name="policy" rows="4" class="form-control">{{ old('policy', $plan->policy ?? '') }}</textarea>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} required>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">Cancel</a>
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


