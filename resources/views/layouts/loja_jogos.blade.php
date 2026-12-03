<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/style.css">
    <script src="https://upload-widget.cloudinary.com/global/all.js" type="text/javascript"></script>
    <title>Loja de Jogos</title>
</head>
<body>
    @stack('scripts')
    <div id="header">
        <div id="headerLeft">
            <h1><a href="{{ route('home') }}">Loja de Jogos</a></h1>
            <nav id="mainNav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'navActive' : '' }}">Início</a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.index') ? 'navActive' : '' }}">Jogos</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'navActive' : '' }}">Contacto</a>
            </nav>
        </div>
        <div id="userBox">
            @auth
                <div class="userGreeting">Olá, <a href="{{ route('dashboard') }}" style="color: #63b3ed; text-decoration: none;">{{ Auth::user()->name }}</a></div>
                <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="margin: 0; padding: 0; background: none; border: none; box-shadow: none;">
                    @csrf
                    <div class="button btn-secondary" onclick="submitForm('logoutForm')">Sair</div>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="button">Entrar</a>
            @endguest
        </div>
    </div>
    <div id="content">
        @yield('content')
    </div>
    <div id="footer">
        João Nunes - 2026
    </div>
    <script src="/js/script.js"></script>
</body>
</html>
