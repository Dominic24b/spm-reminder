<?php

namespace App\Console\Commands;

use App\Models\Employee;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SendSpmReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-spm-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim reminder SPM ke pegawai via WhatsApp';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Memulai pengiriman reminder SPM otomatis...');

        // Ambil pegawai yang SPM-nya jatuh tempo hari ini dan belum dikirim reminder
        $employees = Employee::where('spm_due_date', now()->toDateString())
            ->where('reminder_sent', false)
            ->get();

        if ($employees->isEmpty()) {
            $this->info('ℹ️ Tidak ada pegawai yang perlu dikirim reminder hari ini.');
            return;
        }

        $this->info("📱 Ditemukan {$employees->count()} pegawai yang perlu dikirim reminder hari ini.");
        $this->newLine();

        $successCount = 0;
        $failCount = 0;

        foreach ($employees as $employee) {
            if ($this->sendWhatsAppReminder($employee)) {
                $successCount++;
            } else {
                $failCount++;
            }

            // Delay 2 detik antara pengiriman untuk menghindari rate limit
            sleep(2);
        }

        $this->newLine();
        $this->info("📊 Ringkasan Pengiriman:");
        $this->info("✅ Berhasil: {$successCount} pesan");
        $this->info("❌ Gagal: {$failCount} pesan");
        $this->info('🎉 Selesai mengirim reminder SPM otomatis.');
    }

    private function sendWhatsAppReminder(Employee $employee): bool
    {
        // Menggunakan WhatsApp API Gateway (seperti 360Dialog atau Wablas)
        // Untuk implementasi nyata, ganti dengan API WhatsApp yang sesuai

        $message = "🔔 *REMINDER SPM*\n\nHalo *{$employee->name}*,\n\nIni adalah pengingat otomatis bahwa:\n\n📋 *SPM Anda jatuh tempo hari ini*\n📅 *Tanggal:* {$employee->spm_due_date}\n🏢 *Unit:* {$employee->position}\n\n⚠️ *Mohon segera lengkapi SPM Anda melalui aplikasi SPM Management.*\n\nTerima kasih atas perhatiannya.\n\n_Sistem SPM Management_";

        try {
            // Untuk demo, kita simulasi pengiriman WhatsApp
            // Dalam implementasi nyata, ganti dengan API WhatsApp yang sesuai

            $wablasToken = env('WABLAS_API_TOKEN', 'your-wablas-token-here');

            if ($wablasToken === 'your-wablas-token-here') {
                // Mode demo - simulasi pengiriman
                $this->warn("⚠️ Mode Demo: Simulasi pengiriman WhatsApp ke {$employee->name}");
                $this->info("📱 Pesan yang akan dikirim:");
                $this->line("   Nomor: {$this->formatPhoneNumber($employee->phone)}");
                $this->line("   Pesan: " . str_replace("\n", " | ", $message));
                sleep(1); // Simulasi delay
                $employee->update(['reminder_sent' => true]);
                $this->info("✅ [DEMO] Reminder berhasil dikirim ke {$employee->name}");
                return true;
            }

            // Implementasi nyata dengan Wablas API
            $response = Http::withHeaders([
                'Authorization' => $wablasToken,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->post('https://wablas.com/api/send-message', [
                'phone' => $this->formatPhoneNumber($employee->phone),
                'message' => $message,
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                if (isset($responseData['status']) && $responseData['status'] === true) {
                    $employee->update(['reminder_sent' => true]);
                    $this->info("✅ Reminder berhasil dikirim ke {$employee->name} ({$employee->phone})");
                    return true;
                } else {
                    $this->error("❌ Gagal mengirim reminder ke {$employee->name}: " . ($responseData['message'] ?? 'Unknown error'));
                    return false;
                }
            } else {
                $this->error("❌ HTTP Error mengirim reminder ke {$employee->name}: " . $response->status() . ' - ' . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            $this->error("❌ Exception mengirim reminder ke {$employee->name}: " . $e->getMessage());
            return false;
        }
    }

    private function formatPhoneNumber(string $phone): string
    {
        // Format nomor telepon untuk WhatsApp API
        // Hapus semua karakter non-digit
        $phone = preg_replace('/\D/', '', $phone);

        // Jika dimulai dengan 0, ganti dengan 62
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        // Jika belum dimulai dengan 62, tambahkan
        if (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        return $phone;
    }
}
