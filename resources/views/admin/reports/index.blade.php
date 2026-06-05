@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-8 md:p-10 text-center">

        <!-- Icon -->
        <div class="mx-auto w-16 h-16 rounded-2xl bg-[#F6E3B0] text-[#8B1A1A] flex items-center justify-center mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Laporan Kehadiran</h1>
        <p class="text-gray-500 mt-1 text-sm">Rekap data kehadiran karyawan untuk periode berjalan.</p>

        <!-- Periode -->
        <div class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-full bg-[#F6E3B0] text-[#8B1A1A] text-sm font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            Periode: {{ \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') }}
        </div>

        <!-- Preview isi Excel -->
        <div class="mt-8 text-left bg-gray-50 border border-gray-100 rounded-2xl p-6">
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-4">Isi Berkas Excel</h2>

            <div class="text-xs font-semibold text-[#8B1A1A] uppercase tracking-wide mb-2">Data Kehadiran</div>
            <div class="flex flex-wrap gap-2 mb-5">
                @foreach(['Tanggal', 'Nama', 'Posisi', 'Jam Masuk', 'Jam Keluar'] as $kolom)
                    <span class="px-3 py-1 rounded-lg bg-white border border-gray-200 text-gray-600 text-xs font-medium">{{ $kolom }}</span>
                @endforeach
            </div>

            <div class="text-xs font-semibold text-[#8B1A1A] uppercase tracking-wide mb-2">Rekap Izin / Cuti</div>
            <div class="flex flex-wrap gap-2">
                @foreach(['Nama', 'Posisi', 'Tipe', 'Tanggal Mulai', 'Tanggal Selesai', 'Alasan', 'Status', 'Disetujui Oleh'] as $kolom)
                    <span class="px-3 py-1 rounded-lg bg-white border border-gray-200 text-gray-600 text-xs font-medium">{{ $kolom }}</span>
                @endforeach
            </div>
        </div>

        <!-- Tombol Export -->
        <a href="{{ route('admin.reports.attendance.csv', ['start_date' => $start_date, 'end_date' => $end_date]) }}"
           class="mt-8 w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-[#8B1A1A] text-white text-base font-bold shadow-lg shadow-[#e8cccc] hover:bg-[#6B1010] hover:shadow-xl active:scale-[0.99] transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" /></svg>
            Export Excel
        </a>
        <p class="text-xs text-gray-400 mt-3">Berkas akan diunduh dalam format .xls dan dapat dibuka di Microsoft Excel.</p>
    </div>
</div>
@endsection
