@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">Monitor Absensi Real-time</h1>
        <p class="text-gray-500 mt-1 text-sm">Pantau kehadiran hari ini</p>
    </div>
</div>

<div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50/50 text-left text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-medium">Nama</th>
                    <th class="px-6 py-4 font-medium">Posisi</th>
                    <th class="px-6 py-4 font-medium">Jam Masuk</th>
                    <th class="px-6 py-4 font-medium">Lokasi/Foto Masuk</th>
                    <th class="px-6 py-4 font-medium">Jam Keluar</th>
                    <th class="px-6 py-4 font-medium">Lokasi/Foto Keluar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($employees as $e)
                    @php
                        $att = $attendanceToday->get($e->id);
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition duration-150">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $e->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $e->position?->nama_posisi }}</td>
                        <td class="px-6 py-4 text-gray-900">{{ $att?->jam_masuk ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($att && $att->jam_masuk)
                                <div class="flex flex-col gap-1 text-xs">
                                    @if($att->foto_masuk)
                                        <a href="{{ route('admin.file', ['path' => $att->foto_masuk]) }}" target="_blank" class="text-[#8B1A1A] hover:underline hover:text-[#6B1010] font-medium">Lihat Foto</a>
                                    @else
                                        <span class="text-gray-400 italic">No Foto</span>
                                    @endif

                                    @if($att->lokasi_masuk_lat)
                                        <a href="https://www.google.com/maps?q={{ $att->lokasi_masuk_lat }},{{ $att->lokasi_masuk_lng }}" target="_blank" class="text-[#8B1A1A] hover:underline hover:text-[#6B1010] font-medium flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            Maps
                                        </a>
                                    @endif
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-900">{{ $att?->jam_keluar ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($att && $att->jam_keluar)
                                <div class="flex flex-col gap-1 text-xs">
                                    @if($att->foto_keluar)
                                        <a href="{{ route('admin.file', ['path' => $att->foto_keluar]) }}" target="_blank" class="text-[#8B1A1A] hover:underline hover:text-[#6B1010] font-medium">Lihat Foto</a>
                                    @else
                                        <span class="text-gray-400 italic">No Foto</span>
                                    @endif

                                    @if($att->lokasi_keluar_lat)
                                        <a href="https://www.google.com/maps?q={{ $att->lokasi_keluar_lat }},{{ $att->lokasi_keluar_lng }}" target="_blank" class="text-[#8B1A1A] hover:underline hover:text-[#6B1010] font-medium flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            Maps
                                        </a>
                                    @endif
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
