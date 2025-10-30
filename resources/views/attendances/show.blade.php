@extends('layouts.master')

@section('title', 'Detail Absensi')
@section('page-title', 'Detail Absensi Pegawai')

@section('content')

<div class="max-w-3xl mx-auto">
    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('attendances.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Absensi
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Detail Absensi</h2>
        <p class="text-gray-600 mt-1">Informasi lengkap data kehadiran pegawai</p>
    </div>

    {{-- Detail Card --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Absensi</h3>
        
        {{-- Simple Table --}}
        <table class="min-w-full divide-y divide-gray-200">
            <tbody class="divide-y divide-gray-200">
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500 w-1/3">Nama Pegawai</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $attendance->employee->nama_lengkap ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500">Tanggal Absensi</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $attendance->tanggal }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500">Status</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $attendance->status == 'hadir' ? 'bg-green-100 text-green-800' : 
                               ($attendance->status == 'izin' ? 'bg-yellow-100 text-yellow-800' : 
                               ($attendance->status == 'sakit' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500">Tanggal Input</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $attendance->created_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500">Catatan</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $attendance->catatan ?: '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Action Buttons --}}
    <div class="flex gap-3">
        <a href="{{ route('attendances.index') }}" 
           class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
            Kembali
        </a>
    </div>
</div>

@endsection