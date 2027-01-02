@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <h1 class="mt-2 fw-bold">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>

    <div class="row ">

        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div>Total Products</div>
                    <div class="display-6 fw-bold">{{ $totalProducts }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="/products">View Details</a>
                    <div class="small text-white">&raquo;</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div>Total Users</div>
                    <div class="display-6 fw-bold">{{ $totalUsers }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" >View Details</a>
                    <div class="small text-white">&raquo;</div>
                </div>
            </div>
        </div>
     <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div>Total Orders</div>
                    <div class="display-6 fw-bold">{{ $totalUsers }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white">&raquo;</div>
                </div>
            </div>
        </div>
    </div>
@endsection