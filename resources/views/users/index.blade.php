@extends('layouts.app')

@section('title', 'Usuarios - ' . config('app.name'))

@section('content')
<div class="sm:flex sm:items-center sm:justify-between">
    <div class="mb-4 sm:mb-0">
        <h1 class="text-2xl font-bold text-gray-900">Usuarios</h1>
        <p class="mt-1 text-sm text-gray-500">Gestiona los usuarios del sistema</p>
    </div>
    <div>
        <a href="{{ route('users.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Nuevo Usuario
        </a>
    </div>
</div>

<div class="mt-6 overflow-hidden rounded-lg bg-white shadow ring-1 ring-gray-900/5">
    <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">ID</th>
                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Nombre</th>
                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Email</th>
                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 text-right text-sm font-semibold text-gray-900">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse($usuarios as $usuario)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $usuario->id }}</td>
                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                    <a href="{{ route('users.show', $usuario) }}" class="text-indigo-600 hover:text-indigo-900">{{ $usuario->name }}</a>
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $usuario->email }}</td>
                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                    <a href="{{ route('users.edit', $usuario) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</a>
                    <form action="{{ route('users.destroy', $usuario) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este usuario?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="py-8 text-center text-sm text-gray-500">No hay usuarios registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($usuarios->hasPages())
<div class="mt-4">
    {{ $usuarios->links() }}
</div>
@endif
@endsection
