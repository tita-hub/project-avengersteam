@extends('layouts.app')

@section('content')

<div class="news-page">

    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Analisis', 'children' => [
            ['label' => 'Berita',            'url' => route('news.index')],
            ['label' => 'Kalender Ekonomi',  'url' => route('analisis.kalender-ekonomi')],
            ['label' => 'Data Historis',     'url' => route('analisis.data-historis')],
            ['label' => 'Pivot & Fibonacci', 'url' => route('analisis.pivot-fibonacci')],
        ]],
        ['label' => 'Berita', 'url' => route('news.index')],
        ['label' => 'Isi Berita'],
    ]" />

    <article class="article-card">

        {{-- TOMBOL DI DALAM KOTAK, PALING ATAS --}}
        <div class="article-actions article-actions-top">
            <a href="{{ route('news.index') }}" class="blue-btn">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Halaman Berita
            </a>

            @if($news->external_url)
                <a href="{{ $news->external_url }}" target="_blank" rel="noopener noreferrer" class="source-btn">
                    Buka Newsmaker.id
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
            @endif
        </div>

        <header class="article-header">
            @if($news->category)
                <div class="article-category">{{ $news->category }}</div>
            @endif

            <h1>{{ $news->title }}</h1>

            <div class="article-date">
                {{ optional($news->published_at)->translatedFormat('d F Y • H:i') ?? '-' }}
                <span>·</span>
                Sumber: {{ $news->source }}
            </div>
        </header>

        @if($news->image_url)
            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="article-image">
        @endif

        <div class="article-content">
            @if($news->content)
                {!! strip_tags($news->content, '<p><br><strong><b><em><i><ul><ol><li><a><h2><h3><h4><blockquote>') !!}
            @elseif($news->excerpt)
                <p>{{ $news->excerpt }}</p>
            @else
                <p>Isi berita belum tersedia.</p>
            @endif
        </div>

    </article>

</div>

@endsection
