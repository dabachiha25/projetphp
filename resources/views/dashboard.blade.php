@extends('layouts.app')

@section('content')
<div id="admin-content">
    <div class="container">

        <div class="row mb-4">
            <div class="col-md-12">
                <h2 class="admin-heading">
                    <i class="fa-solid fa-gauge-high text-success"></i>
                    Dashboard
                </h2>
            </div>
        </div>

        <div class="row">

            <!-- Authors -->
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-user-pen dashboard-icon"></i>
                        <h2>{{ $authors }}</h2>
                        <p>Authors</p>
                    </div>
                </div>
            </div>

            <!-- Publishers -->
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-building dashboard-icon"></i>
                        <h2>{{ $publishers }}</h2>
                        <p>Publishers</p>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-layer-group dashboard-icon"></i>
                        <h2>{{ $categories }}</h2>
                        <p>Categories</p>
                    </div>
                </div>
            </div>

            <!-- Books -->
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-book dashboard-icon"></i>
                        <h2>{{ $books }}</h2>
                        <p>Books</p>
                    </div>
                </div>
            </div>

            <!-- Students -->
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-user-graduate dashboard-icon"></i>
                        <h2>{{ $students }}</h2>
                        <p>Students</p>
                    </div>
                </div>
            </div>

            <!-- Issued Books -->
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-book-open-reader dashboard-icon"></i>
                        <h2>{{ $issued_books }}</h2>
                        <p>Issued Books</p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection