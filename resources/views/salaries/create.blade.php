@extends('layouts.master')

@section('title', 'Tambah Data Gaji')
@section('page-title', 'Form Tambah Gaji')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <form action="{{ route('salaries.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-1">Pegawai</label>
            <select name="employee_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Pilih Pegawai --</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Periode Gaji</label>
            <input type="month" name="periode_gaji" id="periode_gaji" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">Gaji Pokok</label>
                <input type="number" name="gaji_pokok" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold mb-1">Tunjangan</label>
                <input type="number" name="tunjangan" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mt-4">
            <label class="block font-semibold mb-1">Potongan</label>
            <input type="number" name="potongan" class="w-full border rounded px-3 py-2">
        </div>

        <div class="mt-4">
            <label class="block font-semibold mb-1">Keterangan</label>
            <textarea name="keterangan" class="w-full border rounded px-3 py-2"></textarea>
        </div>

        <div class="text-right mt-6">
            <button type="submit" 
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                    Simpan
            </button>
        </div>
    </form>
</div>
@endsection
