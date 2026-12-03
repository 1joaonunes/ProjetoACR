@extends('layouts.loja_jogos')

@section('content')
<h1>{{ isset($categoria) ? 'Editar Categoria' : 'Criar Categoria' }}</h1>

<form id="createCategoryForm" method="POST" action="{{ isset($categoria) ? route('categories.update', $categoria->id) : route('categories.store') }}">
    @csrf
    @if(isset($categoria))
        @method('PUT')
    @endif

    <div class="formGroup">
        <label for="name">Nome da Categoria</label>
        <input id="name" name="name" type="text" placeholder="Nome da Categoria" value="{{ old('name', $categoria->Name ?? '') }}" required autofocus>
    </div>

    <div class="formButtons">
        <a href="{{ route('categories.index') }}" class="button btn-secondary">Voltar</a>
        <div class="button btn-success" onclick="submitForm('createCategoryForm')">Gravar</div>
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
