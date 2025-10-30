@extends('layouts.master')

@section('title', 'Detail Department')
@section('page-title', 'Detail Department')

@section('content')

<div class="max-w-3xl mx-auto">
    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('departments.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Department
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Detail Department</h2>
    </div>

    {{-- Info Card --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Department</h3>
        
        {{-- Simple Table --}}
        <table class="min-w-full divide-y divide-gray-200">
            <tbody class="divide-y divide-gray-200">
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500 w-1/4">ID</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $department->id }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500">Nama Department</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $department->nama_departemen }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500">Dibuat Pada</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $department->created_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-gray-500">Diperbarui Pada</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $department->updated_at->format('d M Y, H:i') }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Action Buttons --}}
        <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('departments.index') }}" 
               class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </div>
</div>

@endsection