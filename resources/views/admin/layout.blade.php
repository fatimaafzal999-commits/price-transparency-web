<!doctype html>
<html lang="en">
<head>
    <title>@yield('title')</title>
    @include('admin._partials.head')
</head>

<body style="background: #f7f8fc !important;">
<nav class="navbar fixed-top navbar-expand-md  flex-md-nowrap p-0 admin-nav">
{{--    <a class="navbar-brand bg-sidebar col-sm-3 col-md-2 mr-0" href="{{ URL::to('admin/dashboard') }} "> <img alt="" src="{{ asset('html/assets/img/cc.png') }}"> &nbsp;Call Center Agent</a>--}}
    <a class="navbar-brand bg-sidebar col-sm-3 col-md-2 mr-0" href="{{ URL::to('/') }} ">
        <img width="90px" src="{{ URL::to('/html/assets/img/logo-white.svg') }}" alt="logo">
    </a>
    <ul class="navbar-nav px-3">

        <li class="nav-item dropdown">
            <a id="navbarDropdown" style="inline-size: max-content;" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                {{ Auth::user()->first_name . ' ' . Auth::user()->last_name }} <img alt="" style="border-radius: 50%;" width="50px" src="{{ asset(auth()->user()->picture ?? 'html/assets/img/admin-avatar.svg') }}">
            </a>

            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="{{ URL::to('update-password') }}">
                    Change Password
                </a>
                <a class="dropdown-item" href="{{ route('logout') }}"
                   onclick="event.preventDefault();
								 document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>


<div class="container-fluid">
    <div class="row">
        @include('admin._partials.sidebar')

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">

            @yield('content')
        </main>
    </div>
</div>

@include('admin._partials.scripts')
</body>
</html>
