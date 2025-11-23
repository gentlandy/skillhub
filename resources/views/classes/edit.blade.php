@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Kelas</h1>

    <form action="{{ route('classes.update', $class) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Nama Kelas <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $class->name) }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror"
                required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="instructor" class="block text-gray-700 font-medium mb-2">Instruktur <span class="text-red-500">*</span></label>
            <input type="text" name="instructor" id="instructor" value="{{ old('instructor', $class->instructor) }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500 @error('instructor') border-red-500 @enderror"
                required>
            @error('instructor')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="description" class="block text-gray-700 font-medium mb-2">Deskripsi <span class="text-red-500">*</span></label>
            <textarea name="description" id="description" rows="4"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500 @error('description') border-red-500 @enderror"
                required>{{ old('description', $class->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Update
            </button>
            <a href="{{ route('classes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
