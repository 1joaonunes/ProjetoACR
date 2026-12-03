@extends('layouts.loja_jogos')

@section('content')
<h1>As minhas Compras</h1>

<div id="userSalesBox">
    @forelse ($compras as $compra)
        <div class="userSaleBox">
            <div class="userSaleDate">
                <small>{{ $compra->date }}</small>
            </div>
            <div class="userSaleProductName">
                <h3>{{ $compra->product->Name ?? 'Produto Indisponível' }}</h3>
            </div>
            <div class="userSaleProductImage">
                @if(isset($compra->product->img))
                    <img src="{{ $compra->product->img }}" alt="{{ $compra->product->Name }}">
                @endif
            </div>
            <div class="userSaleProductCost">
                <h3>€ {{ $compra->product->Cost ?? 0 }}</h3>
            </div>
        </div>
    @empty
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 2rem; text-align: center; color: #718096;">
            Ainda não efetuou nenhuma compra.
            <div style="margin-top: 1rem;">
                <a href="{{ route('products.index') }}" class="button">Explorar Produtos</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
