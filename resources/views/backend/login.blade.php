@extends('backend.layout.app')
@section('title', 'Share Fair')
@section('login')

<div class="card card-primary">
    <div class="card-header"><h4>Login</h4></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.login.post') }}" class="needs-validation" novalidate="">
            @csrf
            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    tabindex="1"
                    required
                    autofocus>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @else
                    <div class="invalid-feedback">Please fill in your email</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <div class="d-block">
                    <label for="password" class="control-label">Password</label>
                    <div class="float-right"><a href="#" class="text-small">Forgot Password?</a></div>
                </div>
                <input
                    id="password"
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password"
                    tabindex="2"
                    required>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @else
                    <div class="invalid-feedback">Please fill in your password</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox"
                           name="remember"
                           class="custom-control-input"
                           id="remember-me"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="custom-control-label" for="remember-me">Remember Me</label>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">Login</button>
            </div>
        </form>
    </div>
</div>

@endsection