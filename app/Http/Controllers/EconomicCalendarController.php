<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EconomicCalendarController extends Controller
{
    private const BASE_URL = 'https://www.newsmaker.id/api/economic-calendar/';

    // offset minggu (relatif terhadap minggu ini) => nama endpoint
    private const TIMEFRAMES = [
        -1 => 'previous-week',
        0  => 'this-week',
        1  => 'next-week',
    ];

    public function index(Request $request): JsonResponse
    {
        try {
            $date      = trim((string) $request->query('date', ''));
            $startDate = trim((string) $request->query('start_date', ''));
            $endDate   = trim((string) $request->query('end_date', ''));
            $country   = strtolower(trim((string) $request->query('country', '')));
            $currency  = strtoupper(trim((string) $request->query('currency', '')));
            $impact    = $request->query('impact');
            $search    = trim((string) $request->query('search', ''));
            $category  = trim((string) $request->query('category', ''));

            // Validasi format tanggal
            foreach (['date' => $date, 'start_date' => $startDate, 'end_date' => $endDate] as $field => $value) {
                if ($value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                    return $this->error(422, "Format {$field} harus YYYY-MM-DD.");
                }
            }

            if ($impact !== null && $impact !== '' && !in_array((int) $impact, [1, 2, 3], true)) {
                return $this->error(422, 'Tingkat dampak harus bernilai 1, 2, atau 3.');
            }

            // Tentukan rentang tanggal yang diminta
            if ($date !== '') {
                $rangeStart = $rangeEnd = $date;
            } else {
                $rangeStart = $startDate ?: null;
                $rangeEnd   = $endDate ?: null;
            }

            // Tentukan minggu mana saja yang perlu diambil dari NewsMaker
            $offsets = $this->resolveWeekOffsets($rangeStart, $rangeEnd);

            $events = [];
            $failed = 0;

            foreach ($offsets as $offset) {
                $weekEvents = $this->fetchWeek(self::TIMEFRAMES[$offset]);

                if ($weekEvents === null) {
                    $failed++;
                    continue;
                }

                $events = array_merge($events, $weekEvents);
            }

            if ($failed === count($offsets) && count($offsets) > 0) {
                return $this->error(502, 'Gagal mengambil data dari NewsMaker.');
            }

            // Hapus duplikat
            $unique = [];
            foreach ($events as $event) {
                $key = $event['id'] ?? implode('|', [
                    $event['date'] ?? '', $event['time'] ?? '',
                    $event['currency'] ?? '', $event['title'] ?? '',
                ]);
                $unique[$key] = $event;
            }
            $events = array_values($unique);

            // Daftar kategori
            $categories = array_values(array_unique(array_filter(
                array_column($events, 'category'),
                fn ($v) => is_string($v) && trim($v) !== ''
            )));
            sort($categories);

            // Filter tanggal
            if ($rangeStart) {
                $events = array_filter($events, fn ($e) => ($e['date'] ?? '') >= $rangeStart);
            }
            if ($rangeEnd) {
                $events = array_filter($events, fn ($e) => ($e['date'] ?? '') <= $rangeEnd);
            }

            $countries = array_values(array_filter(array_map('trim', explode(',', $country))));

            if ($countries) {
                $events = array_filter($events, fn ($e) =>
                    in_array(strtolower($e['countryCode'] ?? ''), $countries, true));
            }

            if ($currency !== '') {
                $events = array_filter($events, fn ($e) => strtoupper($e['currency'] ?? '') === $currency);
            }

            if ($impact !== null && $impact !== '') {
                $events = array_filter($events, fn ($e) => (int) ($e['impact'] ?? 0) === (int) $impact);
            }

            if ($category !== '') {
                $events = array_filter($events, fn ($e) =>
                    mb_strtolower(trim($e['category'] ?? '')) === mb_strtolower($category));
            }

            if ($search !== '') {
                $events = array_filter($events, function ($e) use ($search) {
                    $text = implode(' ', [
                        $e['title'] ?? '', $e['currency'] ?? '',
                        $e['countryCode'] ?? '', $e['category'] ?? '',
                    ]);
                    return mb_stripos($text, $search) !== false;
                });
            }

            $events = array_values($events);

            usort($events, fn ($a, $b) => strcmp(
                ($a['date'] ?? '') . ' ' . ($a['time'] ?? ''),
                ($b['date'] ?? '') . ' ' . ($b['time'] ?? '')
            ));

            return response()->json([
                'status'     => 200,
                'message'    => 'OK',
                'total'      => count($events),
                'filters'    => compact('date', 'startDate', 'endDate', 'country', 'currency', 'impact', 'search', 'category'),
                'categories' => $categories,
                'data'       => $events,
            ]);
        } catch (\Throwable $e) {
            Log::error('Economic calendar exception', ['message' => $e->getMessage()]);

            return $this->error(
                502,
                config('app.debug') ? $e->getMessage() : 'Laravel gagal mengambil data kalender.'
            );
        }
    }

    /**
     * Menentukan offset minggu (-1, 0, 1) yang tumpang tindih dengan rentang tanggal.
     * Tanpa filter tanggal, hanya minggu ini.
     */
    private function resolveWeekOffsets(?string $start, ?string $end): array
    {
        if (!$start && !$end) {
            return [0];
        }

        $monday = Carbon::now('Asia/Jakarta')->startOfWeek(Carbon::MONDAY)->startOfDay();
        $rs = $start ? Carbon::parse($start, 'Asia/Jakarta')->startOfDay() : Carbon::create(2000, 1, 1, 0, 0, 0, 'Asia/Jakarta');
        $re = $end ? Carbon::parse($end, 'Asia/Jakarta')->endOfDay() : Carbon::create(2100, 1, 1, 0, 0, 0, 'Asia/Jakarta');

        $offsets = [];

        foreach (array_keys(self::TIMEFRAMES) as $offset) {
            $weekStart = $monday->copy()->addWeeks($offset);
            $weekEnd   = $weekStart->copy()->addDays(6)->endOfDay();

            if ($weekStart <= $re && $weekEnd >= $rs) {
                $offsets[] = $offset;
            }
        }

        return $offsets ?: [0];
    }

    /**
     * Ambil data satu minggu dari NewsMaker (cache 60 detik). Null jika gagal.
     */
    private function fetchWeek(string $timeframe): ?array
    {
        return Cache::remember("newsmaker_calendar_{$timeframe}", 60, function () use ($timeframe) {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; RifanSemarangNewsSync/1.0)',
            ])
                ->acceptJson()
                ->timeout(25)
                ->get(self::BASE_URL . $timeframe);

            if (!$response->successful()) {
                Log::error('NewsMaker HTTP error', [
                    'timeframe' => $timeframe,
                    'status'    => $response->status(),
                    'body'      => substr($response->body(), 0, 500),
                ]);
                return null;
            }

            $json = $response->json();

            return (is_array($json) && isset($json['data']) && is_array($json['data']))
                ? $json['data']
                : null;
        });
    }

    private function error(int $status, string $message): JsonResponse
    {
        return response()->json([
            'status'     => $status,
            'message'    => $message,
            'total'      => 0,
            'categories' => [],
            'data'       => [],
        ], $status);
    }
}
