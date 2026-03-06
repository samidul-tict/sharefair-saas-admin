@extends('backend.layout.inner-app')
@section('title', 'Dashboard | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>Analytics Dashboard</h1>
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item">Home</li>
                </ol>
            </nav>
        </div>

        {{-- Buttons --}}
        <div class="d-flex align-items-center gap-2">
            <!--<a href="#" class="btn btn-outline-primary">-->
            <!--    <i class="fas fa-file-export mr-1"></i> Export-->
            <!--</a>-->
            <!--<a href="" class="btn btn-primary">-->
            <!--    <i class="fas fa-plus mr-1"></i> Add New-->
            <!--</a>-->
        </div>
    </div>
    <div class="section-body">
        <div class="row ">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="card">
                    <div class="card-statistic-4">
                        <div class="align-items-center justify-content-between">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                    <div class="card-content">
                                        <h5 class="font-15">New Booking</h5>
                                        <h2 class="mb-3 font-18">400</h2>
                                        <p class="mb-0">
                                            <span class="col-red">5%</span> Decrease
                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                    <div class="banner-img">
                                        <img src="{{ asset('backend-assets/img/banner/1.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="card">
                <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                    <div class="row ">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                            <h5 class="font-15"> Total Stories</h5>
                            <h2 class="mb-3 font-18">9</h2>
                            <!--<p class="mb-0"><span class="col-orange">09%</span> Decrease</p>-->
                        </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                            <img src="{{ asset('backend-assets/img/banner/2.png') }}" alt="">
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection