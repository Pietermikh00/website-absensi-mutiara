<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Gambar hitam untuk semua foto absensi
        $fotoPath = 'absensi/black.jpg';
        $disk = Storage::disk('public');
        if (! $disk->exists($fotoPath)) {
            $img = imagecreatetruecolor(400, 400);
            imagefill($img, 0, 0, imagecolorallocate($img, 0, 0, 0));
            ob_start();
            imagejpeg($img, null, 85);
            $data = ob_get_clean();
            imagedestroy($img);
            $disk->put($fotoPath, $data);
        }

        $admin = User::where('role', 'admin')->first();

        // 2) Karyawan dummy (~12) + posisi
        $dummies = [
            ['Andi Pratama', 'Driver - Operasional', 'OPS-DRV'],
            ['Siti Rahmawati', 'Customer Service - Head Office', 'CS-HO'],
            ['Budi Santoso', 'Warehouse Staff - Gudang Bekasi', 'WH-BKS'],
            ['Dewi Lestari', 'Finance - Head Office Bekasi', 'FIN-HO'],
            ['Eko Nugroho', 'Courier - Jakarta', 'CR-JKT'],
            ['Fitri Handayani', 'Admin Operasional - Jelambar', 'ADM-JLB'],
            ['Galih Saputra', 'Driver - Operasional', 'OPS-DRV'],
            ['Hana Wijaya', 'Account Officer - Head Office', 'AO-HO'],
            ['Irfan Maulana', 'Warehouse Staff - Gudang Jakarta', 'WH-JKT'],
            ['Joko Susilo', 'Courier - Bekasi', 'CR-BKS'],
            ['Kartika Sari', 'HRD Staff - Head Office', 'HR-STF'],
            ['Lukman Hakim', 'Supervisor - Operasional', 'SPV-OPS'],
        ];

        $employees = [];
        foreach ($dummies as $i => [$name, $posisi, $kode]) {
            $position = Position::firstOrCreate(
                ['kode_posisi' => $kode],
                ['nama_posisi' => $posisi, 'deskripsi' => $posisi]
            );

            $phone = '08130000'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT);

            $employees[] = User::updateOrCreate(
                ['phone' => $phone],
                [
                    'name' => $name,
                    'password' => 'password',
                    'role' => 'employee',
                    'position_id' => $position->id,
                    'status' => 'aktif',
                    'tanggal_masuk' => now()->subMonths(rand(3, 36))->toDateString(),
                    'alamat' => 'Jl. Contoh No. '.($i + 1).', Bekasi',
                    'kontak_darurat' => 'Keluarga - 0812000'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                ]
            );
        }

        // Sertakan juga karyawan yang sudah ada
        $allEmployees = User::where('role', 'employee')->get();

        // 3) Riwayat absensi: 20 hari kerja terakhir per karyawan
        $days = [];
        $cursor = now()->copy();
        while (count($days) < 20) {
            if (! $cursor->isWeekend()) {
                $days[] = $cursor->copy();
            }
            $cursor->subDay();
        }

        foreach ($allEmployees as $emp) {
            foreach ($days as $day) {
                // sesekali "alpha" (tidak hadir) supaya realistis
                $alpha = rand(1, 12) === 1;

                if ($alpha) {
                    Attendance::updateOrCreate(
                        ['employee_id' => $emp->id, 'tanggal' => $day->toDateString()],
                        ['status' => 'alpha', 'jam_masuk' => null, 'jam_keluar' => null]
                    );
                    continue;
                }

                $masukH = rand(7, 8);
                $masukM = $masukH === 8 ? rand(0, 25) : rand(40, 59);
                $jamMasuk = sprintf('%02d:%02d:%02d', $masukH, $masukM, rand(0, 59));
                $jamKeluar = sprintf('%02d:%02d:%02d', rand(17, 18), rand(0, 45), rand(0, 59));

                Attendance::updateOrCreate(
                    ['employee_id' => $emp->id, 'tanggal' => $day->toDateString()],
                    [
                        'jam_masuk' => $jamMasuk,
                        'jam_keluar' => $jamKeluar,
                        'lokasi_masuk_lat' => -6.2 - (rand(0, 9000) / 100000),
                        'lokasi_masuk_lng' => 106.8 + (rand(0, 9000) / 100000),
                        'lokasi_keluar_lat' => -6.2 - (rand(0, 9000) / 100000),
                        'lokasi_keluar_lng' => 106.8 + (rand(0, 9000) / 100000),
                        'foto_masuk' => $fotoPath,
                        'foto_keluar' => $fotoPath,
                        'status' => 'hadir',
                    ]
                );
            }
        }

        // 4) Pengajuan izin / cuti (~14) dengan status beragam
        $tipes = ['sakit', 'cuti_tahunan', 'menikah', 'duka_keluarga_inti', 'melahirkan'];
        $alasanMap = [
            'sakit' => 'Demam dan perlu istirahat.',
            'cuti_tahunan' => 'Liburan keluarga.',
            'menikah' => 'Acara pernikahan.',
            'duka_keluarga_inti' => 'Berduka cita keluarga inti.',
            'melahirkan' => 'Cuti melahirkan.',
        ];
        $statuses = ['approved', 'approved', 'pending', 'rejected', 'cancelled'];

        for ($i = 0; $i < 14; $i++) {
            $emp = $allEmployees->random();
            $tipe = $tipes[array_rand($tipes)];
            $status = $statuses[array_rand($statuses)];
            $mulai = now()->copy()->subDays(rand(-10, 40));
            $selesai = $mulai->copy()->addDays(rand(0, 3));

            LeaveRequest::create([
                'employee_id' => $emp->id,
                'tipe' => $tipe,
                'tanggal_mulai' => $mulai->toDateString(),
                'tanggal_selesai' => $selesai->toDateString(),
                'alasan' => $alasanMap[$tipe] ?? 'Pengajuan izin.',
                'status' => $status,
                'approved_by' => in_array($status, ['approved', 'rejected'], true) ? $admin?->id : null,
                'approval_date' => in_array($status, ['approved', 'rejected'], true) ? now()->subDays(rand(1, 5)) : null,
            ]);
        }

        $this->command?->info('Dummy data: '.count($dummies).' karyawan baru, riwayat absensi 20 hari, 14 pengajuan izin.');
    }
}
