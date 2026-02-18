@extends('layouts.app')

@section('title', 'Ver Usuario - ' . config('app.name'))

@section('content')
<div class="mb-6">
    <a href="{{ route('users.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Volver a Usuarios</a>
</div>

<h1 class="text-2xl font-bold text-gray-900 mb-6">Detalle del Usuario</h1>

<div class="max-w-xl rounded-lg bg-white p-6 shadow ring-1 ring-gray-900/5">
    <dl class="space-y-4">
        <div>
            <dt class="text-sm font-medium text-gray-500">ID</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ $user->id }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-gray-500">Nombre</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-gray-500">Email</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
        </div>
    </dl>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('users.edit', $user) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Editar
        </a>
        <a href="{{ route('users.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
            Volver
        </a>
    </div>
</div>
@endsection
