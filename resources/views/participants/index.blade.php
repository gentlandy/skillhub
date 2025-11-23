@extends('layouts.app')

@section('title', 'Daftar Participant')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Participant</h1>
        <a href="{{ route('participants.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Tambah Participant
        </a>
    </div>

    @if($participants->count() > 0)
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Nama</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Telepon</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participants as $index => $participant)
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $participants->firstItem() + $index }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2">{{ $participant->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $participant->email }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $participant->phone }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('participants.show', $participant) }}" class="bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600">
                                    Detail
                                </a>
                                <a href="{{ route('participants.edit', $participant) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                                    Edit
                                </a>
                                <form action="{{ route('participants.destroy', $participant) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus participant ini?')">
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
            {{ $participants->links() }}
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Belum ada data participant.</p>
    @endif
</div>
@endsection
