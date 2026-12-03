@extends('layouts.loja_jogos')

@section('content')
<h1>Entrar</h1>
<form id="loginForm" method="POST" action="{{ route('login') }}">
    @csrf
    <div class="formGroup">
        <label for="email">Endereço de email</label>
        <input id="email" name="email" type="email" placeholder="Endereço de Email" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="formGroup">
        <label for="password">Senha</label>
        <input id="password" name="password" type="password" placeholder="Senha" required>
    </div>

    <div class="loginButtons">
        <a href="{{ route('products.index') }}" class="button btn-secondary">Voltar</a>
        <a href="{{ route('register') }}" class="button btn-secondary">Registo</a>
        <div class="button" onclick="submitForm('loginForm')">Entrar</div>
    </div>

    @if (count($errors) > 0)
        <div class="errorList">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
</form>
@endsection
