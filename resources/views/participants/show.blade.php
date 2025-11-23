@extends('layouts.app')

@section('title', 'Detail Participant')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detail Participant</h1>
        <a href="{{ route('participants.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Kembali
        </a>
    </div>

    <div class="border border-gray-200 rounded p-4">
        <table class="w-full">
            <tr>
                <td class="py-2 font-medium text-gray-700 w-32">ID</td>
                <td class="py-2">: {{ $participant->id }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Nama</td>
                <td class="py-2">: {{ $participant->name }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Email</td>
                <td class="py-2">: {{ $participant->email }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Telepon</td>
                <td class="py-2">: {{ $participant->phone }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700 align-top">Alamat</td>
                <td class="py-2">: {{ $participant->address ?? '-' }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Dibuat</td>
                <td class="py-2">: {{ $participant->created_at->format('d M Y, H:i') }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Diupdate</td>
                <td class="py-2">: {{ $participant->updated_at->format('d M Y, H:i') }}</td>
            </tr>
        </table>
    </div>

    <!-- Enrolled Classes Section -->
    <div class="border border-gray-200 rounded p-4 mt-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Kelas yang Diikuti</h2>
            <a href="{{ route('participants.classes', $participant) }}" class="text-blue-600 hover:underline text-sm">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($participant->classes->count() > 0)
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="border border-gray-300 px-4 py-2 text-left">Kelas</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Instruktur</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($participant->classes->take(5) as $class)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="{{ route('classes.show', $class) }}" class="text-blue-600 hover:underline">
                                    {{ $class->name }}
                                </a>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">{{ $class->instructor }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ \Carbon\Carbon::parse($class->pivot->registration_date)->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="text-gray-600 text-sm mt-2">Total: {{ $participant->classes->count() }} kelas</p>
        @else
            <p class="text-gray-500 text-center py-4">Belum terdaftar di kelas manapun.</p>
        @endif
    </div>

    <div class="mt-6 flex space-x-2">
        <a href="{{ route('participants.edit', $participant) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
            Edit
        </a>
        <form action="{{ route('participants.destroy', $participant) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus participant ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Hapus
            </button>
        </form>
    </div>
</div>
@endsection
