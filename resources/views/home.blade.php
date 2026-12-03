@extends('layouts.loja_jogos')

@section('content')

{{-- Hero / Destaques Aleatórios --}}
@if($destaques->isNotEmpty())
<section class="heroSection">
    <div class="heroHeader">
        <h2 class="heroTitle">Destaques da Semana</h2>
    </div>

    <div class="heroGrid">
        {{-- Destaque principal (1º) --}}
        @php $principal = $destaques->first(); @endphp
        <a href="{{ route('products.show', $principal->id) }}" class="heroMain">
            <div class="heroMainImage">
                <img src="{{ $principal->img }}" alt="{{ $principal->Name }}">
                <div class="heroMainOverlay">
                    <span class="heroBadge">Destaque</span>
                    <h3 class="heroMainTitle">{{ $principal->Name }}</h3>
                    <p class="heroMainDesc">{{ Str::limit($principal->Description, 100) }}</p>
                    <div class="heroMainFooter">
                        <span class="heroCost">€{{ number_format($principal->Cost, 2) }}</span>
                        <span class="heroCategory">{{ $principal->category->Name ?? 'Geral' }}</span>
                    </div>
                </div>
            </div>
        </a>

        {{-- Destaques secundários (2º e 3º) --}}
        <div class="heroSide">
            @foreach($destaques->skip(1) as $destaque)
            <a href="{{ route('products.show', $destaque->id) }}" class="heroSideCard">
                <div class="heroSideImage">
                    <img src="{{ $destaque->img }}" alt="{{ $destaque->Name }}">
                </div>
                <div class="heroSideInfo">
                    <span class="heroBadgeSmall">Em Destaque</span>
                    <h4>{{ $destaque->Name }}</h4>
                    <p>{{ Str::limit($destaque->Description, 60) }}</p>
                    <span class="heroCostSmall">€{{ number_format($destaque->Cost, 2) }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Separador --}}
<div class="sectionDivider">
    <span>Todos os Jogos</span>
</div>

{{-- Barra de categorias + pesquisa + ordenação --}}
<div class="filterBar">
    <div class="categoryBar">
        <a href="{{ route('home') }}" class="{{ ($idCategoriaAtiva ?? 0) == 0 && !request('q') ? 'selected' : '' }}">Todos</a>
        @foreach ($categorias as $categoria)
            <a href="{{ route('home', ['cat' => $categoria->id]) }}"
               class="{{ ($idCategoriaAtiva ?? 0) == $categoria->id ? 'selected' : '' }}">
                {{ $categoria->Name }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('home') }}" class="searchSortForm">
        @if(request('cat'))
            <input type="hidden" name="cat" value="{{ request('cat') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar jogo..." class="searchInput">
        <select name="sort" class="sortSelect" onchange="this.form.submit()">
            <option value="">Ordenar por</option>
            <option value="name_asc"  {{ request('sort') == 'name_asc'  ? 'selected' : '' }}>Nome (A→Z)</option>
            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nome (Z→A)</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Preço ↑</option>
            <option value="price_desc"{{ request('sort') == 'price_desc'? 'selected' : '' }}>Preço ↓</option>
        </select>
        <button type="submit" class="button">Pesquisar</button>
        @if(request('q') || request('sort') || request('cat'))
            <a href="{{ route('home') }}" class="button btn-secondary">Limpar</a>
        @endif
    </form>
</div>

{{-- Resultados da pesquisa --}}
@if(request('q'))
    <p class="searchResultMsg">
        {{ $produtos->total() }} resultado(s) para "<strong>{{ request('q') }}</strong>"
    </p>
@endif

{{-- Grelha de produtos --}}
<div id="contentBox">
    @forelse ($produtos as $produto)
        <div class="productBox">
            @auth
                @if(Auth::user()->isAdmin)
                    <div class="productAdminActions">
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
            <div class="productCategory">{{ $produto->category->Name ?? 'Geral' }}</div>
            <div class="productCost">€{{ number_format($produto->Cost, 2) }}</div>
            <div class="productButtons">
                <a href="{{ route('products.show', $produto->id) }}" class="button btn-secondary">Detalhes</a>
                @auth
                    @if(!Auth::user()->isAdmin)
                        <form id="buyForm{{ $produto->id }}" action="{{ route('sales.store', $produto->id) }}" method="POST" style="flex:1; margin:0; padding:0; background:none; border:none; box-shadow:none;">
                            @csrf
                            <div class="button btn-success" onclick="submitForm('buyForm{{ $produto->id }}')">Comprar</div>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="button btn-success">Comprar</a>
                @endauth
            </div>
        </div>
    @empty
        <div class="emptyState">
            <p>Nenhum jogo encontrado.</p>
            @if(request('q'))
                <a href="{{ route('home') }}" class="button" style="margin-top:1rem">Ver todos os jogos</a>
            @endif
        </div>
    @endforelse
</div>

{{-- Paginação --}}
@if($produtos->hasPages())
<div class="paginationBox">
    {{ $produtos->appends(request()->query())->links('vendor.pagination.simple-tailwind') }}
</div>
@endif

@endsection
