 <div class="sidenav-menu">

            <!-- Brand Logo -->
            <a href="{{ route('reparations.index') }}" class="logo">
                <span class="logo-light">
                    <div class="jin-garage d-flex align-items-center">
                        <span class="logo-lg me-1"><img src="{{ asset('assets/images/jin.png') }}" alt="jin"></span>
                        <span class="logo-lg"><img src="{{ asset('assets/images/garage.png') }}" alt="garage"></span>
                    </div>
                </span>

               {{--  <span class="logo-dark">
                    <span class="logo-lg"><img src="{{ asset('assets/images/logo.png') }}" alt="logo"></span>
                    <span class="logo-sm text-center"><img src="{{ asset('assets/images/garage.png') }}" alt="garage"></span>
                </span> --}}
            </a>

            <!-- Sidebar Hover Menu Toggle Button -->
            <button class="button-sm-hover">
                <i class="ti ti-circle align-middle"></i>
            </button>

            <!-- Full Sidebar Menu Close Button -->
            <button class="button-close-fullsidebar">
                <i class="ti ti-x align-middle"></i>
            </button>

            <div data-simplebar>

                <!--- Sidenav Menu -->
                <ul class="side-nav">

                    <li class="side-nav-item">
                        <a href="{{route('home')}}" class="side-nav-link">
                            <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                            <span class="menu-text"> Dashboard </span>
                            <span class="badge bg-success rounded-pill"></span>
                        </a>
                    </li>

                    <li class="side-nav-title mt-2">Gestion des réparations</li>

                    <li class="side-nav-item">
                        <a href="{{ route('reparations.index') }}" class="side-nav-link">
                            <span class="menu-icon"><img src="{{asset('assets/images/Ricon.png')}}" alt="" width="40px" height="60px"></span>
                            <span class="menu-text"> Réparations </span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('techniciens.index') }}" class="side-nav-link">
                            <span class="menu-icon"><img src="{{asset('assets/images/Ticon.png')}}" alt="" width="40px" height="60px"></span>
                            <span class="menu-text"> Techniciens </span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('vehicles.index') }}" class="side-nav-link">
                            <span class="menu-icon"><img src="{{asset('assets/images/Vicon.png')}}" alt="" width="40px" height="60px"></span>
                            <span class="menu-text"> Véhicules </span>
                        </a>
                    </li>

                   
                <div class="clearfix"></div>
            </div>
        </div>