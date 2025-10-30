@extends('layouts.master')

@section('title', 'Detail Pegawai')
@section('page-title', 'Detail Pegawai')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detail Pegawai</h2>
        <a href="{{ route('employees.index') }}" 
           class="text-blue-600 hover:text-blue-800 font-medium transition">← Kembali</a>
    </div>

    <div class="space-y-4">
        <div class="border-b pb-2">
            <h3 class="text-lg font-semibold text-gray-700">{{ $employee->nama_lengkap }}</h3>
            <p class="text-sm text-gray-500">{{ $employee->email }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-500 text-sm">Nomor Telepon</p>
                <p class="font-medium text-gray-800">{{ $employee->nomor_telepon }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Tanggal Lahir</p>
                <p class="font-medium text-gray-800">{{ $employee->tanggal_lahir }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Departemen</p>
                <p class="font-medium text-gray-800">
                    {{ $employee->department->nama_departemen ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Jabatan</p>
                <p class="font-medium text-gray-800">
                    {{ $employee->position->nama_jabatan ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Tanggal Masuk</p>
                <p class="font-medium text-gray-800">{{ $employee->tanggal_masuk }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Status</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                    {{ $employee->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                    {{ ucfirst($employee->status) }}
                </span>
            </div>

            <div class="col-span-2">
                <p class="text-gray-500 text-sm">Alamat</p>
                <p class="font-medium text-gray-800">{{ $employee->alamat }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
