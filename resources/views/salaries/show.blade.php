@extends('layouts.master')

@section('title', 'Detail Data Gaji')
@section('page-title', 'Detail Gaji Pegawai')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-lg font-semibold mb-4">Informasi Gaji Pegawai</h2>

    <div class="space-y-3">
        <p><strong>Nama Pegawai:</strong> {{ $salary->employee->nama_lengkap ?? '-' }}</p>
        <p><strong>Periode Gaji:</strong> {{ \Carbon\Carbon::parse($salary->periode_gaji)->format('F Y') }}</p>
        <p><strong>Gaji Pokok:</strong> Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</p>
        <p><strong>Tunjangan:</strong> Rp {{ number_format($salary->tunjangan, 0, ',', '.') }}</p>
        <p><strong>Potongan:</strong> Rp {{ number_format($salary->potongan, 0, ',', '.') }}</p>
        <hr>
        <p class="text-lg font-bold">Total Gaji: Rp {{ number_format($salary->total_gaji, 0, ',', '.') }}</p>
        @if($salary->keterangan)
            <p class="text-gray-600 italic">Keterangan: {{ $salary->keterangan }}</p>
        @endif
    </div>

    <div class="mt-6 text-right">
        <a href="{{ route('salaries.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
           Kembali
        </a>
    </div>
</div>
@endsection
