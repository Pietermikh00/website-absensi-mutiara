@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Info (Read Only) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 relative overflow-hidden">

                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl font-bold text-gray-800">Informasi Pribadi</h2>
                    <div class="h-8 w-8 bg-gray-50 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700 ml-1">Nama Lengkap</label>
                            <input value="{{ $user->name }}" readonly class="w-full bg-gray-100 border border-gray-200 text-gray-700 text-sm rounded-xl block p-3.5 cursor-not-allowed">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700 ml-1">Nomor Telepon</label>
                            <input value="{{ $user->phone }}" readonly class="w-full bg-gray-100 border border-gray-200 text-gray-700 text-sm rounded-xl block p-3.5 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-gray-700 ml-1">Alamat Lengkap</label>
                        <textarea rows="3" readonly class="w-full bg-gray-100 border border-gray-200 text-gray-700 text-sm rounded-xl block p-3.5 resize-none cursor-not-allowed">{{ $user->alamat }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-gray-700 ml-1">Kontak Darurat</label>
                        <input value="{{ $user->kontak_darurat }}" readonly class="w-full bg-gray-100 border border-gray-200 text-gray-700 text-sm rounded-xl block p-3.5 cursor-not-allowed">
                    </div>

                    <p class="text-xs text-gray-400 ml-1">Data pribadi hanya dapat diubah oleh admin.</p>
                </div>
            </div>
        </div>

        <!-- Password Form -->
        <div class="lg:col-span-1">
            <form method="POST" action="{{ route('karyawan.profile.password') }}" class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 h-full">
                @csrf

                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl font-bold text-gray-800">Keamanan</h2>
                    <div class="h-8 w-8 bg-gray-50 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-gray-700 ml-1">Password Saat Ini <span class="text-red-600">*</span></label>
                        <input name="current_password" type="password" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#8B1A1A] focus:border-[#8B1A1A] block p-3.5 transition-colors hover:bg-gray-100 hover:border-[#8B1A1A]" required>
                        @error('current_password')<div class="text-xs text-[#8B1A1A] font-medium ml-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-gray-700 ml-1">Password Baru <span class="text-red-600">*</span></label>
                        <input name="new_password" type="password" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#8B1A1A] focus:border-[#8B1A1A] block p-3.5 transition-colors hover:bg-gray-100 hover:border-[#8B1A1A]" required>
                        @error('new_password')<div class="text-xs text-[#8B1A1A] font-medium ml-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-gray-700 ml-1">Konfirmasi Password <span class="text-red-600">*</span></label>
                        <input name="new_password_confirmation" type="password" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#8B1A1A] focus:border-[#8B1A1A] block p-3.5 transition-colors hover:bg-gray-100 hover:border-[#8B1A1A]" required>
                    </div>

                    <div class="pt-4">
                        <button class="w-full bg-[#8B1A1A] text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-[#e8cccc] hover:bg-[#6B1010] hover:shadow-xl transition-all active:scale-95">
                            Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
