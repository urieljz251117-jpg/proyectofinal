@extends('layouts.app')

@section('titulo', 'Beneficios para el planeta')

@section('contenido')

<section class="hero">
    <h1>🌎 Beneficios de la reforestación</h1>
    <p>Plantar árboles ayuda a construir un planeta más saludable.</p>
</section>

<section class="contenedor">
    <div class="contenido">

        <h2>Beneficios ambientales</h2>

        <ul>
            <li>Los árboles absorben dióxido de carbono.</li>
            <li>Producen oxígeno mediante la fotosíntesis.</li>
            <li>Proporcionan sombra y ayudan a regular la temperatura.</li>
            <li>Ofrecen refugio y alimento a diferentes animales.</li>
            <li>Sus raíces ayudan a proteger el suelo.</li>
        </ul>

        <h2>Beneficios para las personas</h2>

        <ul>
            <li>Mejoran los espacios donde vivimos.</li>
            <li>Proporcionan lugares de descanso y recreación.</li>
            <li>Contribuyen a tener comunidades más verdes.</li>
        </ul>

        <h2>Un planeta más verde</h2>

        <p>
            Cada árbol que cuidamos representa una oportunidad
            para mejorar nuestro entorno y proteger el futuro.
        </p>

        <a href="{{ route('inicio') }}" class="boton">Regresar al inicio</a>

    </div>
</section>

@endsection