
@extends('auth.layout.auth-layout')


@section('auth-content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="auth-bg d-flex min-vh-100 justify-content-center align-items-center">
        <div class="row g-0 justify-content-center w-100 m-xxl-5 px-xxl-4 m-3">
            <div class="col-xl-4 col-lg-5 col-md-6">
                <div class="card overflow-hidden text-center h-100 p-xxl-4 p-3 mb-0">
                    <a href="index.html" class="auth-brand mb-3">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="dark logo" height="50" class="logo-dark">
                        <img src="{{ asset('assets/images/garage.png') }}" alt="logo light" height="50px" class="logo-dark">
                    </a>

                    <h4 class="fw-semibold mb-2">Welcome to Garage Admin</h4>

                    {{-- <p class="text-muted mb-4">Enter your name , email address and password to access account.</p> --}}

                    <form action="{{ route('registration') }}" class="text-start mb-3" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Your Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name"
                             value="{{ old('name') }}">
                            @error('name')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- <div class="mb-3">
                            <label class="form-label" for="contact">Your Contact</label>
                            <input type="text" id="contact" name="contact" class="form-control"
                                placeholder="Enter your contact">
                            @error('contact')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="example-profession">Your Profession</label>
                            <input type="text" id="profession" name="profession" class="form-control"
                                placeholder="Enter your profession">
                            @error('profession')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div> --}}

                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email">
                            @error('email')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password">
                            @error('password')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit">Sign Up</button>
                        </div>
                    </form>

                    <p class="text-danger fs-14 mb-4">Already have an account? <a href="{{ route('login') }}"
                            class="fw-semibold text-dark ms-1">Login !</a></p>

                    <p class="fs-13 fw-semibold">Or Sign Up with Social</p>

                    {{-- <div class="d-flex justify-content-center gap-2 mb-3">
                        <aa href="#!" class="btn btn-soft-danger avatar-lg"><i
                                class="ti ti-brand-google-filled fs-24"></i></a>
                            <a href="#!" class="btn btn-soft-success avatar-lg"><i class="ti ti-brand-apple fs-24"></i></a>
                            <a href="#!" class="btn btn-soft-primary avatar-lg"><i
                                    class="ti ti-brand-facebook fs-24"></i></a>
                            <a href="#!" class="btn btn-soft-info avatar-lg"><i class="ti ti-brand-linkedin fs-24"></i></a>
                    </div> --}}

                    <p class="mt-auto mb-0">
                        <script>document.write(new Date().getFullYear())</script> © Jin Garage Admin - By <span
                            class="fw-bold text-decoration-underline text-uppercase text-reset fs-12">Sung JinWoo</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection