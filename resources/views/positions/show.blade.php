@extends('layouts.master')

@section('title', 'Detail Jabatan')
@section('page-title', 'Detail Jabatan')

@section('content')
<div class="max-w-md mx-auto bg-white shadow rounded p-6">
    <h2 class="text-lg font-semibold mb-4">Informasi Jabatan</h2>
    <p><strong>Nama Jabatan:</strong> {{ $position->nama_jabatan }}</p>
    <p><strong>Gaji Pokok:</strong> Rp {{ number_format($position->gaji_pokok, 0, ',', '.') }}</p>
    <p><strong>Dibuat pada:</strong> {{ $position->created_at->format('d M Y') }}</p>

    <div class="mt-6 flex justify-end space-x-2">
        <a href="{{ route('positions.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Kembali</a>
    </div>
</div>
@endsection
