@extends('layouts.master')

@section('title', 'Edit Department')
@section('page-title', 'Edit Department')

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
        <h2 class="text-2xl font-bold text-gray-800">Edit Department</h2>
        <p class="text-gray-600 mt-1">Perbarui informasi department</p>
    </div>

    {{-- Current Data --}}
    <div class="bg-blue-50 rounded-lg p-4 mb-6">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="text-sm font-medium text-blue-800">Data saat ini:</p>
                <p class="text-blue-900 font-semibold">{{ $department->nama_departemen }}</p>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <form action="{{ route('departments.update', $department->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Department Name Field --}}
            <div class="mb-6">
                <label for="nama_departemen" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Department Baru <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nama_departemen" 
                       name="nama_departemen" 
                       value="{{ old('nama_departemen', $department->nama_departemen) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" 
                       placeholder="Masukkan nama department baru"
                       required>
                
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

                {{-- Update Button --}}
                <button type="submit" 
                        class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Perbarui Department
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('nama_departemen').value = "{{ $department->nama_departemen }}";
}
</script>

@endsection