@extends('layouts.app')

@section('title', 'Tambah Registrasi')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Registrasi</h1>

    <form action="{{ route('registrations.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="participant_id" class="block text-gray-700 font-medium mb-2">Participant <span class="text-red-500">*</span></label>
            <select name="participant_id" id="participant_id"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500 @error('participant_id') border-red-500 @enderror"
                required>
                <option value="">-- Pilih Participant --</option>
                @foreach($participants as $participant)
                    <option value="{{ $participant->id }}" {{ old('participant_id') == $participant->id ? 'selected' : '' }}>
                        {{ $participant->name }} - {{ $participant->email }}
                    </option>
                @endforeach
            </select>
            @error('participant_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="class_id" class="block text-gray-700 font-medium mb-2">Kelas <span class="text-red-500">*</span></label>
            <select name="class_id" id="class_id"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500 @error('class_id') border-red-500 @enderror"
                required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->name }} - {{ $class->instructor }}
                    </option>
                @endforeach
            </select>
            @error('class_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="registration_date" class="block text-gray-700 font-medium mb-2">Tanggal Registrasi <span class="text-red-500">*</span></label>
            <input type="date" name="registration_date" id="registration_date" value="{{ old('registration_date', date('Y-m-d')) }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500 @error('registration_date') border-red-500 @enderror"
                required>
            @error('registration_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Simpan
            </button>
            <a href="{{ route('registrations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
