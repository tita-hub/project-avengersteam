<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Support\NewsAutoSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        // Ambil berita terbaru dari Newsmaker kalau sudah > 15 menit
        NewsAutoSync::run();

        // Ambil kata kunci dari kotak pencarian (?q=...)
        $q = trim((string) $request->query('q', ''));

        $news = News::query()
            ->when($q !== '', function ($query) use ($q) {
                // Supaya karakter % dan _ diketik apa adanya, tidak dianggap wildcard
                $keyword = '%' . addcslashes($q, '%_\\') . '%';

                $query->where(function ($w) use ($keyword) {
                    $w->where('title', 'like', $keyword)
                      ->orWhere('excerpt', 'like', $keyword)
                      ->orWhere('category', 'like', $keyword);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString(); // kata kunci tetap terbawa saat pindah halaman

        return view('news.index', [
            'news' => $news,
        ]);
    }

    public function show(News $news)
    {
        if (blank($news->content) && $news->external_url) {
            $html = $this->fetchNewsmakerContent($news->external_url);

            if ($html) {
                $news->content = $html;
                $news->save();
            }
        }

        return view('news.show', ['news' => $news]);
    }

    private function fetchNewsmakerContent(string $url): ?string
    {
        try {
            $res = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; RifanSemarangNewsSync/1.0)',
                    'RSC'        => '1',
                    'Accept'     => 'text/x-component',
                ])
                ->timeout(20)
                ->retry(2, 500)
                ->get($url, ['_rsc' => '1abc2']);

            if (! $res->successful()) {
                return null;
            }

            $body = $res->body();
            $html = null;

            // Kasus 1: isi artikel dikirim sebagai chunk terpisah ("html":"$10")
            if (preg_match('/"html":"\$([0-9a-f]+)"/i', $body, $m)) {
                $pattern = '/(?:^|\n)' . preg_quote($m[1], '/') . ':T([0-9a-f]+),/i';

                if (preg_match($pattern, $body, $mm, PREG_OFFSET_CAPTURE)) {
                    $len   = hexdec($mm[1][0]);
                    $start = $mm[0][1] + strlen($mm[0][0]);
                    $html  = substr($body, $start, $len); // panjang dalam byte
                }
            }
            // Kasus 2: isi artikel langsung di dalam JSON (artikel pendek)
            elseif (preg_match('/"html":"((?:[^"\\\\]|\\\\.)*)"/s', $body, $m)) {
                $html = json_decode('"' . $m[1] . '"');
            }

            return $html ? $this->cleanArticleHtml($html) : null;
        } catch (\Throwable $e) {
            Log::warning('Gagal ambil isi berita: ' . $e->getMessage());
            return null;
        }
    }

    private function cleanArticleHtml(string $html): ?string
    {
        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = str_replace("\t", ' ', $html);

        // Hanya tag yang aman; buang semua atribut (style, onclick, dll.)
        $html = strip_tags($html, '<p><br><b><strong><i><em><ul><ol><li><h2><h3><h4><blockquote>');
        $html = preg_replace('/<(p|br|b|strong|i|em|ul|ol|li|h2|h3|h4|blockquote)\b[^>]*>/i', '<$1>', $html);
        $html = preg_replace('/<p>\s*(<br>)?\s*<\/p>/i', '', $html);

        return trim($html) !== '' ? trim($html) : null;
    }
}
