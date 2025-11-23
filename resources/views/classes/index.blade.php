@extends('layouts.app')

@section('title', 'Daftar Kelas')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Kelas</h1>
        <a href="{{ route('classes.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Tambah Kelas
        </a>
    </div>

    @if($classes->count() > 0)
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Nama Kelas</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Instruktur</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Deskripsi</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classes as $index => $class)
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $classes->firstItem() + $index }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2">{{ $class->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $class->instructor }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $class->getTruncatedDescription(100) }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('classes.show', $class) }}" class="bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600">
                                    Detail
                                </a>
                                <a href="{{ route('classes.edit', $class) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                                    Edit
                                </a>
                                <form action="{{ route('classes.destroy', $class) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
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
            {{ $classes->links() }}
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Belum ada data kelas.</p>
    @endif
</div>
@endsection
