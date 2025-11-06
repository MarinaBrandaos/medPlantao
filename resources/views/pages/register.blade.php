@extends('layouts.default')
@section('content')
@if ($errors->any())

    @foreach ($errors->all() as $error)
    
    {{ $error }}

    @endforeach

@endif
<div class="register-container">
    <h2>Cadastro</h2>
    <form id="registerForm" method="post" action="{{ route('register.submit') }}" novalidate>
        @csrf
        <div class="form-group">
            <label for="name"> Digite seu nome ou o nome da empresa: </label>
            <input name="name" type="text" placeholder="name" required></input>
            <span class="status-icon">✔</span>
            <small class="error-message"></small>
        </div>


        <div class="form-group">
            <label for="email"> Digite seu email ou da empresa: </label>
            <input id="email" name="email" type="text" placeholder="email" required></input>
            <span class="status-icon">✔</span>
            <small class="error-message"></small>
        </div>

        <div class="form-group">
            <label for="pass"> Digite uma senha de acesso: </label>
            <input name="password" type="password" placeholder="senha" required></input>
            <span class="status-icon">✔</span>
            <small class="error-message"></small>
        </div>

        <div class="input-group">
            <label for="user_type"> Você deseja se cadastrar como: </label>
            <select id="user_type" name="user_type">
                <option value="medico">Profissional</option>
                <option value="contratante">Contratante</option>
            </select>
            <span class="status-icon">✔</span>
            <small class="error-message"></small>
        </div>

        <button type="submit">enviar</button>

        <p class="login-link"> Já tem uma conta? <a href="{{ route('login') }}">Entrar</a> </p>

        <script src="../js/validate.js"></script>

    </form>
</div>
@endsection
