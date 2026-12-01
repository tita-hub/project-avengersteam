<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Sinkron berita Newsmaker otomatis saat halaman dibuka.
 *
 * Kenapa perlu: perintah `news:sync-newsmaker` sudah dijadwalkan tiap
 * 15 menit di routes/console.php, tapi jadwal itu HANYA jalan kalau
 * `php artisan schedule:work` (atau cron di hosting) sedang berjalan.
 * Di Laragon biasanya tidak ada yang menjalankannya, jadi database
 * berhenti di berita lama.
 *
 * Dengan class ini, setiap kali Dashboard / Berita dibuka, Laravel cek:
 * kalau sudah lebih dari 15 menit sejak sinkron terakhir, ambil berita
 * terbaru dulu, baru tampilkan halaman.
 */
class NewsAutoSync
{
    /** Jeda minimal antar sinkron (menit). */
    private const INTERVAL_MINUTES = 15;

    /** Kalau gagal (internet mati / Newsmaker down), coba lagi setelah (menit). */
    private const RETRY_MINUTES = 3;

    private const FLAG_KEY = 'news:auto-sync:done';
    private const LOCK_KEY = 'news:auto-sync:lock';

    public static function run(): void
    {
        // Bisa dimatikan lewat .env: NEWS_AUTO_SYNC=false
        if (! config('services.newsmaker.auto_sync', true)) {
            return;
        }

        // Masih dalam jeda 15 menit -> tidak perlu sinkron
        if (Cache::has(self::FLAG_KEY)) {
            return;
        }

        // Cegah dua pengunjung menjalankan sinkron bersamaan
        $lock = Cache::lock(self::LOCK_KEY, 120);

        if (! $lock->get()) {
            return;
        }

        try {
            @set_time_limit(120);

            $exitCode = Artisan::call('news:sync-newsmaker', ['--limit' => 30]);

            $minutes = $exitCode === 0 ? self::INTERVAL_MINUTES : self::RETRY_MINUTES;
            Cache::put(self::FLAG_KEY, now()->toDateTimeString(), now()->addMinutes($minutes));

            if ($exitCode !== 0) {
                Log::warning('Auto sync berita: perintah selesai dengan kode ' . $exitCode, [
                    'output' => Artisan::output(),
                ]);
            }
        } catch (\Throwable $e) {
            // Halaman tetap tampil dengan berita yang sudah ada
            Cache::put(self::FLAG_KEY, 'gagal', now()->addMinutes(self::RETRY_MINUTES));
            Log::warning('Auto sync berita gagal: ' . $e->getMessage());
        } finally {
            $lock->release();
        }
    }
}
