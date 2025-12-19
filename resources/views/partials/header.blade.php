<header class="header_section">
    <nav class="navbar navbar-expand-lg custom_nav-container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span>Giftos</span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav">
                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('shop') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                </li>

                <li class="nav-item {{ request()->routeIs('why') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('why') }}">Why Us</a>
                </li>

                <li class="nav-item {{ request()->routeIs('testimonial') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('testimonial') }}">Testimonial</a>
                </li>

                <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                </li>
            </ul>

            <div class="user_option">

                @guest
                    <!-- If user NOT logged in -->
                    <a href="{{ route('login') }}">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <span>Login</span>
                    </a>

                   <a href="{{ route('register') }}" class="ml-3">
                        <i class="fa fa-user-plus" aria-hidden="true"></i>
                        <span>Register</span>
                    </a>

                @endguest

                @auth
                    <!-- If user is logged in -->
                    <a href="#">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <span>{{ Auth::user()->name }}</span>
                    </a>

                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="ml-3">
                        <i class="fa fa-sign-out" aria-hidden="true"></i>
                        <span>Logout</span>
                    </a>

                    <!-- Logout Form -->
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth

                <a href="#" class="ml-3">
                    <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                </a>

                <form class="form-inline">
                    <button class="btn nav_search-btn" type="submit">
                        <i class="fa fa-search" aria-hidden="true"></i>
                    </button>
                </form>
            </div>

        </div>
    </nav>
</header>
