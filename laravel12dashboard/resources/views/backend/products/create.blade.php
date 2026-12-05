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
                <div class="col-lg-8">
                <div class="card card-success card-outline mb-4">
                  <div class="card-header">
                    <div class="card-title">New Data Entry</div>
                  </div>
                  <div class="card-body">
                    <p class="text-secondary small">
                      
                    </p>
                    <form action="{{route('products.store')}}" method="post">
                          @csrf
                      <div class="mb-3">
                      
                        <label class="form-label" for="defaultEmail">Product Name</label>
                        <input type="text" name="name" class="form-control" id="defaultEmail" required />
                      </div>
                       <div class="mb-3">
                      
                        <label class="form-label" for="defaultEmail">Cateegroy Name</label>
                        <select name="category" id="" class="form-control">
                          
                          <option value="" selected disabled> Select category</option>
                          @foreach($cats as $cat)
                          <option value="{{$cat['id']}}" > {{$cat['cat_name']}} </option>
                          @endforeach
                        </select>
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product Details</label>
                        <textarea rows="6" type="text" name="details" class="form-control" id="defaultEmail" required> </textarea>
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultUrl">Quantity</label>
                        <input type="number" name="quantity" class="form-control" id="defaultUrl" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultUrl">Price</label>
                        <input type="number" name="price" class="form-control" id="defaultUrl" required />
                      </div>
                      <button class="btn btn-success" type="submit">
                        Submit 
                      </button>
                    </form>

                    

                  
                    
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