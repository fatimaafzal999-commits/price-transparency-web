<nav class="col-md-2 d-none d-md-block bg-sidebar sidebar">
    <div class="sidebar-sticky mt-3">
        <ul class="nav flex-column sidebar-nav">
            @php 
                $user = auth()->user();
            @endphp

            @if($user->isAbleTo('dashboard-read'))
            <li class="nav-item">
                <a class="nav-link" href="{{ URL::to(routeDecider().'/dashboard') }}">
                <span data-feather="home"></span>
                Dashboard <span class="sr-only">(current)</span>
                </a>
            </li>
            @endif 

            @if($user->isAbleTo('users-read'))
            <li class="nav-item">
                <a class="nav-link" href="{{ URL::to('/admin/user') }}">
                Users
                </a>
            </li>
            <br><br><br>
            <li class="nav-item">
                <a class="nav-link" href="{{ URL::to('/admin/agents') }}">
                    <span data-feather="users"></span>
                    Agents
                </a>
            </li>
            @endif
           

      

            <li class="nav-item">
                <a class="nav-link collapsed text-truncate" href="#submenu1" data-toggle="collapse" data-target="#submenu1"><span class="d-none d-sm-inline">Tickets</span></a>
                <div class="collapse" id="submenu1" aria-expanded="false">
                    <ul class="flex-column nav">
                        <li class="nav-item"><a class="nav-link" href="{{ URL::to(routeDecider().'/help-hotline') }}"><span class="pl-2">All Tickets</span></a></li>
                        @if($user->hasRole('agent'))
                        <li class="nav-item"><a class="nav-link" href="{{ URL::to(routeDecider().'/help-hotline/assigned') }}"><span class="pl-2">Tickets - Assigned By Admin</span></a></li>
                        @endif
                    </ul>
                </div>
            </li>
    </div>
</nav>