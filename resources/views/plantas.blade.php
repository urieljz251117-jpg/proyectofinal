@extends('layouts.app')

@section('titulo', 'Tipos de plantas')

@section('contenido')

<section class="hero">
    <h1>🌿 Tipos de árboles y plantas</h1>
    <p>Conocer las especies nos ayuda a elegir las adecuadas para reforestar.</p>
</section>

<section class="contenedor">
    <div class="contenido">

        <h2>Árboles frutales</h2>

        <p>
            Son árboles que producen frutos que pueden servir
            de alimento para las personas y los animales.
        </p>

        <ul>
            <li>Limón.</li>
            <li>Naranja.</li>
            <li>Guayaba.</li>
            <li>Mango.</li>
        </ul>

        <h2>Árboles de sombra</h2>

        <p>
            Ayudan a proporcionar sombra y mejorar los espacios
            donde vivimos.
        </p>

        <ul>
            <li>Fresno.</li>
            <li>Jacaranda.</li>
            <li>Ceiba.</li>
        </ul>

        <h2>¿Cómo elegir qué plantar?</h2>

        <p>
            Es importante elegir especies adecuadas al clima,
            al tipo de suelo y a las condiciones de cada región.
            También debemos cuidar las plantas después de sembrarlas.
        </p>

        <a href="{{ route('inicio') }}" class="boton">Regresar al inicio</a>

    </div>
</section>

@endsection