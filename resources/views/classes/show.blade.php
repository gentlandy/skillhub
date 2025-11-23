@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detail Kelas</h1>
        <a href="{{ route('classes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Kembali
        </a>
    </div>

    <div class="border border-gray-200 rounded p-4">
        <table class="w-full">
            <tr>
                <td class="py-2 font-medium text-gray-700 w-32">ID</td>
                <td class="py-2">: {{ $class->id }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Nama Kelas</td>
                <td class="py-2">: {{ $class->name }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Instruktur</td>
                <td class="py-2">: {{ $class->instructor }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700 align-top">Deskripsi</td>
                <td class="py-2">: {{ $class->description }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Total Peserta</td>
                <td class="py-2">: {{ $class->getTotalParticipants() }} orang</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Dibuat</td>
                <td class="py-2">: {{ $class->created_at->format('d M Y, H:i') }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Diupdate</td>
                <td class="py-2">: {{ $class->updated_at->format('d M Y, H:i') }}</td>
            </tr>
        </table>
    </div>

    <!-- Registered Participants Section -->
    <div class="border border-gray-200 rounded p-4 mt-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Peserta Terdaftar ({{ $class->getTotalParticipants() }} orang)</h2>
            <a href="{{ route('classes.participants', $class) }}" class="text-blue-600 hover:underline text-sm">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($class->participants->count() > 0)
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="border border-gray-300 px-4 py-2 text-left">Nama</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($class->participants->take(5) as $participant)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="{{ route('participants.show', $participant) }}" class="text-blue-600 hover:underline">
                                    {{ $participant->name }}
                                </a>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">{{ $participant->email }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ \Carbon\Carbon::parse($participant->pivot->registration_date)->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 text-center py-4">Belum ada peserta yang terdaftar.</p>
        @endif
    </div>

    <div class="mt-6 flex space-x-2">
        <a href="{{ route('classes.edit', $class) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
            Edit
        </a>
        <form action="{{ route('classes.destroy', $class) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Hapus
            </button>
        </form>
    </div>
</div>
@endsection
