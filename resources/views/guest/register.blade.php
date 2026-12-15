
@extends('layouts.guest')

@section('title', 'Register - Furniro')

@section('content')
<style>
    .auth-section {
        background: #f9f1e7;
        min-height: 620px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    .auth-card {
        background: white;
        width: 100%;
        max-width: 450px;
        padding: 40px;
        box-shadow: 0 5px 25px #00000012;
    }
    .auth-card h1 { text-align: center; margin-bottom: 10px; }
    .auth-card p { text-align: center; color: #777; margin-bottom: 25px; }
    .auth-card label { display: block; margin: 13px 0 7px; }
    .auth-card input {
        width: 100%;
        box-sizing: border-box;
        padding: 13px;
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
    .auth-card a { color: #b88e2f; }
</style>

<section class="auth-section">
    <div class="auth-card">
        <h1>Create Account</h1>
        <p>Join Furniro and discover your style</p>

        <form action="#" method="POST">
            @csrf

            <label>Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Create password" required>

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Confirm password" required>

            <button type="submit">CREATE ACCOUNT</button>
        </form>

        <p style="margin-top:25px;">
            Already have an account?
            <a href="{{ route('guest.login') }}">Login</a>
        </p>
    </div>
</section>
@endsection
