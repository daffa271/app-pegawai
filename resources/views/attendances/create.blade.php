@extends('layouts.master')

@section('title', 'Tambah Absensi')
@section('page-title', 'Form Tambah Absensi')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-6">
    <form action="{{ route('attendances.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Pegawai --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Pegawai</label>
            <select name="employee_id" class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">-- Pilih Pegawai --</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Tanggal</label>
            <input type="date" name="tanggal" class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Status --}}
         <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                Status Kehadiran
            </label>
            <select name="status" id="status"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Status --</option>
                    <option value="hadir" {{ old('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="izin" {{ old('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ old('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alpha" {{ old('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
            </select>
        </div>


        {{-- Catatan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Catatan</label>
            <textarea name="catatan" rows="3" class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg shadow-md hover:shadow-lg transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
