@extends('layouts.app')

@section('content')

<div class="news-page">

    {{-- BREADCRUMB: Analisis / Berita --}}
    <nav class="news-breadcrumb" aria-label="Breadcrumb">
        <span>Analisis</span>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('news.index') }}" style="color:inherit;text-decoration:none">Berita</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span class="current" aria-current="page">Isi Berita</span>
    </nav>


    <section class="news-list-card">

        <div class="news-list-title">

            <h2>
                Berita
            </h2>

            {{-- PENCARIAN BERITA --}}
            <form
                method="GET"
                action="{{ route('news.index') }}"
                class="news-search"
                role="search"
            >
                <i class="bi bi-search news-search-icon" aria-hidden="true"></i>

                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari berita..."
                    aria-label="Cari berita"
                    autocomplete="off"
                >

                @if(request('q'))
                    <a
                        href="{{ route('news.index') }}"
                        class="news-search-clear"
                        aria-label="Hapus pencarian"
                    >
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif

                <button type="submit">
                    Cari
                </button>
            </form>

        </div>

        @if(request('q'))
            <p class="news-search-info">
                Hasil pencarian untuk
                <strong>"{{ request('q') }}"</strong>
                : {{ $news->total() }} berita ditemukan
            </p>
        @endif


        <div class="news-grid all-news-grid">

            @forelse($news as $item)

                <article class="news-card">

                    @if($item->image_url)

                        <img
                            src="{{ $item->image_url }}"
                            alt="{{ $item->title }}"
                            class="news-card-image"
                        >

                    @else

                        <div class="news-card-placeholder">
                            <i class="bi bi-newspaper"></i>
                        </div>

                    @endif


                    <div class="news-card-body">

                        <div class="news-meta">
                            {{ optional($item->published_at)->translatedFormat('d F Y • H:i') ?? '-' }}
                        </div>


                        <h3>
                            {{ $item->title }}
                        </h3>


                        <p>
                            {{ \Illuminate\Support\Str::limit($item->excerpt, 120) }}
                        </p>


                        <a
                            href="{{ route('news.show', $item) }}"
                            class="read-btn"
                        >
                            <i class="bi bi-search"></i>
                            Baca Selengkapnya
                        </a>

                    </div>

                </article>

            @empty

                <div class="empty-state">

                    <i class="bi bi-newspaper"></i>

                    <p>
                        @if(request('q'))
                            Tidak ada berita yang cocok dengan
                            <strong>"{{ request('q') }}"</strong>.
                        @else
                            Belum ada berita.
                        @endif
                    </p>

                </div>

            @endforelse

        </div>


        @if($news->hasPages())

            @php
                /*
                 * Paging ringkas: hanya tampilkan halaman di sekitar halaman aktif.
                 * Contoh: ‹ 1 … 4 5 [6] 7 8 … 31 ›
                 */
                $current = $news->currentPage();
                $last    = $news->lastPage();
                $window  = 2; // jumlah nomor di kiri & kanan halaman aktif

                $start = max(1, $current - $window);
                $end   = min($last, $current + $window);

                // Jaga supaya jumlah nomor tetap 5 walau di awal / akhir
                if ($end - $start < $window * 2) {
                    if ($start === 1) {
                        $end = min($last, 1 + $window * 2);
                    } else {
                        $start = max(1, $last - $window * 2);
                    }
                }
            @endphp

            <nav class="news-pagination" aria-label="Navigasi berita">

                {{-- PREVIOUS --}}
                @if($news->onFirstPage())
                    <span class="news-page-btn disabled" aria-disabled="true">
                        <i class="bi bi-chevron-left"></i>
                        <span class="news-page-btn-label">Previous</span>
                    </span>
                @else
                    <a href="{{ $news->previousPageUrl() }}" class="news-page-btn" rel="prev" aria-label="Halaman sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                        <span class="news-page-btn-label">Previous</span>
                    </a>
                @endif


                {{-- NOMOR HALAMAN --}}
                <div class="news-page-numbers">

                    {{-- Halaman pertama + titik-titik --}}
                    @if($start > 1)
                        <a href="{{ $news->url(1) }}" class="news-page-number">1</a>

                        @if($start > 2)
                            <span class="news-page-ellipsis" aria-hidden="true">…</span>
                        @endif
                    @endif

                    {{-- Halaman di sekitar halaman aktif --}}
                    @for($page = $start; $page <= $end; $page++)
                        @php $isFar = abs($page - $current) >= 2; @endphp

                        @if($page == $current)
                            <span class="news-page-number active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $news->url($page) }}" class="news-page-number {{ $isFar ? 'is-far' : '' }}">{{ $page }}</a>
                        @endif
                    @endfor

                    {{-- Titik-titik + halaman terakhir --}}
                    @if($end < $last)
                        @if($end < $last - 1)
                            <span class="news-page-ellipsis" aria-hidden="true">…</span>
                        @endif

                        <a href="{{ $news->url($last) }}" class="news-page-number">{{ $last }}</a>
                    @endif

                </div>


                {{-- NEXT --}}
                @if($news->hasMorePages())
                    <a href="{{ $news->nextPageUrl() }}" class="news-page-btn" rel="next" aria-label="Halaman berikutnya">
                        <span class="news-page-btn-label">Next</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span class="news-page-btn disabled" aria-disabled="true">
                        <span class="news-page-btn-label">Next</span>
                        <i class="bi bi-chevron-right"></i>
                    </span>
                @endif

            </nav>


            {{-- JUMLAH BERITA --}}
            <div class="pagination-summary">
                Menampilkan
                <strong>{{ $news->firstItem() }}</strong>
                –
                <strong>{{ $news->lastItem() }}</strong>
                dari
                <strong>{{ $news->total() }}</strong>
                berita
            </div>

        @endif


        <div class="bottom-actions">

            <a
                href="{{ route('dashboard') }}"
                class="blue-btn"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </section>

</div>

@endsection
