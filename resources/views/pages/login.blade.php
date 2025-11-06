@extends('layouts.default')
@section('content')
@if ($errors->any())

    @foreach ($errors->all() as $error)
    
    {{ $error }}

    @endforeach
@endif

<!--
            <- EMAIL --
            <div class="field">
                <label for="email">E-mail</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Digite seu e-mail"
                    required
                    autofocus
                >
                <span class="status-icon"></span>
                <small class="error-message" id="emailError"></small>

            </div>

            <- SENHA --
            <div class="field">
                <label for="password">Senha</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Digite sua senha"
                    required
                    autofocus
                >
                <small class="error-message" id="passwordError"></small>
                <span class="status-icon"></span>
            </div>

            <-- BOTÃO --
            <button type="submit" class="btn-submit-login">Entrar</button>

            <!- LINK CADASTRO --
            <p class="register-link">
                Ainda não tem uma conta?
                <a href="{{ route('register') }}">Cadastre-se</a>
            </p>
        </form>
    </div>
</div> -->

 <div class="login-container">
    <div class="login-card">
        <h2 class="login-title">Bem-vindo de volta 👋</h2>
        <p class="login-subtitle">Acesse sua conta para continuar</p>

    <form id="loginForm" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">Email:</label>
            <input id="email" type="email" name="email" placeholder="Digite seu email" required autofocus>
            <span class="status-icon"></span>
            <small class="error-message"></small>
        </div>

        <div class="field">
            <label for="password">Password:</label>
            <input id="password" type="password" name="password" placeholder="Digite sua senha" required>
            <span class="status-icon"></span>
            <small class="error-message"></small>
        </div>

        <div>
            <button type="submit" class="btn-submit-login">Login</button>
        </div>
        <script src="../js/validateLogin.js"></script>
    </form>
    </div>
</div> 
@endsection
