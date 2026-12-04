
@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

<!-- PORTADA PRINCIPAL -->
<section class="hero">

    <div class="hero-contenido">

        <img
            src="{{ asset('images/logo-cbta35.png') }}"
            alt="Logo oficial del CBTA 35"
            class="logo-cbta"
        >

        <h1>Proyecto de Reforestación</h1>

        <h2>CBTA 35 "Leona Vicario"</h2>

        <p>
            Promovemos el cuidado del medio ambiente
            mediante la plantación y conservación de árboles.
        </p>

        <a href="{{ route('importancia') }}" class="boton">
            Conoce nuestro proyecto
        </a>

    </div>

</section>


<!-- OBJETIVOS -->
<section class="contenedor">

    <h2 class="titulo">Nuestros objetivos</h2>

    <div class="tarjetas">

        <!-- OBJETIVO 1 -->
        <div class="tarjeta">

            <img
                src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800"
                alt="Cuidado de las plantas"
                class="imagen-objetivo"
            >

            <h3>🌱 Cuidar el planeta</h3>

            <p>
                Conoce por qué es importante reforestar
                y proteger nuestro medio ambiente.
            </p>

            <a href="{{ route('importancia') }}" class="boton">
                Ver información
            </a>

        </div>


        <!-- OBJETIVO 2 -->
        <div class="tarjeta">

            <img
                src="https://images.unsplash.com/photo-1448375240586-882707db888b?w=800"
                alt="Bosque lleno de árboles"
                class="imagen-objetivo"
            >

            <h3>🌎 Beneficios</h3>

            <p>
                Descubre cómo ayudan los árboles a mejorar
                el aire y cuidar nuestro planeta.
            </p>

            <a href="{{ route('beneficios') }}" class="boton">
                Ver información
            </a>

        </div>


        <!-- OBJETIVO 3 -->
        <div class="tarjeta">

            <img
                src="https://images.unsplash.com/photo-1518495973542-4542c06a5843?w=800"
                alt="Naturaleza y trabajo en equipo"
                class="imagen-objetivo"
            >

            <h3>🤝 Trabajo en equipo</h3>

            <p>
                Conoce cómo podemos colaborar para
                realizar actividades de reforestación.
            </p>

            <a href="{{ route('equipo') }}" class="boton">
                Ver información
            </a>

        </div>


        <!-- OBJETIVO 4 -->
        <div class="tarjeta">

            <img
                src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?w=800"
                alt="Diferentes plantas"
                class="imagen-objetivo"
            >

            <h3>🌿 Tipos de plantas</h3>

            <p>
                Aprende sobre diferentes especies
                de árboles y plantas.
            </p>

            <a href="{{ route('plantas') }}" class="boton">
                Ver información
            </a>

        </div>

    </div>

</section>


<!-- REGISTRO DE ÁRBOLES -->
<section class="contenedor">

    <h2 class="titulo">Registra un árbol</h2>

    <form
        class="formulario"
        action="{{ route('arboles.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        @if(session('success'))
            <div class="mensaje">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">

                <strong>Revisa los siguientes errores:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <label>Nombre del árbol:</label>

        <input
            type="text"
            name="nombre"
            value="{{ old('nombre') }}"
            required
        >

        <label>Cantidad de árboles:</label>

        <input
            type="number"
            name="cantidad"
            min="1"
            value="{{ old('cantidad') }}"
            required
        >

        <label>Ubicación:</label>

        <input
            type="text"
            name="ubicacion"
            value="{{ old('ubicacion') }}"
            required
        >

        <label>Fecha de plantación:</label>

        <input
            type="date"
            name="fecha"
            value="{{ old('fecha') }}"
            required
        >

        <label>Descripción:</label>

        <textarea
            name="descripcion"
            rows="4"
        >{{ old('descripcion') }}</textarea>

        <label>Fotografía:</label>

        <input
            type="file"
            name="foto"
            accept="image/*"
        >

        <button type="submit" class="boton">
            Guardar registro
        </button>

    </form>

</section>


<!-- ÁRBOLES REGISTRADOS -->
<section class="contenedor">

    <h2 class="titulo">🌳 Árboles registrados</h2>

    <div class="tarjeta">

        <h3>Total de árboles plantados</h3>

        <h1 class="total-arboles">
            {{ $total }}
        </h1>

    </div>

    @forelse($arboles as $arbol)

        <div class="registro">

            <h3>{{ $arbol->nombre }}</h3>

            <p>
                <strong>Cantidad:</strong>
                {{ $arbol->cantidad }}
            </p>

            <p>
                <strong>Ubicación:</strong>
                {{ $arbol->ubicacion }}
            </p>

            <p>
                <strong>Fecha:</strong>
                {{ $arbol->fecha }}
            </p>

            @if($arbol->descripcion)

                <p>
                    <strong>Descripción:</strong>
                    {{ $arbol->descripcion }}
                </p>

            @endif

            @if($arbol->foto)

                <img
                    src="{{ asset('storage/'.$arbol->foto) }}"
                    alt="Fotografía del árbol"
                    class="foto-registro"
                >

            @endif

        </div>

    @empty

        <p class="sin-registros">
            Todavía no hay árboles registrados.
        </p>

    @endforelse

</section>

@endsection
     