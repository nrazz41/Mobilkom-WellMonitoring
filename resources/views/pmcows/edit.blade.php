<!-- resources/views/pmcows/edit.blade.php -->

@extends('layouts.app')

@section('title', 'Edit PmCOW')

@section('content')
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-white p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit PmCOW</h1>

        <form action="{{ route('pmcows.update', $pmcow->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama PmCOW</label>
                <input type="text" name="name" id="name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('name', $pmcow->name) }}" required>
                @error('name')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700">Update</button>
        </form>
    </main>
@endsection
