@extends('layouts.loja_jogos')

@section('content')
<div class="contactPage">
    <h1>Contacto</h1>

    <div class="contactGrid">
        {{-- Informações de Contacto --}}
        <div class="contactInfo">
            <h2>Informações</h2>
            <ul class="contactList">
                <li>
                   
                    <div>
                        <strong>Email</strong>
                        <a href="mailto:suporte@lojadejogos.pt">suporte@lojadejogos.pt</a>
                    </div>
                </li>
                <li>
                   
                    <div>
                        <strong>Telefone</strong>
                        <span>+351 291 000 000</span>
                    </div>
                </li>
                <li>
                    
                    <div>
                        <strong>Morada</strong>
                        <span>Rua dos Jogos, 42<br>9000-000 Funchal, Madeira</span>
                    </div>
                </li>
                <li>
                    
                    <div>
                        <strong>Horário</strong>
                        <span>Segunda a Sexta: 9h–18h<br>Sábado: 10h–14h</span>
                    </div>
                </li>
            </ul>
        </div>

        {{-- Formulário de Contacto --}}
        <div class="contactFormWrapper">
            <h2>Enviar Mensagem</h2>

            @if(session('success'))
                <div class="alertSuccess">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST" class="contactForm">
                @csrf
                <div class="formGroup">
                    <label for="nome">Nome *</label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome') }}" placeholder="O seu nome" required>
                    @error('nome')<p class="fieldError">{{ $message }}</p>@enderror
                </div>
                <div class="formGroup">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="o.seu@email.com" required>
                    @error('email')<p class="fieldError">{{ $message }}</p>@enderror
                </div>
                <div class="formGroup">
                    <label for="assunto">Assunto *</label>
                    <input type="text" id="assunto" name="assunto" value="{{ old('assunto') }}" placeholder="Assunto da mensagem" required minlength="3">
                    @error('assunto')<p class="fieldError">{{ $message }}</p>@enderror
                </div>
                <div class="formGroup">
                    <label for="mensagem">Mensagem *</label>
                    <textarea id="mensagem" name="mensagem" rows="5" placeholder="Escreva a sua mensagem aqui..." required minlength="10">{{ old('mensagem') }}</textarea>
                    @error('mensagem')<p class="fieldError">{{ $message }}</p>@enderror
                </div>
                <div class="formButtons">
                    <button type="submit" class="button">Enviar Mensagem</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
