<header class="header-section header-nav bg-white">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg navbar-light cstm-navbar bg-white">
            <a class="navbar-brand" href="{{ url('/') }}"><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a>
            <button aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler"
                    data-target="#navbarSupportedContent" data-toggle="collapse" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse " id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">


                    @guest
                    <li><a href="{{ URL::to('login') }}" style="background-color: #5552e9; color:#fff;" class="btn btn-sign-in my-2 mx-2 px-3 py-2 my-sm-0">Help Hotline</a></li>
                    <li>
                        <a  href="{{ URL::to('login') }}" class="btn btn-sign-in my-2 mx-2 px-3 py-2 my-sm-0"  aria-haspopup="true" aria-expanded="false">Sign In</a>
                    </li>
                    @else
                    @if (auth()->user()->hasRole('patient'))
                    <li><a href="{{URL::to('help-hotline')}}" style="background-color: #5552e9; color:#fff;" class="btn btn-sign-in my-2 mx-2 px-3 py-2 my-sm-0">Help Hotline</a></li>
                    @endif
                    <li class="nav-item dropdown">
                   <a class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ auth()->user()->first_name ?? '' }} &nbsp;<img width="45px" height="45px" style="border-radius: 50%;" alt="User" src="{{ URL::to(auth()->user()->picture ?? 'html/assets/img/admin-avatar.svg')  }}"> </a>

                        <div class="dropdown-menu cstm-dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            @if(auth()->user()->hasRole('administrator') || auth()->user()->hasRole('agent'))
                            <a class="dropdown-item text-center" href="{{ URL::to('admin/dashboard') }}">Dashboard</a>
                            <a class="dropdown-item text-center" href="{{ URL::to('admin/help-hotline') }}">Tickets</a>
                            <a class="dropdown-item text-center" href="{{ URL::to('profile') }}">Profile</a>
                            @elseif(auth()->user()->hasRole('patient'))
                            <a class="dropdown-item text-center" href="{{ URL::to('profile') }}">My Profile</a>
                            <a class="dropdown-item text-center" href="{{ URL::to('my-files') }}">My Files</a>
                            <a class="dropdown-item text-center" href="{{URL::to('saved-selection')}}">Saved Searches</a>
                            @endif

                            <a class="dropdown-item text-center" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>

                        </div>
                    </li>
                    @endguest
                </ul>
                {{--<form class="form-inline my-2 my-lg-0 d-none">--}}
                    {{--<button class="btn btn-sign-in my-2 mx-2 px-3 py-2 my-sm-0" type="submit">Sign In</button>--}}
                    {{--<button class="btn btn-sign-up my-2 mx-2 px-3 py-2 my-sm-0" type="submit">Sign Up</button>--}}
                {{--</form>--}}

            </div>
        </nav>
    </div>
</header>
