<div id="nav-container" class="sticky">
    <nav id="nav-top" class="nav-top">
        <nav-box>
            <ul>
                <li>
                    <h1 class="hamburger">☰</h1>
                </li>
            </ul>

            <!-- <ul style="flex: 0 0 auto;"> -->
            <ul>
                <li><a href="{{ url('/') }}"><img src="{{ asset('logo/legion.png') }}" width="234px" alt="legion logo"></a></li>
            </ul>

            <ul>
                @if (Route::has('login'))
                    @auth
                        <li><a href="{{ url('/account') }}" class="profile" href="#">{{ Auth::user()->name }}</a>
                            <ul>
                                <li><a href="{{ url('/account') }}">My Account</a></li>
                                <li><x-logout-button /></li>
                            </ul>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="btn-white">Log in</a></li>

                        @if (Route::has('register'))
                            <li><a href="{{ route('register') }}" class="btn-blue">Sign up</a></li>
                        @endif
                    @endauth
                @endif
            </ul>
        </nav-box>
    </nav>

    <nav id="nav-menu" class="nav-menu">
        <nav-box>
            <ul>
                <li><a href="/sets/expansion">Sets</a></li>
            </ul>
            
            <!-- <ul>
                <li><input id="search" type="search" value="" placeholder="Search…"></li>
            </ul> -->
        </nav-box>
    </nav>
</div>