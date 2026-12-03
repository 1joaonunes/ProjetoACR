@extends('layouts.loja_jogos')

@section('content')
<h1>{{ isset($produto) ? 'Editar Produto '.$produto->Name : 'Criar Produto' }}</h1>

<form id="productForm" method="POST" action="{{ isset($produto) ? route('products.update', $produto->id) : route('products.store') }}">
    @csrf
    @if(isset($produto))
        @method('PUT')
    @endif

    <div class="formGroup">
        <label for="name">Nome do Produto</label>
        <input id="name" name="name" type="text" placeholder="Nome do Produto" value="{{ old('name', $produto->Name ?? '') }}" required>
    </div>

    <div class="formGroup">
        <label for="desc">Descrição</label>
        <textarea id="desc" name="desc" rows="3" placeholder="Descrição do Produto" required>{{ old('desc', $produto->Description ?? '') }}</textarea>
    </div>

    <div class="formGroup">
        <label for="cat">Categoria</label>
        <select name="cat" id="cat" required>
            <option value="">Selecione uma categoria</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ (old('cat', $produto->category_id ?? '') == $categoria->id) ? 'selected' : '' }}>
                    {{ $categoria->Name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="formGroup">
        <label for="cost">Valor (€)</label>
        <input id="cost" name="cost" type="number" step="0.01" placeholder="Valor do Produto" value="{{ old('cost', $produto->Cost ?? '') }}" required>
    </div>

    <div class="formGroup">
        <label for="img">Imagem</label>
        @if(isset($produto) && $produto->img)
            <div class="imagePreview" id="editProductImage">
                <img src="{{ $produto->img }}" alt="{{ $produto->Name }}">
            </div>
        @else
            <div class="imagePreview" id="editProductImage" style="display: none;">
                <img src="" alt="Pré-visualização">
            </div>
        @endif
        {{-- <input id="img" name="img" type="file"> --}}
        <div class="image-upload-box">
            <div class="button" id="uploadWidgetBtn">
                Escolher Imagem
            </div>
        </div>
        <input type="hidden" id="img" name="img" value="{{ old('img', $produto->img ?? '') }}" required>
    </div>

    <div class="formButtons">
        <a href="{{ route('products.index') }}" class="button btn-secondary">Voltar</a>
        <div class="button btn-success" onclick="submitForm('productForm')">Gravar</div>
    </div>

    @if (count($errors) > 0)
        <div class="errorList">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // O Laravel injeta o valor do .env diretamente aqui
    const cloudName = "{{ env('CLOUDINARY_CLOUD_NAME') }}";
    const uploadPreset = 'lojajogos_preset';

    // Verificação de segurança
    if (!cloudName || cloudName === '') {
        console.error("ERRO CRÍTICO: O CLOUDINARY_CLOUD_NAME está vazio no .env!");
        alert("Erro de configuração: Verifica se CLOUDINARY_CLOUD_NAME está definido no ficheiro .env");
        return;
    }

    console.log("Widget a inicializar com Cloud Name:", cloudName);

    const myWidget = cloudinary.createUploadWidget({
        cloudName: cloudName,
        uploadPreset: uploadPreset,
        sources: ['local', 'url'],
        multiple: false,
        maxFiles: 1,
        cropping: false,
        showAdvancedOptions: false
    }, function (error, result) {
        if (!error && result && result.event === "success") {
            console.log("Upload bem-sucedido! URL:", result.info.secure_url);

            document.getElementById('img').value = result.info.secure_url;
            let divPreview = document.getElementById('editProductImage');
            divPreview.querySelector('img').src = result.info.secure_url;
            divPreview.style.display = 'block';
        }

        if (error) {
            console.error("Erro no upload:", error);
            alert("Erro ao fazer upload: " + error.message);
        }
    });

    const btn = document.getElementById('uploadWidgetBtn');
    if (btn) {
        btn.addEventListener('click', function() {
            console.log("Botão clicado. A abrir widget...");
            myWidget.open();
        });
    }
});
</script>
@endpush
@endsection
