<!-- resources/views/pmcows/index.blade.php -->

@extends('layouts.app')

@section('title', 'Daftar PmCOW')

@section('content')
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-white p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Daftar PmCOW</h1>
            <a href="{{ route('pmcows.create') }}"
                class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-200">
                Tambah PmCOW
            </a>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pmcows as $pmcow)
                    <tr>
                        <td class="px-6 py-4">{{ $pmcow->id }}</td>
                        <td class="px-6 py-4">{{ $pmcow->name }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('pmcows.edit', $pmcow->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a> |
                            <form action="{{ route('pmcows.destroy', $pmcow->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus PmCOW ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
@endsection
