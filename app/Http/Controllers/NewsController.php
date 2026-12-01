<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Support\NewsAutoSync;
use Illuminate\Http\Request;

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
        return view('news.show', [
            'news' => $news,
        ]);
    }
}
