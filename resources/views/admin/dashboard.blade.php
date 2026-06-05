@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-2 sm:px-0 mt-8">
<!-- Skeleton Loader to prevent CLS -->
<div id="skeletonLoader">
    <style>
        .skeleton-loader { width: 100%; padding: 20px; }
        .skeleton-header { height: 40px; background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; border-radius: 8px; margin-bottom: 24px; width: 300px; }
        .skeleton-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .skeleton-card-sm { height: 100px; background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; border-radius: 16px; }
        .skeleton-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .skeleton-card-lg { height: 120px; background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; border-radius: 16px; }
        .skeleton-chart { height: 350px; background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; border-radius: 16px; }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
    </style>
    <div class="skeleton-loader">
        <div class="skeleton-header"></div>
        <div class="skeleton-grid">
            <div class="skeleton-card-sm"></div>
            <div class="skeleton-card-sm"></div>
            <div class="skeleton-card-sm"></div>
            <div class="skeleton-card-sm"></div>
            <div class="skeleton-card-sm"></div>
            <div class="skeleton-card-sm"></div>
        </div>
        <div class="skeleton-stats">
            <div class="skeleton-card-lg"></div>
            <div class="skeleton-card-lg"></div>
            <div class="skeleton-card-lg"></div>
            <div class="skeleton-card-lg"></div>
        </div>
        <div class="skeleton-chart"></div>
    </div>
</div>

<div id="dashboardContent" style="display: none;">
<div class="flex flex-col gap-6">
    <!-- Header Section -->
    <div class="bg-[#8B1A1A] rounded-2xl p-6 shadow-lg flex flex-col items-center gap-4 text-center">

        <div class="w-full text-center">
            <h1 class="text-2xl font-bold text-white tracking-tight">Dashboard Admin</h1>
            <p class="text-white/90 text-sm mt-1 font-medium tracking-wide">Ringkasan kehadiran dan aktivitas terbaru</p>
        </div>

        <div class="inline-flex items-center gap-2 text-white bg-white/10 px-4 py-2 rounded-xl border border-white/20 backdrop-blur-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="font-medium text-sm">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
        <a href="{{ route('admin.attendance.monitor') }}" class="bg-white p-4 md:p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-[#e8cccc] transition group hover:-translate-y-0.5">
            <div class="w-10 h-10 md:w-12 md:h-12 mx-auto bg-[#F6E3B0] rounded-xl flex items-center justify-center text-[#8B1A1A] mb-3 group-hover:scale-105 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 text-sm md:text-base text-center group-hover:text-[#8B1A1A] transition-colors">Monitor</h3>
        </a>

        <a href="{{ route('admin.karyawan.index') }}" class="bg-white p-4 md:p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-[#e8cccc] transition group hover:-translate-y-0.5">
            <div class="w-10 h-10 md:w-12 md:h-12 mx-auto bg-[#F6E3B0] rounded-xl flex items-center justify-center text-[#8B1A1A] mb-3 group-hover:scale-105 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 text-sm md:text-base text-center group-hover:text-[#8B1A1A] transition-colors">Karyawan</h3>
        </a>

        <a href="{{ route('admin.leave.index') }}" class="bg-white p-4 md:p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-[#e8cccc] transition group hover:-translate-y-0.5">
            <div class="w-10 h-10 md:w-12 md:h-12 mx-auto bg-[#F6E3B0] rounded-xl flex items-center justify-center text-[#8B1A1A] mb-3 group-hover:scale-105 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 text-sm md:text-base text-center group-hover:text-[#8B1A1A] transition-colors">Izin / Cuti</h3>
        </a>

        <a href="{{ route('admin.reports.index') }}" class="bg-white p-4 md:p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-[#e8cccc] transition group hover:-translate-y-0.5">
            <div class="w-10 h-10 md:w-12 md:h-12 mx-auto bg-[#F6E3B0] rounded-xl flex items-center justify-center text-[#8B1A1A] mb-3 group-hover:scale-105 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 text-sm md:text-base text-center group-hover:text-[#8B1A1A] transition-colors">Laporan</h3>
        </a>

    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-[#e8cccc] transition">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <div class="p-3 bg-[#F6E3B0] rounded-xl text-[#8B1A1A] w-fit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <div class="text-sm text-gray-500 font-medium">Hadir Hari Ini</div>
                    <div class="text-2xl font-semibold text-gray-900 tracking-tight stats-hadir-hari-ini">{{ $hadirHariIni }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-[#e8cccc] transition">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <div class="p-3 bg-[#F6E3B0] rounded-xl text-[#8B1A1A] w-fit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <div class="text-sm text-gray-500 font-medium">Total Karyawan</div>
                    <div class="text-2xl font-semibold text-gray-900 tracking-tight stats-total-karyawan">{{ $totalEmployees }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-[#e8cccc] transition">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <div class="p-3 bg-[#F6E3B0] rounded-xl text-[#8B1A1A] w-fit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <div class="text-sm text-gray-500 font-medium">Izin Menunggu</div>
                    <div class="text-2xl font-semibold text-gray-900 tracking-tight stats-pending-leaves">{{ $pendingLeaves ?? 0 }}</div>
                </div>
            </div>
        </div>

    </div>
</div>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function refreshStats() {
            fetch('{{ route('admin.dashboard.stats') }}')
                .then(response => response.json())
                .then(data => {
                    // Update stats
                    document.querySelector('.stats-hadir-hari-ini').textContent = data.hadirHariIni;
                    document.querySelector('.stats-total-karyawan').textContent = data.totalEmployees;
                    document.querySelector('.stats-pending-leaves').textContent = data.pendingLeaves;
                })
                .catch(error => console.error('Error refreshing stats:', error));
        }

        // Refresh every 10 seconds
        setInterval(refreshStats, 10000);
    });
</script>

<!-- Script to handle Skeleton Loader -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Function to switch view
        function hideSkeleton() {
            const skeleton = document.getElementById('skeletonLoader');
            const content = document.getElementById('dashboardContent');
            
            if (skeleton && content && skeleton.style.display !== 'none') {
                skeleton.style.display = 'none';
                content.style.display = 'block';
                
                // Trigger chart resize to ensure it renders correctly after being hidden
                window.dispatchEvent(new Event('resize'));
            }
        }

        // Show content when fully loaded
        window.addEventListener('load', hideSkeleton);
        
        // Fallback: Force show content after 2 seconds max (in case of hanging resources)
        setTimeout(hideSkeleton, 2000);
    });
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }
</style>

