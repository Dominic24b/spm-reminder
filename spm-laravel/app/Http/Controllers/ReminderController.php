<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReminderController extends Controller
{
    public function kirimSemua(Request $request)
    {
        $employees = Employee::whereNotNull('phone')->where('phone', '!=', '')->get();

        if ($employees->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada pegawai dengan nomor WhatsApp yang tersedia.');
        }

        $berhasil = 0;
        $gagal = 0;

        foreach ($employees as $employee) {
            $result = $this->kirimPesanWhatsApp($employee->phone, $employee->name);
            if ($result) {
                $berhasil++;
            } else {
                $gagal++;
            }
            // Tidak ada delay untuk pengiriman massal otomatis
        }

        $pesan = "Pengiriman selesai: {$berhasil} berhasil, {$gagal} gagal.";
        return redirect()->back()->with('success', $pesan);
    }

    public function kirimIndividual(Request $request, $employeeId)
    {
        $employee = Employee::findOrFail($employeeId);

        if (!$employee->phone) {
            return redirect()->back()->with('error', 'Pegawai ini belum memiliki nomor WhatsApp.');
        }

        $result = $this->kirimPesanWhatsApp($employee->phone, $employee->name);

        if ($result) {
            return response()->json(['success' => true, 'message' => "Pesan WhatsApp berhasil dikirim ke {$employee->name}."]);
        } else {
            return response()->json(['success' => false, 'message' => "Gagal mengirim pesan WhatsApp ke {$employee->name}."]);
        }
    }

    public function updatePhone(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer',
            'phone' => 'nullable|string|max:20'
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $employee->phone = $request->phone;
        $employee->save();

        return response()->json(['success' => true]);
    }

    private function kirimPesanWhatsApp($nomor, $nama)
    {
        $token = config('services.fonnte.token');

        if (!$token) {
            Log::warning('FONNTE_TOKEN tidak dikonfigurasi, menggunakan mode demo');
            return true; // Mode demo - selalu berhasil
        }

        // Format nomor Indonesia
        $nomor = $this->formatNomorIndonesia($nomor);

        $pesan = "🔔 *PENGINGAT SPM*\n\nHalo *{$nama}*,\n\nIni adalah pengingat untuk melengkapi SPM Anda.\n\n📋 *Mohon segera isi laporan kerja SPM melalui aplikasi SPM Management.*\n\nTerima kasih atas perhatiannya.\n\n_Sistem SPM Management_";

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomor,
                'message' => $pesan,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                Log::info("Pesan WhatsApp berhasil dikirim ke {$nama} ({$nomor})");
                return true;
            } else {
                Log::error("Gagal mengirim pesan WhatsApp ke {$nama} ({$nomor}): " . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error("Error mengirim pesan WhatsApp ke {$nama} ({$nomor}): " . $e->getMessage());
            return false;
        }
    }

    private function formatNomorIndonesia($nomor)
    {
        // Hapus semua karakter non-digit
        $nomor = preg_replace('/\D/', '', $nomor);

        // Jika dimulai dengan 0, ganti dengan 62
        if (substr($nomor, 0, 1) === '0') {
            $nomor = '62' . substr($nomor, 1);
        }

        // Jika belum dimulai dengan 62, tambahkan
        if (substr($nomor, 0, 2) !== '62') {
            $nomor = '62' . $nomor;
        }

        return $nomor;
    }
}
