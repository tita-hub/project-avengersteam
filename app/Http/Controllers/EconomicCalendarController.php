<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EconomicCalendarController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            // Mengambil data kalender dari NewsMaker.
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; RifanSemarangNewsSync/1.0)'
            ])
                ->acceptJson()
                ->timeout(25)
                ->get('https://www.newsmaker.id/api/economic-calendar/this-week');

            if (!$response->successful()) {
                Log::error('NewsMaker HTTP error', [
                    'status' => $response->status(),
                    'body' => substr($response->body(), 0, 1000),
                ]);

                return response()->json([
                    'status' => 502,
                    'message' => 'NewsMaker mengembalikan HTTP ' . $response->status(),
                    'total' => 0,
                    'categories' => [],
                    'data' => [],
                ], 502);
            }

            $result = $response->json();

            if (
                !is_array($result) ||
                !isset($result['data']) ||
                !is_array($result['data'])
            ) {
                return response()->json([
                    'status' => 502,
                    'message' => 'Format data dari NewsMaker tidak sesuai.',
                    'total' => 0,
                    'categories' => [],
                    'data' => [],
                ], 502);
            }

            $events = $result['data'];

            // Mengambil parameter filter.
            $date = $request->query('date');
            $startDate = $request->query('start_date');
            $endDate = $request->query('end_date');
            $country = strtolower(trim($request->query('country', '')));
            $currency = strtoupper(trim($request->query('currency', '')));
            $impact = $request->query('impact');
            $search = trim($request->query('search', ''));
            $startDate = $request->query('start_date');
            $endDate = $request->query('end_date');
            $category = trim($request->query('category', ''));

            // Validasi format tanggal.
            foreach ([
                'date' => $date,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ] as $field => $value) {
                if (
                    $value !== null &&
                    $value !== '' &&
                    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)
                ) {
                    return response()->json([
                        'status' => 422,
                        'message' => "Format {$field} harus YYYY-MM-DD.",
                        'total' => 0,
                        'data' => [],
                    ], 422);
                }
            }

            // Daftar kategori diambil dari data sumber.
            $categories = $result['categories'] ?? [];

            if (!is_array($categories) || empty($categories)) {
                $categories = array_column($events, 'category');
            }

            $categories = array_values(array_unique(array_filter(
                $categories,
                fn ($value) => is_string($value) && trim($value) !== ''
            )));

            sort($categories);

            // Filter tanggal tertentu.
            if ($date) {
                $events = array_filter($events, function ($event) use ($date) {
                    return ($event['date'] ?? '') === $date;
                });
            } else {
                // Filter rentang tanggal.
                if ($startDate) {
                    $events = array_filter($events, function ($event) use ($startDate) {
                        return ($event['date'] ?? '') >= $startDate;
                    });
                }

                if ($endDate) {
                    $events = array_filter($events, function ($event) use ($endDate) {
                        return ($event['date'] ?? '') <= $endDate;
                    });
                }
            }

            // Filter rentang tanggal
            if (
                $startDate &&
                $endDate &&
                preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) &&
                preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)
            ) {
                $events = array_filter($events, function ($event) use ($startDate, $endDate) {
                    $eventDate = $event['date'] ?? '';

                    return $eventDate >= $startDate && $eventDate <= $endDate;
                });
            }

            // Filter negara.
            if ($country !== '') {
                $events = array_filter($events, function ($event) use ($country) {
                    return strtolower($event['countryCode'] ?? '') === $country;
                });
            }

            // Filter mata uang.
            if ($currency !== '') {
                $events = array_filter($events, function ($event) use ($currency) {
                    return strtoupper($event['currency'] ?? '') === $currency;
                });
            }

            // Filter tingkat dampak: 1 rendah, 2 sedang, 3 tinggi.
            if ($impact !== null && $impact !== '') {
                if (!in_array((int) $impact, [1, 2, 3], true)) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'Tingkat dampak harus bernilai 1, 2, atau 3.',
                        'total' => 0,
                        'data' => [],
                    ], 422);
                }

                $events = array_filter($events, function ($event) use ($impact) {
                    return (int) ($event['impact'] ?? 0) === (int) $impact;
                });
            }

            // Filter kategori ekonomi.
            if ($category !== '') {
                $events = array_filter($events, function ($event) use ($category) {
                    return mb_strtolower(trim($event['category'] ?? '')) ===
                        mb_strtolower($category);
                });
            }

            // Pencarian berdasarkan nama, mata uang, negara, atau kategori.
            if ($search !== '') {
                $events = array_filter($events, function ($event) use ($search) {
                    $searchableText = implode(' ', [
                        $event['title'] ?? '',
                        $event['currency'] ?? '',
                        $event['countryCode'] ?? '',
                        $event['category'] ?? '',
                    ]);

                    return mb_stripos($searchableText, $search) !== false;
                });
            }

            // Susun ulang indeks array.
            $events = array_values($events);

            // Urutkan berdasarkan tanggal dan waktu.
            usort($events, function ($a, $b) {
                $dateA = ($a['date'] ?? '') . ' ' . ($a['time'] ?? '');
                $dateB = ($b['date'] ?? '') . ' ' . ($b['time'] ?? '');

                return strcmp($dateA, $dateB);
            });

            return response()->json([
                'status' => 200,
                'message' => 'OK',
                'total' => count($events),
                'filters' => [
                    'date' => $date,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'country' => $country,
                    'currency' => $currency,
                    'impact' => $impact,
                    'search' => $search,
                    'category' => $category,
                ],
                'categories' => $categories,
                'data' => $events,
            ]);

        } catch (\Throwable $e) {
            Log::error('Economic calendar exception', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 502,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Laravel gagal mengambil data kalender.',
                'total' => 0,
                'categories' => [],
                'data' => [],
            ], 502);
        }
    }
}
