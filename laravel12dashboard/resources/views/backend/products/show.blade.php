@extends('backend.layouts.app')
@section('main')
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Sample</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-lg-6">
                   

                </div>
                               <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <span class="badge {{ $product['quantity'] > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $product['quantity'] > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                
                            <h2 class="mt-3 mb-2">{{ $product['name'] }}</h2>
                            <p class="text-body-secondary mb-4">
                                {{ $product['description'] ?: 'No description available.' }}
                            </p>
                
                            <hr>
                
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-body-secondary">Price</span>
                                <strong>{{ $product['price'] }}</strong>
                            </div>
                
                            <div class="d-flex justify-content-between">
                                <span class="text-body-secondary">Quantity</span>
                                <strong>{{ $product['quantity'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Row-->
            <!--begin::Row-->

            <!-- /.row (main row) -->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>

@endsection