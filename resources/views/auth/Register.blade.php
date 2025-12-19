@extends('layouts.app')

@section('title', 'Register')

@section('content')

@if(session('register_success'))
<!-- Popup Overlay -->
<div id="successPopup" style="
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
">
    <!-- Popup Box -->
    <div style="
        background: #fff;
        padding: 30px;
        width: 350px;
        text-align: center;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
    ">
        <h4 style="color: green;">Success</h4>
        <p>{{ session('register_success') }}</p>
        <p style="font-size: 14px; color: #555;">
            Redirecting to login page...
        </p>
    </div>
</div>

<script>
    setTimeout(function () {
        window.location.href = "{{ route('login') }}";
    }, 2000);
</script>
@endif

<section class="register_section layout_padding">
    <div class="container">

        <div class="heading_container heading_center">
            <h2>Create Account</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="box p-4 shadow">

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group mb-3">
                            <label>Full Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Confirm Password</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Create Account
                        </button>

                        <p class="mt-3 text-center">
                            Already have an account?
                            <a href="{{ route('login') }}">Login</a>
                        </p>

                    </form>

                </div>
            </div>
        </div>

    </div>
</section>

@endsection