@extends('layouts.master')

@section('title', 'Tambah Department')
@section('page-title', 'Tambah Department Baru')

@section('content')

<div class="max-w-2xl mx-auto">
    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('departments.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Department
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Tambah Department Baru</h2>
        <p class="text-gray-600 mt-1">Isi form berikut untuk menambahkan department baru</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf

            {{-- Department Name Field --}}
            <div class="mb-6">
                <label for="nama_departemen" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Department <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nama_departemen" 
                       name="nama_departemen" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" 
                       placeholder="Masukkan nama department"
                       required
                       value="{{ old('nama_departemen') }}">
                
                @error('nama_departemen')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                {{-- Cancel Button --}}
                <a href="{{ route('departments.index') }}" 
                   class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Batal
                </a>

                {{-- Submit Button --}}
                <button type="submit" 
                        class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Department
                </button>
            </div>
        </form>
    </div>

    {{-- Help Text --}}
    <div class="mt-4 p-4 bg-blue-50 rounded-lg">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="text-sm text-blue-800">
                    <strong>Tips:</strong> Gunakan nama department yang jelas dan mudah dipahami. 
                    Contoh: IT Department, Finance, Human Resources, Marketing, dll.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection