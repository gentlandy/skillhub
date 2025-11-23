@extends('layouts.app')

@section('title', 'Peserta di ' . $class->name)

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Peserta di {{ $class->name }}</h1>
            <p class="text-gray-600">Instruktur: {{ $class->instructor }}</p>
        </div>
        <a href="{{ route('classes.show', $class) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Kembali
        </a>
    </div>

    @if($class->participants->count() > 0)
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Nama</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Telepon</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Daftar</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($class->participants as $index => $participant)
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $participant->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $participant->email }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $participant->phone }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ \Carbon\Carbon::parse($participant->pivot->registration_date)->format('d M Y') }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <a href="{{ route('participants.show', $participant) }}" class="bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600">
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 text-gray-600">
            Total: {{ $class->participants->count() }} peserta
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Belum ada peserta yang terdaftar di kelas ini.</p>
    @endif
</div>
@endsection
