@extends('layouts.app')

@section('title', 'Kelas untuk ' . $participant->name)

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kelas untuk {{ $participant->name }}</h1>
            <p class="text-gray-600">{{ $participant->email }}</p>
        </div>
        <a href="{{ route('participants.show', $participant) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Kembali
        </a>
    </div>

    @if($participant->classes->count() > 0)
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Nama Kelas</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Instruktur</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Daftar</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participant->classes as $index => $class)
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $class->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $class->instructor }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ \Carbon\Carbon::parse($class->pivot->registration_date)->format('d M Y') }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <a href="{{ route('classes.show', $class) }}" class="bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600">
                                Detail Kelas
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 text-gray-600">
            Total: {{ $participant->classes->count() }} kelas
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Participant belum terdaftar di kelas manapun.</p>
    @endif
</div>
@endsection
