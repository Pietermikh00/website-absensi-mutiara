<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class KaryawanAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();

        $yesterday = now()->subDay()->toDateString();
        $attendanceYesterday = Attendance::query()
            ->where('employee_id', $user->id)
            ->whereDate('tanggal', $yesterday)
            ->first();
        if ($attendanceYesterday && $attendanceYesterday->jam_masuk && ! $attendanceYesterday->jam_keluar) {
            $attendanceYesterday->update(['jam_keluar' => '23:59:59']);
        }

        $attendance = Attendance::query()
            ->where('employee_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        $leaveToday = LeaveRequest::query()
            ->where('employee_id', $user->id)
            ->where('status', 'approved')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->first();

        $user->loadMissing('officeLocation');
        $office = $user->officeLocation ? [
            'name' => $user->officeLocation->name,
            'lat' => (float) $user->officeLocation->latitude,
            'lng' => (float) $user->officeLocation->longitude,
            'radius' => (int) $user->officeLocation->radius,
        ] : null;

        return view('karyawan.attendance.index', [
            'attendance' => $attendance,
            'leaveToday' => $leaveToday,
            'office' => $office,
        ]);
    }

    public function clockIn(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();
        $tanggalStore = now()->startOfDay()->toDateTimeString();

        $leaveToday = LeaveRequest::query()
            ->where('employee_id', $user->id)
            ->where('status', 'approved')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->exists();
        if ($leaveToday) {
            return back()->with('status', 'Kamu sedang izin hari ini, tidak bisa clock in.');
        }

        $data = $request->validate([
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'foto_masuk' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:4096'],
        ]);

        if (! $this->isWithinOffice((float) $data['lat'], (float) $data['lng'])) {
            return back()->with('status', 'Lokasi di luar radius kantor.');
        }

        $attendance = Attendance::query()
            ->where('employee_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($attendance && $attendance->jam_masuk) {
            return back()->with('status', 'Kamu sudah clock in hari ini.');
        }

        $fotoPath = null;
        if ($request->hasFile('foto_masuk')) {
            $fotoPath = $this->storeCompressedImage($request->file('foto_masuk'), 'absensi', 75, 1080);
        }

        if ($attendance) {
            $attendance->update([
                'jam_masuk' => now()->format('H:i:s'),
                'lokasi_masuk_lat' => (float) $data['lat'],
                'lokasi_masuk_lng' => (float) $data['lng'],
                'foto_masuk' => $fotoPath,
            ]);
        } else {
            try {
                Attendance::create([
                    'employee_id' => $user->id,
                    'tanggal' => $tanggalStore,
                    'jam_masuk' => now()->format('H:i:s'),
                    'lokasi_masuk_lat' => (float) $data['lat'],
                    'lokasi_masuk_lng' => (float) $data['lng'],
                    'foto_masuk' => $fotoPath,
                ]);
            } catch (\Illuminate\Database\QueryException $e) {
                // Catch duplicate entry error (Race Condition)
                if ($e->errorInfo[1] == 1062 || str_contains($e->getMessage(), 'Constraint violation') || str_contains($e->getMessage(), 'UNIQUE constraint failed')) {
                    return back()->with('status', 'Kamu sudah clock in hari ini.');
                }
                throw $e;
            }
        }

        return back()->with('status', 'Clock in berhasil.');
    }

    public function clockOut(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();

        $data = $request->validate([
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'foto_keluar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:4096'],
        ]);

        if (! $this->isWithinOffice((float) $data['lat'], (float) $data['lng'])) {
            return back()->with('status', 'Lokasi di luar radius kantor.');
        }

        $attendance = Attendance::query()
            ->where('employee_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (! $attendance || ! $attendance->jam_masuk) {
            return back()->with('status', 'Kamu belum clock in hari ini.');
        }

        if ($attendance->jam_keluar) {
            return back()->with('status', 'Kamu sudah clock out hari ini.');
        }

        $fotoPath = null;
        if ($request->hasFile('foto_keluar')) {
            $fotoPath = $this->storeCompressedImage($request->file('foto_keluar'), 'absensi', 75, 1080);
        }

        $attendance->update([
            'jam_keluar' => now()->format('H:i:s'),
            'lokasi_keluar_lat' => (float) $data['lat'],
            'lokasi_keluar_lng' => (float) $data['lng'],
            'foto_keluar' => $fotoPath,
        ]);

        return back()->with('status', 'Clock out berhasil.');
    }

    public function history(Request $request)
    {
        $user = $request->user();
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        $start = Carbon::create($year, $month, 1)->startOfMonth()->startOfDay()->toDateTimeString();
        $end = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay()->toDateTimeString();

        $attendances = Attendance::query()
            ->where('employee_id', $user->id)
            ->whereBetween('tanggal', [$start, $end])
            ->orderByDesc('tanggal')
            ->paginate(20)
            ->appends([
                'month' => $month,
                'year' => $year,
            ]);

        return view('karyawan.attendance.history', compact('attendances', 'month', 'year'));
    }

    public function slipCsv(Request $request)
    {
        $user = $request->user();
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        $start = Carbon::create($year, $month, 1)->startOfMonth()->startOfDay()->toDateTimeString();
        $end = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay()->toDateTimeString();

        $rows = Attendance::query()
            ->where('employee_id', $user->id)
            ->whereBetween('tanggal', [$start, $end])
            ->orderBy('tanggal')
            ->get();

        $filename = "slip-kehadiran-{$year}-".str_pad((string) $month, 2, '0', STR_PAD_LEFT).'.xls';

        $monthName = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        $html = '
        <html>
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <style>
                table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
                th, td { border: 1px solid #000000; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                .title { font-size: 16px; font-weight: bold; margin-bottom: 20px; text-align: center; }
                .info { margin-bottom: 15px; }
            </style>
        </head>
        <body>
            <div class="title">SLIP KEHADIRAN KARYAWAN</div>
            <div class="info">
                <table>
                    <tr>
                        <td style="border:none; width: 150px;">Nama Karyawan</td>
                        <td style="border:none;">: ' . htmlspecialchars($user->name) . '</td>
                    </tr>
                    <tr>
                        <td style="border:none;">Periode</td>
                        <td style="border:none;">: ' . htmlspecialchars($monthName) . '</td>
                    </tr>
                    <tr>
                        <td style="border:none;">Perusahaan</td>
                        <td style="border:none;">: PT Mutiara Jaya Express</td>
                    </tr>
                </table>
            </div>
            <br>
            <table>
                <thead>
                    <tr>
                        <th style="background-color: #8B1A1A; color: white;">Tanggal</th>
                        <th style="background-color: #8B1A1A; color: white;">Jam Masuk</th>
                        <th style="background-color: #8B1A1A; color: white;">Jam Keluar</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($rows as $row) {
            $html .= '<tr>
                <td>' . ($row->tanggal ? $row->tanggal->translatedFormat('d F Y') : '-') . '</td>
                <td>' . ($row->jam_masuk ?? '-') . '</td>
                <td>' . ($row->jam_keluar ?? '-') . '</td>
            </tr>';
        }

        $html .= '
                </tbody>
            </table>
        </body>
        </html>';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function storeCompressedImage($file, string $folder, int $quality, int $maxWidth): ?string
    {
        if (! function_exists('imagecreatefromjpeg')) {
            return $file->store($folder, 'public');
        }

        $mime = (string) $file->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png'], true)) {
            return $file->store($folder, 'public');
        }

        $sourcePath = $file->getRealPath();
        if (! $sourcePath) {
            return $file->store($folder, 'public');
        }

        $image = $mime === 'image/png'
            ? @imagecreatefrompng($sourcePath)
            : @imagecreatefromjpeg($sourcePath);

        if (! $image) {
            return $file->store($folder, 'public');
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $newWidth = $width;
        $newHeight = $height;

        if ($width > $maxWidth) {
            $ratio = $maxWidth / $width;
            $newWidth = $maxWidth;
            $newHeight = (int) round($height * $ratio);
        }

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $dir = $folder.'/'.now()->format('Y/m');
        Storage::disk('public')->makeDirectory($dir);
        $filename = now()->format('YmdHis').'-'.bin2hex(random_bytes(6)).'.jpg';
        $path = $dir.'/'.$filename;
        $fullPath = Storage::disk('public')->path($path);

        imagejpeg($canvas, $fullPath, $quality);
        imagedestroy($canvas);
        imagedestroy($image);

        return $path;
    }

    private function isWithinOffice(float $lat, float $lng): bool
    {
        $user = auth()->user();
        
        // If user has no specific office assigned, allow attendance from anywhere
        if (! $user->office_location_id) {
            return true;
        }

        $office = $user->officeLocation;
        
        // Safety check if relation is missing despite id being set
        if (! $office) {
            return true;
        }

        $distance = $this->haversineMeters($lat, $lng, (float) $office->latitude, (float) $office->longitude);

        return $distance <= $office->radius;
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
