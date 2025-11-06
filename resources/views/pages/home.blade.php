@extends('layouts.default')
@section('content')
<main class="hero">
    <h2>Conectando Médicos e Contratantes de Forma Inteligente</h2>
    <p>
        A MedPlantão facilita a comunicação entre profissionais da saúde e contratantes, 
        oferecendo uma plataforma rápida, moderna e confiável para a gestão de plantões.
    </p>

    @guest
        <a href="{{ route('register') }}" class="btn">Comece Agora</a>
    @else
        @if(Auth::user()->user_type === 'Medicos')
            <a href="{{ route('medico.dashboard') }}" class="btn">Ir para o Painel Médico</a>
        @elseif(Auth::user()->user_type === 'Contratantes')
            <a href="{{ route('contratante.dashboard') }}" class="btn">Ir para o Painel de Contratante</a>
        @endif
    @endguest
</main>
@endsection
