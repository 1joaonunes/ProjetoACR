@extends('layouts.loja_jogos')

@section('content')
<h1>Registo</h1>
<form id="registerForm" method="POST" action="{{ route('register') }}">
    @csrf
    <div class="formGroup">
        <label for="name">Nome</label>
        <input id="name" name="name" type="text" placeholder="Nome" value="{{ old('name') }}" required autofocus>
    </div>
    <div class="formGroup">
        <label for="email">Endereço de email</label>
        <input id="email" name="email" type="email" placeholder="Endereço de Email" value="{{ old('email') }}" required>
    </div>
    <div class="formGroup">
        <label for="password">Senha</label>
        <input id="password" name="password" type="password" placeholder="Senha" required>
    </div>
    <div class="formGroup">
        <label for="password_confirmation">Confirmar senha</label>
        <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirmar senha" required>
    </div>

    <div class="loginButtons">
        <a href="{{ route('products.index') }}" class="button btn-secondary">Voltar</a>
        <a href="{{ route('login') }}" class="button btn-secondary">Entrar</a>
        <div class="button" onclick="submitForm('registerForm')">Registar</div>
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
