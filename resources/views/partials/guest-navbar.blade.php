
<style>
    .furniro-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 22px 7%;
        background: white;
        font-family: Arial, sans-serif;
    }
    .furniro-logo {
        font-size: 27px;
        font-weight: bold;
        color: #222;
        text-decoration: none;
    }
    .furniro-links {
        display: flex;
        gap: 30px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .furniro-links a {
        color: #222;
        text-decoration: none;
        font-weight: 500;
    }
    .furniro-links a:hover { color: #b88e2f; }
    @media(max-width:600px) {
        .furniro-nav { flex-direction: column; gap: 18px; }
        .furniro-links { gap: 15px; }
    }
</style>

<header class="furniro-nav">
    <a class="furniro-logo" href="{{ route('guest.index') }}">Furniro.</a>
    <ul class="furniro-links">
        <li><a href="{{ route('guest.index') }}">Home</a></li>
        <li><a href="{{ route('guest.index') }}#products">Shop</a></li>
        <li><a href="{{ route('guest.login') }}">Login</a></li>
        <li><a href="{{ route('guest.register') }}">Register</a></li>
    </ul>
</header>
