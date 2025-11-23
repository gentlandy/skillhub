@extends('layouts.app')

@section('title', 'Detail Registrasi')

@section('content')
<div class="bg-white rounded border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detail Registrasi</h1>
        <a href="{{ route('registrations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Participant Info -->
        <div class="border border-gray-200 rounded p-4">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Info Participant</h2>
            <table class="w-full">
                <tr>
                    <td class="py-2 font-medium text-gray-700 w-24">Nama</td>
                    <td class="py-2">: {{ $registration->participant->name }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-medium text-gray-700">Email</td>
                    <td class="py-2">: {{ $registration->participant->email }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-medium text-gray-700">Telepon</td>
                    <td class="py-2">: {{ $registration->participant->phone }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-medium text-gray-700 align-top">Alamat</td>
                    <td class="py-2">: {{ $registration->participant->address ?? '-' }}</td>
                </tr>
            </table>
            <div class="mt-4">
                <a href="{{ route('participants.show', $registration->participant) }}" class="text-blue-600 hover:underline text-sm">
                    Lihat detail participant &rarr;
                </a>
            </div>
        </div>

        <!-- Class Info -->
        <div class="border border-gray-200 rounded p-4">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Info Kelas</h2>
            <table class="w-full">
                <tr>
                    <td class="py-2 font-medium text-gray-700 w-24">Nama</td>
                    <td class="py-2">: {{ $registration->class->name }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-medium text-gray-700">Instruktur</td>
                    <td class="py-2">: {{ $registration->class->instructor }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-medium text-gray-700 align-top">Deskripsi</td>
                    <td class="py-2">: {{ $registration->class->description }}</td>
                </tr>
            </table>
            <div class="mt-4">
                <a href="{{ route('classes.show', $registration->class) }}" class="text-blue-600 hover:underline text-sm">
                    Lihat detail kelas &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Registration Info -->
    <div class="border border-gray-200 rounded p-4 mt-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Info Registrasi</h2>
        <table class="w-full">
            <tr>
                <td class="py-2 font-medium text-gray-700 w-40">ID Registrasi</td>
                <td class="py-2">: {{ $registration->id }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Tanggal Registrasi</td>
                <td class="py-2">: {{ $registration->registration_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="py-2 font-medium text-gray-700">Dibuat</td>
                <td class="py-2">: {{ $registration->created_at->format('d M Y, H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="mt-6">
        <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus registrasi ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Hapus Registrasi
            </button>
        </form>
    </div>
</div>
@endsection
