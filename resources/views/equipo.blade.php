@extends('layouts.app')

@section('titulo', 'Trabajo en equipo')

@section('contenido')

<section class="hero">
    <h1>🤝 Reforestación en equipo</h1>
    <p>Juntos podemos lograr un cambio positivo en nuestro entorno.</p>
</section>

<section class="contenedor">
    <div class="contenido">

        <h2>La participación de todos</h2>

        <p>
            La reforestación es una actividad que necesita la colaboración
            de estudiantes, maestros y comunidad.
        </p>

        <h2>¿Cómo podemos colaborar?</h2>

        <ul>
            <li>Participar en jornadas de plantación.</li>
            <li>Regar y cuidar los árboles.</li>
            <li>Evitar dañar las áreas verdes.</li>
            <li>Invitar a otras personas a participar.</li>
            <li>Mantener limpios los espacios naturales.</li>
        </ul>

        <h2>Un objetivo compartido</h2>

        <p>
            Cuando trabajamos en equipo podemos cuidar más árboles
            y crear conciencia sobre la importancia del medio ambiente.
        </p>

        <a href="{{ route('inicio') }}" class="boton">Regresar al inicio</a>

    </div>
</section>

@endsection