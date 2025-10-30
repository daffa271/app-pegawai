@extends('layouts.master')

@section('title', 'Edit Data Gaji')
@section('page-title', 'Form Edit Gaji')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <form action="{{ route('salaries.update', $salary->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-1">Pegawai</label>
            <select name="employee_id" class="w-full border rounded px-3 py-2">
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}" 
                        {{ $salary->employee_id == $emp->id ? 'selected' : '' }}>
                        {{ $emp->nama_lengkap }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Periode Gaji</label>
            <input type="month" name="periode_gaji" 
                   value="{{ old('periode_gaji', \Carbon\Carbon::parse($salary->periode_gaji)->format('Y-m')) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">Gaji Pokok</label>
                <input type="number" name="gaji_pokok" value="{{ $salary->gaji_pokok }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold mb-1">Tunjangan</label>
                <input type="number" name="tunjangan" value="{{ $salary->tunjangan }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mt-4">
            <label class="block font-semibold mb-1">Potongan</label>
            <input type="number" name="potongan" value="{{ $salary->potongan }}" class="w-full border rounded px-3 py-2">
        </div>

        <div class="mt-4">
            <label class="block font-semibold mb-1">Keterangan</label>
            <textarea name="keterangan" class="w-full border rounded px-3 py-2">{{ $salary->keterangan }}</textarea>
        </div>

        <div class="text-right mt-6">
            <button type="submit" 
                    class="bg-yellow-500 text-white px-5 py-2 rounded hover:bg-yellow-600 transition">
                    Update
            </button>
        </div>
    </form>
</div>
@endsection
