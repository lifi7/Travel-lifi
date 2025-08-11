<header id="header" class="header d-flex align-items-center fixed-top " style="margin-bottom: 30px;">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <img src="{{ asset('assets/img/logos/Mask group.png') }}" alt="Logo">
            {{-- <h1 class="sitename">Arsha</h1> --}}
        </a>

        @guest
        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="#hero" class="active">Beranda</a></li>
                <li><a href="#services">Cara Pemesanan</a></li>
                <li><a href="#pricing">Jadwal Perjalanan</a></li>
                <li><a href="{{ route('login') }}" class="btn btnprimary px-3 py-2 rounded-pill">Login</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
        @endguest
        @auth
        <nav id="navmenu" class="navmenu">
            <ul>
                <li>
                    <a href="{{route('home')}}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{route('pemesanan')}}" class="{{ request()->routeIs('pemesanan') ? 'active' : '' }}">
                        Pemesanan
                    </a>
                </li>
                <li>
                    <a href="{{route('pesanan.index')}}" class="{{ request()->routeIs('pesanan.index') ? 'active' : '' }}">
                        Riwayat Pemesanan
                    </a>
                </li>
                <li>
                    <a href="{{route('berita.index')}}" class="{{ request()->routeIs('berita.index') ? 'active' : '' }}">
                        Berita
                    </a>
                </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    
        <a class="btn-getstarted d-flex align-items-center gap-2" href="{{route('profile.index')}}">
            <img src="{{ Auth::user()->img ? asset('storage/' . Auth::user()->img) : asset('assets/img/profile.jpg') }}"
                alt="User Profile" class="user-photo">
            <span>{{ Auth::user()->name }}</span>
        </a> 
        @endauth
    </div>
</header>