@extends('layouts.app')

@section('title', 'Daftar Registrasi')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Registrasi</h1>
        <a href="{{ route('registrations.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Tambah Registrasi
        </a>
    </div>

    @if($registrations->count() > 0)
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Participant</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Kelas</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Instruktur</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Daftar</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $index => $registration)
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $registrations->firstItem() + $index }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <a href="{{ route('participants.show', $registration->participant) }}" class="text-blue-600 hover:underline">
                                {{ $registration->participant->name }}
                            </a>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <a href="{{ route('classes.show', $registration->class) }}" class="text-blue-600 hover:underline">
                                {{ $registration->class->name }}
                            </a>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">{{ $registration->class->instructor }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $registration->registration_date->format('d M Y') }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('registrations.show', $registration) }}" class="bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600">
                                    Detail
                                </a>
                                <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus registrasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $registrations->links() }}
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Belum ada data registrasi.</p>
    @endif
</div>
@endsection
