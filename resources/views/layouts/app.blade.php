<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'Library Management System') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <div id="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 text-center text-md-left">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none">
                        <h1 class="fw-bold mb-0">
                            <span class="text-success">Biblio</span><span class="text-dark">Tech</span>
                        </h1>
                    </a>
                </div>

                <div class="col-md-4">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa-solid fa-user"></i>
                            Hi {{ auth()->user()->name }}
                        </button>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="{{ route('change_password') }}">
                                <i class="fa-solid fa-key"></i> Change Password
                            </a>

                            <a class="dropdown-item" href="#"
                                onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                                <i class="fa-solid fa-right-from-bracket"></i> Log Out
                            </a>
                        </div>

                        <form method="post" id="logoutForm" action="{{ route('logout') }}">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="menubar">
        <div class="container">
            <nav class="modern-menu">
                <ul class="menu">
                    <li><a href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
                    <li><a href="{{ route('authors') }}"><i class="fa-solid fa-user-pen"></i> Authors</a></li>
                    <li><a href="{{ route('publishers') }}"><i class="fa-solid fa-building"></i> Publishers</a></li>
                    <li><a href="{{ route('categories') }}"><i class="fa-solid fa-layer-group"></i> Categories</a></li>
                    <li><a href="{{ route('books') }}"><i class="fa-solid fa-book"></i> Books</a></li>
                    <li><a href="{{ route('students') }}"><i class="fa-solid fa-user-graduate"></i> Reg Students</a></li>
                    <li><a href="{{ route('book_issued') }}"><i class="fa-solid fa-book-open-reader"></i> Book Issue</a></li>
                    <li><a href="{{ route('reports') }}"><i class="fa-solid fa-chart-column"></i> Reports</a></li>
                    <li><a href="{{ route('settings') }}"><i class="fa-solid fa-gear"></i> Settings</a></li>
                </ul>
            </nav>
        </div>
    </div>

    @yield('content')

    <div id="footer">
        <div class="container">
            <span>© Copyright {{ now()->format("Y") }} <a href="#!">supMYI 😎</a></span>
        </div>
    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>