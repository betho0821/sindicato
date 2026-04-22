<!DOCTYPE html>
<html>
@extends('layouts.app')

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h1 class="mb-4">Catálogo de Dependencias</h1>

    <a href="/dependencias/create" class="btn btn-success mb-3">+ Nueva Dependencia</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dependencias as $dependencia)
                <tr>
                    <td>{{ $dependencia->id }}</td>
                    <td>{{ $dependencia->nombre }}</td>
                </tr>
            @endforeach

            @if($dependencias->isEmpty())
                <tr>
                    <td colspan="2" class="text-center">No hay dependencias registradas</td>
                </tr>
            @endif
        </tbody>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection