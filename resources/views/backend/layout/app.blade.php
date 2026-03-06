<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
<title>Share Fair</title>
<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('backend-assets/css/app.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend-assets/bundles/bootstrap-social/bootstrap-social.css') }}">
<!-- Template CSS -->
<link rel="stylesheet" href="{{ asset('backend-assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('backend-assets/css/components.css') }}">
<!-- Custom style CSS -->
<link rel="stylesheet" href="{{ asset('backend-assets/css/custom.css') }}">
<link rel="icon" type="image/x-icon" href="{{ asset('backend-assets/img/favicon.ico') }}?v=2" />
</head>

<body>
<div class="loader"></div>
<div id="app">
<section class="section">
<div class="container mt-5">
    <div class="row">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
            @yield('login')
        </div>
    </div>
</div>
</section>
</div>


<!-- General JS Scripts -->
<script src="{{ asset('backend-assets/js/app.min.js') }}"></script>
<!-- JS Libraies -->
<!-- Page Specific JS File -->
<!-- Template JS File -->
<script src="{{ asset('backend-assets/js/scripts.js') }}"></script>
<!-- Custom JS File -->
<script src="{{ asset('backend-assets/js/custom.js') }}"></script>
</body>
</html>