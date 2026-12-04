@extends('layouts.app')

@section('titulo', 'Importancia de la reforestación')

@section('contenido')

<section class="hero">
    <h1>🌱 ¿Por qué es importante reforestar?</h1>
    <p>Los árboles son esenciales para mantener el equilibrio de nuestro planeta.</p>
</section>

<section class="contenedor">
    <div class="contenido">
        <h2>La importancia de los árboles</h2>

        <p>
            La reforestación consiste en plantar árboles en lugares donde
            se han perdido bosques o vegetación. Es una actividad importante
            para recuperar los espacios naturales.
        </p>

        <h2>¿Por qué debemos hacerlo?</h2>

        <ul>
            <li>Ayuda a recuperar áreas verdes.</li>
            <li>Contribuye a conservar la biodiversidad.</li>
            <li>Protege el suelo contra la erosión.</li>
            <li>Favorece la conservación del agua.</li>
            <li>Ayuda a combatir el cambio climático.</li>
        </ul>

        <h2>Nuestro compromiso</h2>

        <p>
            En el CBTA 35 podemos contribuir plantando árboles,
            cuidándolos y promoviendo la educación ambiental.
        </p>

        <a href="{{ route('inicio') }}" class="boton">Regresar al inicio</a>
    </div>
</section>

@endsection