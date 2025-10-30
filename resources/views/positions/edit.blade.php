@extends('layouts.master')

@section('title', 'Edit Jabatan')
@section('page-title', 'Edit Jabatan')

@section('content')
<div class="max-w-lg mx-auto bg-white shadow rounded p-6">
    <form action="{{ route('positions.update', $position->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Nama Jabatan</label>
            <input type="text" name="nama_jabatan" value="{{ old('nama_jabatan', $position->nama_jabatan) }}" 
                   class="w-full border rounded px-3 py-2" required>
            @error('nama_jabatan') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Gaji Pokok</label>
            <input type="number" name="gaji_pokok" value="{{ old('gaji_pokok', $position->gaji_pokok) }}" 
                   class="w-full border rounded px-3 py-2" step="0.01" required>
            @error('gaji_pokok') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
            <a href="{{ route('positions.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 mr-2">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Perbarui</button>
        </div>
    </form>
</div>
@endsection
