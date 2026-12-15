
@extends('layouts.guest')

@section('title', 'Login - Furniro')

@section('content')
<style>
    .auth-section {
        background: #f9f1e7;
        min-height: 570px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .auth-card {
        background: white;
        width: 100%;
        max-width: 430px;
        padding: 40px;
        box-shadow: 0 5px 25px #00000012;
    }

    .auth-card h1 {
        text-align: center;
        margin-bottom: 10px;
    }

    .auth-card p {
        text-align: center;
        color: #777;
        margin-bottom: 30px;
    }

    .auth-card label {
        display: block;
        margin: 15px 0 8px;
    }

    .auth-card input {
        width: 100%;
        box-sizing: border-box;
        padding: 14px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .auth-card button {
        width: 100%;
        padding: 15px;
        margin-top: 25px;
        background: #b88e2f;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: bold;
    }

    .auth-card a {
        color: #b88e2f;
    }

    .error-alert {
        background: #f8d7da;
        color: #842029;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 5px;
    }
</style>

<section class="auth-section">
    <div class="auth-card">
        <h1>Welcome Back</h1>
        <p>Login to your Furniro account</p>

        @if(session('error'))
            <div class="error-alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('guest.login.process') }}" method="POST">
            @csrf

            <label>Username</label>
            <input
                type="text"
                name="username"
                placeholder="Enter your username"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">LOGIN</button>
        </form>

        <p style="margin-top:25px;">
            Don't have an account?
            <a href="{{ route('guest.register') }}">Register</a>
        </p>
    </div>
</section>
@endsection
