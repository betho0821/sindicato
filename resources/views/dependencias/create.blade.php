@extends('layouts.app')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <h1>Nueva Dependencia</h1>

    <form action="/dependencias" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nombre de la dependencia</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <button class="btn btn-success">Guardar</button>
        <a href="/dependencias" class="btn btn-secondary">Volver</a>
    </form>

@endsection