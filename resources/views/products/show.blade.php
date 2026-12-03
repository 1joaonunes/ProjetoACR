@extends('layouts.loja_jogos')

@section('content')
<h1>Detalhes do Produto</h1>
<div id="detailsBox">
    @auth
        @if(Auth::user()->isAdmin)
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-bottom: 1rem;">
                <a href="{{ route('products.edit', $produto->id) }}" class="iconButton" title="Editar {{ $produto->Name }}">
                    <svg fill="#000000" width=60% !important; viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <title>pencil</title> <path d="M0 32l12-4 20-20-8-8-20 20zM4 28l2.016-5.984 4 4zM8 20l12-12 4 4-12 12z"></path> </g></svg>
                </a>
                <form id="deleteForm{{ $produto->id }}" action="{{ route('products.destroy', $produto->id) }}" method="POST" style="display:inline; margin:0; padding:0; background:none; border:none; box-shadow:none;">
                    @csrf
                    @method('DELETE')
                    <div class="iconButton" onclick="submitForm('deleteForm{{ $produto->id }}')" title="Eliminar {{ $produto->Name }}">
                    <svg fill="#000000" width=60% !important; viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <path d="M20 6h-3.155a.949.949 0 0 0-.064-.125l-1.7-2.124A1.989 1.989 0 0 0 13.519 3h-3.038a1.987 1.987 0 0 0-1.562.75l-1.7 2.125A.949.949 0 0 0 7.155 6H4a1 1 0 0 0 0 2h1v11a2 2 0 0 0 1.994 2h10.011A2 2 0 0 0 19 19V8h1a1 1 0 0 0 0-2zm-9.519-1h3.038l.8 1H9.681zm6.524 14H7V8h10z"></path> <path d="M14 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1zM10 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1z"></path> </g></svg>
                    </div>
                </form>
            </div>
        @endif
    @endauth

    <div class="productImage">
        <img src="{{ $produto->img }}" alt="{{ $produto->Name }}">
    </div>
    <div class="productName">{{ $produto->Name }}</div>
    <div class="categoryName">Categoria: {{ $categoria->Name ?? 'Geral' }}</div>
    <div class="productDescription">{{ $produto->Description }}</div>
    <div class="productCost">€{{ $produto->Cost }}</div>

    <div class="detailsButtons">
        <a href="{{ route('products.index') }}" class="button btn-secondary">Voltar</a>
        @auth
            @if(!Auth::user()->isAdmin)
                <form id="buyForm{{ $produto->id }}" action="{{ route('sales.store', $produto->id) }}" method="POST" style="margin:0; padding:0; background:none; border:none; box-shadow:none;">
                    @csrf
                    <div class="button btn-success" onclick="submitForm('buyForm{{ $produto->id }}')">Comprar</div>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="button btn-success">Comprar</a>
        @endauth
    </div>
</div>
@endsection
