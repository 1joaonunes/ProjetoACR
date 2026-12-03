@extends('layouts.loja_jogos')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; max-width: 600px; margin: 0 auto 1.5rem auto;">
    <h1 style="margin-bottom: 0;">Categorias</h1>
    <a href="{{ route('categories.create') }}" class="button btn-success">Nova Categoria</a>
</div>

<div id="categoryBox">
    @forelse($categorias as $categoria)
        <div class="categoryItemBox">
            <span class="categoryTitle" style="font-weight: 600; font-size: 1.05rem;">{{ $categoria->Name }}</span>
            <div class="categoryActions">
                <a href="{{ route('categories.edit', $categoria->id) }}" class="iconButton" title="Editar {{ $categoria->Name }}">
                    <svg fill="#000000" width=60% !important; viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <title>pencil</title> <path d="M0 32l12-4 20-20-8-8-20 20zM4 28l2.016-5.984 4 4zM8 20l12-12 4 4-12 12z"></path> </g></svg>
                </a>
                <form id="deleteCatForm{{ $categoria->id }}" action="{{ route('categories.destroy', $categoria->id) }}" method="POST" style="display:inline; margin:0; padding:0; background:none; border:none; box-shadow:none;">
                    @csrf
                    @method('DELETE')
                    <div class="iconButton" onclick="submitForm('deleteCatForm{{ $categoria->id }}')" title="Eliminar {{ $categoria->Name }}">
                        <svg fill="#000000" width=60% !important; viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <path d="M20 6h-3.155a.949.949 0 0 0-.064-.125l-1.7-2.124A1.989 1.989 0 0 0 13.519 3h-3.038a1.987 1.987 0 0 0-1.562.75l-1.7 2.125A.949.949 0 0 0 7.155 6H4a1 1 0 0 0 0 2h1v11a2 2 0 0 0 1.994 2h10.011A2 2 0 0 0 19 19V8h1a1 1 0 0 0 0-2zm-9.519-1h3.038l.8 1H9.681zm6.524 14H7V8h10z"></path> <path d="M14 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1zM10 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1z"></path> </g></svg>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div style="padding: 1.5rem; text-align: center; color: #718096;">Nenhuma categoria encontrada.</div>
    @endforelse
</div>
@endsection
