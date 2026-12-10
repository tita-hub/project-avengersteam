@extends('layouts.app')

@section('content')



<div class="edu-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
         <div class="edu-container" id="eduBreadcrumb">
            <x-breadcrumb :items="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Edukasi', 'children' => [
                    ['label' => 'Edukasi Nasabah', 'url' => route('edukasi.nasabah')],
                    ['label' => 'Edukasi Konsultan', 'url' => route('edukasi.konsultan')],
                    ['label' => 'Edukasi Umum',    'url' => route('edukasi.umum')],
                ]],
                ['label' => 'Edukasi Nasabah'],
            ]" />
        </div>

    <section class="edu-hero"
     id="eduHero"
    >

        <div class="edu-container">

            <div class="edu-hero-content">

                <span class="edu-eyebrow">
                    Avengers Team
                </span>

                <h1>
                    Edukasi Umum
                </h1>

                <p>
                    Ruang pembelajaran untuk mengenal dunia kerja,
                    kegiatan profesional, serta pengetahuan umum
                    yang berkaitan dengan dunia perdagangan berjangka.
                </p>

            </div>

        </div>

    </section>



    {{-- =====================================================
        3 MATERI UTAMA
    ====================================================== --}}
    <section
        class="materi-section"
        id="materiUtama"
    >
        <div class="edu-container">

            <div class="materi-grid">

                {{-- INFO LOWONGAN PEKERJAAN --}}
                <div
                    class="materi-card"
                    role="button"
                    tabindex="0"
                    onclick="bukaMateri('lowongan')"
                    onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaMateri('lowongan'); }"
                >
                    <div class="edukasi-card-image">
                        <img
                            src="{{ asset('images/cover-lowongan-pekerjaan.jpg') }}"
                            alt="Info Lowongan Pekerjaan"
                            loading="lazy"
                        >
                    </div>
                    <div class="materi-content">
                        <h2>Info Lowongan Pekerjaan</h2>
                        <p>
                            Temukan informasi kesempatan kerja dan detail
                            posisi yang tersedia di Avengers Team.
                        </p>
                    </div>
                    <span class="materi-arrow"><i class="bi bi-arrow-right"></i></span>
                </div>

                {{-- PROGRAM MAGANG --}}
                <div
                    class="materi-card"
                    onclick="bukaMateri('magang')"
                >
                    <div class="edukasi-card-image">
                        <img
                            src="{{ asset('images/cover-program-magang.jpg') }}"
                            alt="Program Magang"
                            loading="lazy"
                        >
                    </div>

                    <div class="materi-content">
                        <h2>Program Magang</h2>

                        <p>
                            Mengenal pengalaman magang, jurusan yang relevan,
                            serta gambaran kegiatan pembelajaran di lingkungan
                            profesional.
                        </p>
                    </div>

                </div>


                {{-- KEGIATAN SOSIAL --}}
                <div
                    class="materi-card"
                    onclick="bukaMateri('kegiatan')"
                >
                    <div class="edukasi-card-image">
                        <img
                            src="{{ asset('images/cover-kegiatan-sosial.jpg') }}"
                            alt="Kegiatan Sosial"
                            loading="lazy"
                        >
                    </div>

                    <div class="materi-content">
                        <h2>Kegiatan Sosial</h2>

                        <p>
                            Berkontribusi kepada masyarakat melalui kegiatan
                            sosial, kepedulian lingkungan, dan aksi berbagi.
                        </p>
                    </div>

                    <span class="materi-arrow">
                        <i class="bi bi-arrow-right"></i>
                    </span>
                </div>


                {{-- KEGIATAN LITERASI --}}
                <div
                    class="materi-card"
                    onclick="bukaMateri('literasi')"
                >
                    <div class="edukasi-card-image">
                        <img
                            src="{{ asset('images/cover-kegiatan-literasi.jpg') }}"
                            alt="Kegiatan Literasi"
                            loading="lazy"
                        >
                    </div>

                    <div class="materi-content">
                        <h2>Kegiatan Literasi</h2>

                        <p>
                            Menambah wawasan melalui edukasi keuangan,
                            sosialisasi ke sekolah dan kampus, serta
                            kunjungan industri.
                        </p>
                    </div>

                    <span class="materi-arrow">
                        <i class="bi bi-arrow-right"></i>
                    </span>
                </div>

                {{-- KINDSHIP TEAM --}}
                <div
                    class="materi-card"
                    role="button"
                    tabindex="0"
                    onclick="bukaMateri('kindship')"
                    onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaMateri('kindship'); }"
                >
                    <div class="edukasi-card-image">
                        <img
                            src="{{ asset('images/cover-kindship-team.jpg') }}"
                            alt="Kindship Team"
                            loading="lazy"
                        >
                    </div>
                    <div class="materi-content">
                        <h2>Kindship Team</h2>
                        <p>
                            Melihat momen kebersamaan, kekompakan, dan
                            aktivitas Team.
                        </p>
                    </div>
                    <span class="materi-arrow"><i class="bi bi-arrow-right"></i></span>
                </div>

            </div>

        </div>
    </section>



    {{-- =====================================================
        DETAIL LOWONGAN PEKERJAAN
    ====================================================== --}}
    <section class="materi-detail" id="detail-lowongan">
        <div class="edu-container">

            <div class="lowongan-page">

                {{-- BAGIAN DEPAN --}}
                <div id="lowonganHeader">

                    <div class="lowongan-heading">
                        <span class="lowongan-eyebrow">INFORMASI KARIER</span>
                        <h2>Lowongan Pekerjaan</h2>
                        <p>
                            Informasi posisi dan kesempatan bergabung
                            bersama Avengers Team.
                        </p>
                    </div>


                    <div class="lowongan-list"
                        id="lowonganList"
                        aria-live="polite"></div>

                </div>

                <article class="lowongan-detail" id="lowonganDetail" hidden>

                    <div class="lowongan-detail-heading">
                        <span class="lowongan-eyebrow" id="lowonganDetailLabel">LOWONGAN PEKERJAAN</span>
                        <h2 id="lowonganDetailTitle"></h2>
                        <p id="lowonganDetailMeta"></p>
                    </div>
                    <div class="lowongan-detail-actions">
                        <button type="button" onclick="bagikanLowongan()"><i class="bi bi-share"></i> Bagikan</button>
                        <button type="button" id="lowonganSaveButton" onclick="simpanLowonganAktif()"><i class="bi bi-bookmark"></i> Simpan</button>
                    </div>
                    <div class="lowongan-detail-body" id="lowonganDetailBody"></div>
                    <div class="lowongan-apply-panel">
                        <div>
                            <h3>Tertarik dengan posisi ini?</h3>
                            <p>
                                Isi data diri untuk melanjutkan proses lamaran
                                melalui WhatsApp recruitment.
                            </p>
                        </div>

                        <button type="button" class="lowongan-apply-button" onclick="bukaFormLamaran()">
                            <i class="bi bi-send"></i> Lamar Sekarang
                        </button>
                    </div>

                    </article>

                    <div class="lowongan-apply-modal" id="lowonganApplyModal" aria-hidden="true">
                        <div class="lowongan-modal-overlay" onclick="tutupFormLamaran()"></div>

                        <div class="lowongan-modal-box" role="dialog" aria-modal="true" aria-labelledby="lowonganFormTitle">

                            <button type="button" class="lowongan-modal-close"
                                onclick="tutupFormLamaran()" aria-label="Tutup">&times;</button>

                            <span class="lowongan-eyebrow">FORMULIR LAMARAN</span>

                            <h3 id="lowonganFormTitle">Kirim Lamaran</h3>

                            <p>Silakan lengkapi data diri berikut.</p>

                            <form id="lowonganApplyForm" onsubmit="kirimLamaranWhatsApp(event)">

                                <label for="pelamarNama">Nama Lengkap</label>
                                <input
                                    type="text"
                                    id="pelamarNama"
                                    name="nama"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                    maxlength="100"
                                >

                                <label for="pelamarPendidikan">Pendidikan Terakhir</label>
                                <select id="pelamarPendidikan" name="pendidikan" required>
                                    <option value="">Pilih pendidikan terakhir</option>
                                    <option value="SMA/SMK">SMA/SMK</option>
                                    <option value="D1">D1</option>
                                    <option value="D2">D2</option>
                                    <option value="D3">D3</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>

                                <label for="pelamarDomisili">Domisili</label>
                                <input
                                    type="text"
                                    id="pelamarDomisili"
                                    name="domisili"
                                    placeholder="Contoh: Semarang"
                                    required
                                    maxlength="100"
                                >

                                <button type="submit" class="lowongan-apply-button">
                                    <i class="bi bi-whatsapp"></i> Kirim Lamaran via WhatsApp
                                </button>

                                <small>
                                    Setelah WhatsApp terbuka, lampirkan CV PDF secara manual.
                                </small>

                            </form>
                        </div>
                    </div>
            </div>
        </div>
    </section>

    {{-- =====================================================
    DETAIL KINDSHIP TEAM
    ====================================================== --}}
    <section class="materi-detail" id="detail-kindship">
        <div class="edu-container">
            <div class="kindship-page">

                {{-- BANNER KINDSHIP TEAM --}}
                <div class="kindship-banner">

                    <div class="kindship-banner-image">
                        <img
                            src="{{ asset('images/kindship/kindship-banner.jpg') }}"
                            alt="Kebersamaan Avengers Team"
                        >
                    </div>

                    <div class="kindship-banner-content">
                        <span>AVENGERS TEAM</span>

                        <h2>Kindship Team</h2>

                        <p>
                            Galeri momen kebersamaan dan aktivitas internal Avengers Team.
                        </p>
                    </div>

                </div>

                {{-- DAFTAR KEGIATAN KINDSHIP TEAM --}}
                <div id="kindshipOverview">
                    <div class="kindship-zigzag" id="kindshipGallery"></div>
                    <p class="kindship-empty" id="kindshipEmpty">
                        Dokumentasi kegiatan Kindship Team akan ditampilkan di sini.
                    </p>
                </div>

                {{-- DETAIL KEGIATAN DAN GALERI FOTO --}}
                <div class="kindship-event-detail" id="kindshipEventDetail" hidden>
                    <div class="kindship-event-heading">
                        <h3 id="kindshipDetailTitle"></h3>
                        <p id="kindshipDetailDescription"></p>
                        <div class="kindship-detail-location" id="kindshipDetailLocation" hidden></div>
                    </div>
                    <div class="kindship-photo-grid" id="kindshipPhotoGrid"></div>
                </div>


            </div>
        </div>
    </section>



    {{-- =====================================================
        DETAIL KEGIATAN LITERASI
    ====================================================== --}}

    <section
        class="materi-detail"
        id="detail-literasi"
    >

        <div class="edu-container">



            {{-- BANNER KEGIATAN LITERASI DIPERTAHANKAN --}}
            <div class="literasi-section">

                {{-- BANNER HANYA TAMPIL PADA HALAMAN DAFTAR ARTIKEL --}}
                <div class="literasi-list-page" id="literasiListPage">
                    <div class="literasi-header">
                        <span class="literasi-label">KEGIATAN LITERASI</span>
                        <h2>Belajar dari Dunia Nyata</h2>
                        <p>
                            Kegiatan edukasi yang dilakukan Avengers Team melalui
                            interaksi langsung dengan sekolah, kampus, dan lingkungan industri.
                        </p>
                    </div>


                    <div class="literasi-list-heading">
                        <h3>Semua Kegiatan</h3>
                        <p>Berita, cerita, dan dokumentasi kegiatan literasi.</p>
                    </div>

                    <div class="literasi-activity-grid" id="literasiActivityGrid"></div>

                    <nav class="literasi-pagination" aria-label="Navigasi halaman artikel">
                        <button type="button" id="literasiPrevPage" onclick="ubahHalamanLiterasi(-1)" disabled>
                            <i class="bi bi-chevron-left"></i> Sebelumnya
                        </button>
                        <span id="literasiPageInfo" aria-live="polite">Halaman 1</span>
                        <button type="button" id="literasiNextPage" onclick="ubahHalamanLiterasi(1)" disabled>
                            Selanjutnya <i class="bi bi-chevron-right"></i>
                        </button>
                    </nav>
                </div>

                {{-- HALAMAN DETAIL KEGIATAN --}}
                <div class="literasi-detail-page" id="literasiDetailPage" aria-hidden="true">
                    {{-- Banner detail memiliki slot foto sendiri, terpisah dari banner halaman daftar. --}}
                    <div class="literasi-detail-banner">
                        <img id="literasiDetailBannerImage" alt="Banner kegiatan literasi">
                    </div>


                    <article class="literasi-detail-page-content">
                        <span class="literasi-detail-page-label" id="literasiDetailLabel">KEGIATAN LITERASI</span>
                        <h2 id="literasiDetailTitle">Judul Artikel</h2>
                        <div class="literasi-detail-meta" id="literasiDetailMeta"></div>
                        <div class="literasi-article-body" id="literasiArticleBody"></div>
                        <section class="literasi-documentation" id="literasiDocumentation">

                            <div class="literasi-detail-gallery" id="literasiDetailGallery"></div>
                        </section>
                    </article>
                </div>

            </div>

    </section>


    {{-- =====================================================
         DETAIL PROGRAM MAGANG
    ====================================================== --}}
    <section
        class="materi-detail"
        id="detail-magang"
    >

        <div class="edu-container">



            <div class="magang-hero">

                <div class="magang-hero-content">

                    <small>
                        Program Magang
                    </small>

                    <h2>
                        Kenali Dunia Kerja
                        Lewat Pengalaman Magang
                    </h2>

                    <p>
                        Program magang menjadi kesempatan bagi mahasiswa
                        untuk mengenal lingkungan kerja secara langsung,
                        menerapkan pengetahuan yang telah dipelajari,
                        serta mengembangkan pengalaman profesional.
                    </p>

                    <button
                        type="button"
                        class="magang-explore"
                        onclick="scrollKeJurusan()"
                    >
                        Lihat Jurusan yang Relevan
                        <i class="bi bi-arrow-down"></i>
                    </button>

                </div>

            </div>


            {{-- =================================================
                 MANFAAT
            ================================================== --}}
            <div class="magang-section">

                <div class="magang-section-title magang-center-title">


                    <h3>
                        Belajar Tidak Hanya dari Ruang Kelas
                    </h3>

                    <p>
                        Pengalaman magang dapat menjadi kesempatan
                        untuk mengenal budaya kerja, membangun
                        keterampilan, dan memahami penerapan ilmu
                        dalam lingkungan profesional.
                    </p>

                </div>


                <div class="benefit-grid">

                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-lightbulb"></i>
                        </div>

                        <h4>
                            Menambah Wawasan
                        </h4>

                        <p>
                            Mengenal bagaimana ilmu yang dipelajari
                            dapat diterapkan dalam lingkungan kerja.
                        </p>
                    </div>


                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-person-workspace"></i>
                        </div>

                        <h4>
                            Mengenal Dunia Kerja
                        </h4>

                        <p>
                            Memahami suasana kerja dan cara berinteraksi
                            secara profesional.
                        </p>
                    </div>


                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h4>
                            Mengembangkan Komunikasi
                        </h4>

                        <p>
                            Melatih kemampuan berkomunikasi dan
                            bekerja bersama orang lain.
                        </p>
                    </div>


                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-journal-check"></i>
                        </div>

                        <h4>
                            Menerapkan Pengetahuan
                        </h4>

                        <p>
                            Menghubungkan materi perkuliahan dengan
                            pengalaman yang diperoleh selama kegiatan.
                        </p>
                    </div>


                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>

                        <h4>
                            Mengembangkan Diri
                        </h4>

                        <p>
                            Membangun kebiasaan kerja dan tanggung jawab
                            dalam lingkungan profesional.
                        </p>
                    </div>


                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-folder2-open"></i>
                        </div>

                        <h4>
                            Menambah Pengalaman
                        </h4>

                        <p>
                            Memiliki pengalaman yang dapat menjadi bagian
                            dari perjalanan akademik dan profesional.
                        </p>
                    </div>

                </div>

            </div>


            {{-- =================================================
                 JURUSAN / BIDANG MAGANG
            ================================================== --}}
            <div
                class="magang-section"
                id="jurusanMagang"
            >

                <div class="magang-section-title magang-center-title">

                    <h3>
                        Bidang / Jurusan
                    </h3>

                    <p>
                        Program magang terbuka untuk siswa SMK dan mahasiswa
                        dari berbagai latar belakang pendidikan yang sesuai
                        dengan bidang berikut.
                    </p>

                </div>


                <div class="jurusan-grid">

                    <div
                        class="jurusan-card"
                        role="button"
                        tabindex="0"
                        onclick="bukaJurusan('business')"
                        onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaJurusan('business'); }"
                    >
                        <div class="jurusan-image">
                            <img src="{{ asset('images/business-marketing.jpeg') }}" alt="Business dan Marketing">
                        </div>
                        <div class="jurusan-content">
                            <span class="jurusan-number">01</span>
                            <h4>Business &amp; Marketing</h4>
                            <ul class="jurusan-list">
                                <li>Manajemen</li>
                                <li>Administrasi Bisnis</li>
                                <li>Marketing</li>
                                <li>Bisnis Digital</li>
                            </ul>
                        </div>
                        <span class="jurusan-arrow" aria-hidden="true">
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>

                    <div
                        class="jurusan-card"
                        role="button"
                        tabindex="0"
                        onclick="bukaJurusan('finance')"
                        onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaJurusan('finance'); }"
                    >
                        <div class="jurusan-image">
                            <img src="{{ asset('images/finance-market-research.jpeg') }}" alt="Finance dan Market Research">
                        </div>
                        <div class="jurusan-content">
                            <span class="jurusan-number">02</span>
                            <h4>Finance &amp; Market Research</h4>
                            <ul class="jurusan-list">
                                <li>Ekonomi</li>
                                <li>Keuangan</li>
                                <li>Perbankan</li>
                                <li>Akuntansi</li>
                            </ul>
                        </div>
                        <span class="jurusan-arrow" aria-hidden="true">
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>

                    <div
                        class="jurusan-card"
                        role="button"
                        tabindex="0"
                        onclick="bukaJurusan('digital')"
                        onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaJurusan('digital'); }"
                    >
                        <div class="jurusan-image">
                            <img src="{{ asset('images/digital-technology.jpeg') }}" alt="Digital dan Technology">
                        </div>
                        <div class="jurusan-content">
                            <span class="jurusan-number">03</span>
                            <h4>Digital &amp; Technology</h4>
                            <ul class="jurusan-list">
                                <li>Teknik Informatika</li>
                                <li>Sistem Informasi</li>
                                <li>Manajemen Informatika</li>
                                <li>Data Science</li>
                            </ul>
                        </div>
                        <span class="jurusan-arrow" aria-hidden="true">
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>

                    <div
                        class="jurusan-card"
                        role="button"
                        tabindex="0"
                        onclick="bukaJurusan('creative')"
                        onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaJurusan('creative'); }"
                    >
                        <div class="jurusan-image">
                            <img src="{{ asset('images/creative-communication.jpeg') }}" alt="Creative dan Communication">
                        </div>
                        <div class="jurusan-content">
                            <span class="jurusan-number">04</span>
                            <h4>Creative &amp; Communication</h4>
                            <ul class="jurusan-list">
                                <li>Ilmu Komunikasi</li>
                                <li>DKV</li>
                                <li>Broadcasting</li>
                                <li>Multimedia</li>
                            </ul>
                        </div>
                        <span class="jurusan-arrow" aria-hidden="true">
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>

                </div>

                {{-- DETAIL PROGRAM PER BIDANG --}}
                <div class="jurusan-detail" id="detail-business">
                    <div class="jurusan-detail-head">
                        <div>
                            <small>Program Magang</small>
                            <h4>Business &amp; Marketing</h4>
                        </div>
                        <button type="button" class="jurusan-close" onclick="tutupJurusan('business')">Tutup</button>
                    </div>
                    <div class="jurusan-program-grid">
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Manajemen</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Administrasi Bisnis</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Marketing</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Bisnis Digital</div>
                    </div>
                </div>

                <div class="jurusan-detail" id="detail-finance">
                    <div class="jurusan-detail-head">
                        <div>
                            <small>Program Magang</small>
                            <h4>Finance &amp; Market Research</h4>
                        </div>
                        <button type="button" class="jurusan-close" onclick="tutupJurusan('finance')">Tutup</button>
                    </div>
                    <div class="jurusan-program-grid">
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Ekonomi</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Keuangan</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Perbankan</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Akuntansi</div>
                    </div>
                </div>

                <div class="jurusan-detail" id="detail-digital">
                    <div class="jurusan-detail-head">
                        <div>
                            <small>Program Magang</small>
                            <h4>Digital &amp; Technology</h4>
                        </div>
                        <button type="button" class="jurusan-close" onclick="tutupJurusan('digital')">Tutup</button>
                    </div>
                    <div class="jurusan-program-grid">
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Teknik Informatika</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Sistem Informasi</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Manajemen Informatika</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Data Science</div>
                    </div>
                </div>

                <div class="jurusan-detail" id="detail-creative">
                    <div class="jurusan-detail-head">
                        <div>
                            <small>Program Magang</small>
                            <h4>Creative &amp; Communication</h4>
                        </div>
                        <button type="button" class="jurusan-close" onclick="tutupJurusan('creative')">Tutup</button>
                    </div>
                    <div class="jurusan-program-grid">
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Ilmu Komunikasi</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>DKV</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Broadcasting</div>
                        <div class="jurusan-program-item"><i class="bi bi-check-circle-fill"></i>Multimedia</div>
                    </div>
                </div>

            </div>


            {{-- =================================================
                PENGALAMAN MAGANG PESERTA
            ================================================== --}}

            <div class="magang-section">

                <div class="magang-section-title magang-center-title">

                    <h3>
                        Bagaimana Pengalaman Magang di PT Rifan Financindo Berjangka Semarang?
                    </h3>

                    <p>
                        Cerita pengalaman mahasiswa selama mengenal
                        lingkungan kerja dan mengikuti kegiatan magang.
                    </p>

                </div>


                {{-- SUCCESS MESSAGE --}}
                @if(session('review_success'))

                    <div class="review-alert review-alert-success">
                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            {{ session('review_success') }}
                        </span>
                    </div>

                @endif


                {{-- ERROR MESSAGE --}}
                @if(session('review_error'))

                    <div class="review-alert review-alert-error">
                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span>
                            {{ session('review_error') }}
                        </span>
                    </div>

                @endif


                {{-- VALIDATION ERROR --}}
                @if($errors->any())

                    <div class="review-alert review-alert-error">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <div>

                            @foreach($errors->all() as $error)

                                <div>
                                    {{ $error }}
                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif


                {{-- =================================================
                        EXPERIENCE SLIDER
                    ================================================== --}}

                    @if($pengalamanMagang->count() > 0)

                        <div class="experience-slider">

                            {{-- DAFTAR CARD PENGALAMAN --}}
                            <div
                                class="experience-track"
                                id="experienceTrack"
                            >

                                @foreach($pengalamanMagang as $pengalaman)

                                    <article class="experience-card">

                                        <div class="experience-card-profile">

                                            {{-- FOTO PESERTA --}}
                                            <div class="experience-card-image">
                                                <img
                                                    src="{{ asset('storage/' . $pengalaman->photo) }}"
                                                    alt="Foto {{ $pengalaman->name }}"
                                                >
                                            </div>

                                            {{-- IDENTITAS PESERTA --}}
                                            <div class="experience-card-identity">
                                                <small>Pengalaman Peserta Magang</small>

                                                <h3>{{ $pengalaman->name }}</h3>

                                                <p class="experience-institution">
                                                    {{ $pengalaman->institution }}
                                                </p>
                                            </div>

                                        </div>

                                        {{-- ISI ULASAN --}}
                                        <div class="experience-card-content">

                                            <p>
                                                {{ \Illuminate\Support\Str::limit($pengalaman->review, 180, '...') }}
                                            </p>

                                            <button
                                                type="button"
                                                class="experience-read-more"
                                                onclick="bukaPengalaman({{ $pengalaman->id }})"
                                            >
                                                Read More...
                                            </button>

                                        </div>

                                    </article>

                                @endforeach

                            </div>

                            {{-- TOMBOL PANAH DI KANAN BAWAH --}}
                            <div class="experience-controls">

                                <button
                                    type="button"
                                    class="experience-control"
                                    onclick="geserPengalaman(-1)"
                                    aria-label="Pengalaman sebelumnya"
                                >
                                    <i class="bi bi-arrow-left"></i>
                                </button>

                                <button
                                    type="button"
                                    class="experience-control"
                                    onclick="geserPengalaman(1)"
                                    aria-label="Pengalaman berikutnya"
                                >
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                            </div>

                        </div>

                    @else


                    {{-- =================================================
                        BELUM ADA PENGALAMAN
                    ================================================== --}}

                    <div class="experience-empty">

                        <div class="experience-empty-icon">

                            <i class="bi bi-chat-quote"></i>

                        </div>

                        <h3>
                            Belum Ada Pengalaman
                        </h3>

                        <p>
                            Belum ada peserta yang membagikan pengalaman
                            magangnya. Jadilah peserta pertama yang berbagi cerita.
                        </p>

                        <button
                            type="button"
                            class="experience-submit-button"
                            onclick="bukaFormPengalaman()"
                        >
                            <i class="bi bi-pencil-square"></i>
                            Bagikan Pengalaman
                        </button>

                    </div>

                @endif

            </div>


            {{-- =================================================
                MODAL FORM PENGALAMAN
            ================================================== --}}

            <div
                class="experience-modal"
                id="experienceFormModal"
                aria-hidden="true"
            >

                <div
                    class="experience-modal-overlay"
                    onclick="tutupFormPengalaman()"
                ></div>


                <div class="experience-modal-box">

                    <button
                        type="button"
                        class="experience-modal-close"
                        onclick="tutupFormPengalaman()"
                        aria-label="Tutup"
                    >
                        <i class="bi bi-x-lg"></i>
                    </button>


                    <div class="experience-modal-header">

                        <small>
                            PENGALAMAN PESERTA
                        </small>

                        <h3>
                            Bagikan Pengalaman Magang
                        </h3>

                        <p>
                            Ceritakan pengalamanmu selama mengikuti
                            program magang.
                        </p>

                    </div>


                    <form
                        action="{{ route('internship-reviews.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="experience-form"
                    >

                        @csrf


                        <div class="experience-form-group">

                            <label for="review_name">
                                Nama
                            </label>

                            <input
                                type="text"
                                id="review_name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama"
                                maxlength="100"
                                required
                            >

                        </div>


                        <div class="experience-form-group">

                            <label for="review_institution">
                                Asal Sekolah / Universitas
                            </label>

                            <input
                                type="text"
                                id="review_institution"
                                name="institution"
                                value="{{ old('institution') }}"
                                placeholder="Contoh: Politeknik Negeri Indramayu"
                                maxlength="150"
                                required
                            >

                        </div>


                        <div class="experience-form-group">

                            <label for="review_photo">
                                Foto Profil
                            </label>

                            <input
                                type="file"
                                id="review_photo"
                                name="photo"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                required
                            >

                            <small>
                                JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>

                        </div>


                        <div class="experience-form-group">

                            <label for="review_text">
                                Ulasan
                            </label>

                            <textarea
                                id="review_text"
                                name="review"
                                rows="6"
                                maxlength="3000"
                                placeholder="Ceritakan pengalaman kamu selama mengikuti magang..."
                                required
                            >{{ old('review') }}</textarea>

                        </div>


                        <button
                            type="submit"
                            class="experience-form-submit"
                        >
                            <i class="bi bi-send"></i>
                            Kirim Pengalaman
                        </button>

                    </form>

                </div>

            </div>

            {{-- =================================================
                MODAL DETAIL PENGALAMAN
================================================== --}}

<div
    class="experience-modal"
    id="experienceDetailModal"
    aria-hidden="true"
>

    <div
        class="experience-modal-overlay"
        onclick="tutupPengalaman()"
    ></div>


    <div class="experience-modal-box experience-detail-box">

        <button
            type="button"
            class="experience-modal-close"
            onclick="tutupPengalaman()"
            aria-label="Tutup"
        >
            <i class="bi bi-x-lg"></i>
        </button>


        <div class="experience-detail">

            <img
                id="experienceDetailPhoto"
                src=""
                alt=""
            >


            <div class="experience-detail-content">

                <small>
                    PENGALAMAN PESERTA MAGANG
                </small>

                <h3 id="experienceDetailName"></h3>

                <div
                    class="experience-detail-institution"
                    id="experienceDetailInstitution"
                ></div>

                <div
                    class="experience-detail-review"
                    id="experienceDetailReview"
                ></div>

            </div>

        </div>

    </div>

</div>
            {{-- =================================================
                 FAQ
            ================================================== --}}
            <div class="magang-section">

                <div class="magang-section-title">

                    <h3>
                        FAQ Program Magang
                    </h3>

                </div>


                <div class="faq-list">

                    <div class="faq-item">

                        <button
                            type="button"
                            class="faq-question"
                            onclick="toggleFaq(this)"
                        >
                            <span>
                                Apa tujuan dari kegiatan magang?
                            </span>

                            <i class="bi bi-chevron-down"></i>
                        </button>

                        <div class="faq-answer">
                            Kegiatan magang memberikan kesempatan
                            kepada mahasiswa untuk mengenal lingkungan
                            kerja dan mendapatkan pengalaman yang
                            relevan dengan proses pembelajaran.
                        </div>

                    </div>


                    <div class="faq-item">

                        <button
                            type="button"
                            class="faq-question"
                            onclick="toggleFaq(this)"
                        >
                            <span>
                                Apakah semua jurusan dapat mengikuti?
                            </span>

                            <i class="bi bi-chevron-down"></i>
                        </button>

                        <div class="faq-answer">
                            Kesesuaian jurusan dapat disesuaikan dengan
                            kebutuhan kegiatan dan program yang tersedia.
                            Daftar di atas merupakan gambaran jurusan
                            yang relevan untuk konteks edukasi magang.
                        </div>

                    </div>


                    <div class="faq-item">

                        <button
                            type="button"
                            class="faq-question"
                            onclick="toggleFaq(this)"
                        >
                            <span>
                                Apa yang dapat dipelajari mahasiswa?
                            </span>

                            <i class="bi bi-chevron-down"></i>
                        </button>

                        <div class="faq-answer">
                            Mahasiswa dapat mengenal lingkungan
                            profesional, komunikasi kerja, kegiatan
                            administrasi, proses bisnis, serta berbagai
                            pengalaman yang sesuai dengan kegiatan magang.
                        </div>

                    </div>


                    <div class="faq-item">

                        <button
                            type="button"
                            class="faq-question"
                            onclick="toggleFaq(this)"
                        >
                            <span>
                                Apakah pengalaman setiap mahasiswa sama?
                            </span>

                            <i class="bi bi-chevron-down"></i>
                        </button>

                        <div class="faq-answer">
                            Pengalaman setiap mahasiswa dapat berbeda
                            tergantung jurusan, kegiatan, pendampingan,
                            dan aktivitas yang diikuti selama program.
                        </div>

                    </div>

                </div>

            </div>


            {{-- CTA --}}
            <div class="magang-cta-content">

            <span class="magang-cta-label">
                PENDAFTARAN MAGANG
            </span>

            <h2>
                Tertarik Mengikuti Program Magang?
            </h2>

            <p>
                Hubungi kami untuk mendapatkan informasi mengenai
                pendaftaran dan pelaksanaan program magang.
            </p>

            <div class="magang-cta-buttons">

                <a
                    href="https://wa.me/6285128040216"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="magang-cta-btn whatsapp"
                >
                    <i class="bi bi-whatsapp"></i>
                    WhatsApp
                </a>

                <a
                    href="https://mail.google.com/mail/?view=cm&fs=1&to=avengersteam.rfbsmg@gmail.com"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="magang-cta-btn email"
                >
                    <i class="bi bi-envelope"></i>
                    Email
                </a>

            </div>

        </div>

    </section>


   {{-- ============================================================
     DETAIL KEGIATAN
     VIDEO & FOTO
============================================================ --}}





{{-- ============================================================
     SECTION DETAIL KEGIATAN
============================================================ --}}

<section
    class="materi-detail"
    id="detail-kegiatan"
>

    <div class="edu-container">


        {{-- ====================================================
             TOMBOL KEMBALI KE MATERI
        ===================================================== --}}


        <div class="kegiatan-wrapper">

            {{-- ==================================================
                 TAMPILAN AWAL
            =================================================== --}}

            <div
                id="kegiatanListPage"
                class="kegiatan-list-page"
            >

                {{-- ============================================================
                    INTRO KEGIATAN SOSIAL
                ============================================================ --}}

                <div
                    class="kegiatan-intro"
                    id="kegiatanIntro"
                >

                    <div class="kegiatan-intro-label">
                        KEGIATAN SOSIAL
                    </div>

                    <h2 class="kegiatan-intro-title">
                        Momen, Kebersamaan, dan Kepedulian
                    </h2>

                    <p class="kegiatan-intro-description">
                        Setiap kegiatan menjadi bagian dari perjalanan
                        Avengers Team dalam membangun kebersamaan,
                        kepedulian, dan kontribusi bersama.
                    </p>

                </div>


                {{-- =================================================
                    CARD VIDEO
                ================================================== --}}

                <div class="kegiatan-list">

                    <div class="kegiatan-card">

                        {{-- SEMUA ISI CARD KAMU TETAP DI SINI --}}

                        <div class="kegiatan-image">

                            <img
                                src="{{ asset('images/kegiatan-video.jpg') }}"
                                alt="Video kegiatan Baby Home Semarang"
                            >

                        </div>

                        <div class="kegiatan-body">

                            <h3 class="kegiatan-title">
                                Baby Home Semarang
                            </h3>

                            <p class="kegiatan-description">
                                Dokumentasi kegiatan Avengers Team
                                bersama Baby Home Semarang di Gayamsari.
                            </p>

                            <button
                                type="button"
                                class="kegiatan-detail"
                                onclick="bukaDetailKegiatan('video')"
                            >
                                <span>
                                    Lihat Detail
                                </span>

                                <i class="bi bi-arrow-right"></i>
                            </button>

                        </div>

                    </div>

                    {{-- CARD KEGIATAN BERBAGI TAKJIL RAMADHAN --}}
                    <div class="kegiatan-card">

                        <div class="kegiatan-image">
                            <img
                                src="{{ asset('images/berbagi-takjil-utama.jpg') }}"
                                alt="Kegiatan Berbagi Takjil Ramadhan"
                                loading="lazy"
                            >
                        </div>

                        <div class="kegiatan-body">
                            <h3 class="kegiatan-title">Berbagi Takjil Ramadhan</h3>

                            <p class="kegiatan-description">
                                Dokumentasi kegiatan Berbagi Takjil Ramadhan
                                di PT Rifan Financindo Berjangka Semarang.
                            </p>

                            <button
                                type="button"
                                class="kegiatan-detail kegiatan-detail-takjil"
                                onclick="bukaDetailKegiatan('takjil')"
                                aria-label="Lihat detail kegiatan Berbagi Takjil Ramadhan"
                            >
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    {{-- CARD KEGIATAN BERBAGI REZEKI --}}
                    <div class="kegiatan-card">
                        <div class="kegiatan-image">
                            <img
                                src="{{ asset('images/berbagi-rezeki-utama.jpg') }}"
                                alt="Kegiatan Berbagi Rezeki Avengers Team"
                                loading="lazy"
                            >
                        </div>

                        <div class="kegiatan-body">
                            <h3 class="kegiatan-title">Berbagi Rezeki</h3>
                            <p class="kegiatan-description">
                                Dokumentasi kegiatan sosial PT Rifan Financindo Berjangka Semarang dalam
                                menyalurkan bantuan dan berbagi kepedulian
                                kepada masyarakat.
                            </p>

                            <button
                                type="button"
                                class="kegiatan-detail kegiatan-detail-rezeki"
                                onclick="bukaDetailKegiatan('rezeki')"
                                aria-label="Lihat detail kegiatan Berbagi Rezeki"
                            >
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                </div>

            </div>


            {{-- ====================================================
                 DETAIL VIDEO
            ===================================================== --}}

            <div
                id="kegiatanVideoPage"
                class="kegiatan-detail-page"
            >

                <div class="kegiatan-detail-content">


                    {{-- VIDEO --}}

                    <div class="kegiatan-detail-video">

                        <iframe
                            src="https://www.youtube.com/embed/bGy_eT6BQYE"
                            title="Kunjungan Baby Home Semarang - Avengers Team"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                        ></iframe>

                    </div>



                    <div class="kegiatan-detail-body">


                        <div class="kegiatan-detail-type">

                            <i class="bi bi-play-circle-fill"></i>

                            <span>
                                Video
                            </span>

                        </div>


                        <h2 class="kegiatan-detail-title">

                            Baby Home Semarang

                        </h2>


                        <div class="kegiatan-detail-info">


                            <div class="kegiatan-detail-info-item">

                                <i class="bi bi-calendar-event"></i>

                                <span>
                                    Jumat, 11 September 2026
                                </span>

                            </div>


                            <div class="kegiatan-detail-info-item">

                                <i class="bi bi-clock"></i>

                                <span>
                                    Pukul 14:00 WIB
                                </span>

                            </div>


                            <div class="kegiatan-detail-info-item">

                                <i class="bi bi-geo-alt"></i>

                                <span>
                                    Baby Home Semarang di Gayamsari
                                </span>

                            </div>


                        </div>


                        <p class="kegiatan-detail-description">

                            Video ini mendokumentasikan kegiatan
                            Avengers Team bersama Baby Home Semarang.
                            Momen ini menjadi bagian dari kebersamaan
                            dan kepedulian terhadap lingkungan sekitar.

                        </p>

                        {{-- =================================================
                            DOKUMENTASI FOTO
                        ================================================== --}}

                        <h3 class="kegiatan-dokumentasi-title">
                            Galeri
                        </h3>

                        <div class="kegiatan-dokumentasi">

                            @for ($i = 1; $i <= 6; $i++)

                                <div class="kegiatan-dokumentasi-item">

                                    <img
                                        src="{{ asset('images/kegiatan' . $i . '.jpg') }}"
                                        alt="Dokumentasi kegiatan {{ $i }}"
                                    >

                                </div>

                            @endfor

                        </div>


                    </div>

                </div>

            </div>

            {{-- ====================================================
                 DETAIL FOTO BERBAGI TAKJIL RAMADHAN
            ===================================================== --}}
            <div
                id="kegiatanTakjilPage"
                class="kegiatan-detail-page kegiatan-takjil-page"
            >
                <div class="kegiatan-detail-content">

                    {{-- SATU FOTO UTAMA DI BAGIAN ATAS --}}
                    <div class="kegiatan-takjil-main-photo">
                        <img
                            src="{{ asset('images/berbagi-takjil-utama.jpg') }}"
                            alt="Dokumentasi utama kegiatan Berbagi Takjil Ramadhan"
                            loading="lazy"
                        >
                    </div>

                    <div class="kegiatan-detail-body">
                        <div class="kegiatan-detail-type">
                            <i class="bi bi-camera-fill"></i>
                            <span>Dokumentasi Kegiatan</span>
                        </div>

                        <h2 class="kegiatan-detail-title">Berbagi Takjil Ramadhan</h2>

                        <p class="kegiatan-detail-description">
                            Foto ini mendokumentasikan kegiatan dalam
                            berbagi takjil Ramadhan kepada masyarakat dan orang-orang
                            di sekitar PT Rifan Financindo Berjangka Semarang.
                            Kegiatan ini menjadi wujud kepedulian dan semangat berbagi
                            di bulan suci Ramadhan, sekaligus mempererat kebersamaan
                            antara tim dan lingkungan sekitar.
                        </p>

                        <p class="kegiatan-detail-description">
                            Melalui kegiatan sederhana ini, kami berharap
                            dapat menghadirkan manfaat bagi sesama serta menumbuhkan
                            rasa saling peduli. Momen berbagi ini menjadi pengalaman
                            yang bermakna dan bagian dari upaya membangun hubungan
                            positif dengan masyarakat sekitar.
                        </p>

                        <h3 class="kegiatan-dokumentasi-title">Galeri</h3>

                        {{-- TIGA FOTO DI BAGIAN BAWAH --}}
                        <div class="kegiatan-dokumentasi kegiatan-takjil-gallery">
                            <div class="kegiatan-dokumentasi-item">
                                <img
                                    src="{{ asset('images/berbagi-takjil-1.jpg') }}"
                                    alt="Dokumentasi pembagian takjil kepada masyarakat"
                                    loading="lazy"
                                >
                            </div>
                            <div class="kegiatan-dokumentasi-item">
                                <img
                                    src="{{ asset('images/berbagi-takjil-2.jpg') }}"
                                    alt="Dokumentasi Avengers Team membagikan takjil"
                                    loading="lazy"
                                >
                            </div>
                            <div class="kegiatan-dokumentasi-item">
                                <img
                                    src="{{ asset('images/berbagi-takjil-3.jpg') }}"
                                    alt="Dokumentasi kegiatan berbagi takjil lainnya"
                                    loading="lazy"
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ====================================================
                 DETAIL FOTO BERBAGI REZEKI
            ===================================================== --}}
            <div
                id="kegiatanRezekiPage"
                class="kegiatan-detail-page kegiatan-rezeki-page"
            >
                <div class="kegiatan-detail-content">

                    {{-- FOTO UTAMA --}}
                    <div class="kegiatan-rezeki-main-photo">
                        <img
                            src="{{ asset('images/berbagi-rezeki-utama.jpg') }}"
                            alt="Poster kegiatan Berbagi Rezeki Avengers Team"
                            loading="lazy"
                        >
                    </div>

                    <div class="kegiatan-detail-body">
                        <div class="kegiatan-detail-type">
                            <i class="bi bi-heart-fill"></i>
                            <span>Dokumentasi Kegiatan Sosial</span>
                        </div>

                        <h2 class="kegiatan-detail-title">Berbagi Rezeki</h2>

                        <p class="kegiatan-detail-description">
                            Kegiatan Berbagi Rezeki merupakan salah satu bentuk
                            kepedulian sosial yang dilaksanakan oleh PT Rifan Financindo Berjangka Semarang dengan
                            menyalurkan bantuan kepada masyarakat. Kegiatan ini
                            menjadi wujud nyata semangat berbagi dan perhatian
                            terhadap sesama, khususnya bagi masyarakat yang
                            membutuhkan dukungan dalam kehidupan sehari-hari.
                        </p>

                        <p class="kegiatan-detail-description">
                            Dalam pelaksanaannya, tim menyerahkan bantuan secara
                            langsung sekaligus berinteraksi dengan para penerima.
                            Melalui kegiatan ini, kami berharap dapat
                            menghadirkan manfaat, mempererat hubungan dengan
                            lingkungan sekitar, serta menumbuhkan rasa empati dan
                            kepedulian. Kegiatan ini juga menjadi pengingat bahwa
                            berbagi kebaikan dapat dilakukan melalui tindakan
                            sederhana yang memberikan arti bagi orang lain.
                        </p>

                        <h3 class="kegiatan-dokumentasi-title">Galeri Dokumentasi</h3>

                        <div class="kegiatan-dokumentasi kegiatan-rezeki-gallery">
                            <div class="kegiatan-dokumentasi-item">
                                <img src="{{ asset('images/berbagi-rezeki-1.jpg') }}" alt="Penyerahan bantuan kepada masyarakat" loading="lazy">
                            </div>
                            <div class="kegiatan-dokumentasi-item">
                                <img src="{{ asset('images/berbagi-rezeki-2.jpg') }}" alt="Avengers Team menyerahkan bantuan kepada warga" loading="lazy">
                            </div>
                            <div class="kegiatan-dokumentasi-item">
                                <img src="{{ asset('images/berbagi-rezeki-3.jpg') }}" alt="Kegiatan berbagi bersama masyarakat" loading="lazy">
                            </div>
                            <div class="kegiatan-dokumentasi-item">
                                <img src="{{ asset('images/berbagi-rezeki-4.jpg') }}" alt="Dokumentasi penyerahan bantuan sosial" loading="lazy">
                            </div>
                            <div class="kegiatan-dokumentasi-item">
                                <img src="{{ asset('images/berbagi-rezeki-5.jpg') }}" alt="Kebersamaan Avengers Team dengan penerima bantuan" loading="lazy">
                            </div>
                            <div class="kegiatan-dokumentasi-item">
                                <img src="{{ asset('images/berbagi-rezeki-6.jpg') }}" alt="Dokumentasi tambahan kegiatan Berbagi Rezeki" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Tiga card kegiatan sosial ditampilkan sejajar pada layar desktop. */
#detail-kegiatan .kegiatan-list {
    display: grid;
    grid-template-columns: repeat(3, 330px);
    justify-content: center;
    align-items: stretch;
    gap: 28px;
}

#detail-kegiatan .kegiatan-card {
    box-sizing: border-box;
    width: 330px;
    min-width: 0;
    min-height: 0;
    height: auto;
    padding: 28px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

#detail-kegiatan .kegiatan-card .kegiatan-image {
    width: 100%;
    height: 164px;
    flex: 0 0 164px;
    overflow: hidden;
}

#detail-kegiatan .kegiatan-card .kegiatan-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

#detail-kegiatan .kegiatan-card .kegiatan-body {
    display: flex;
    flex: 1 1 auto;
    min-height: 0;
    flex-direction: column;
}

/* Ukuran tulisan disamakan dengan contoh card Baby Home Semarang. */
#detail-kegiatan .kegiatan-card .kegiatan-title {
    font-size: 22px;
    line-height: 1.35;
    font-weight: 700;
    height: 60px;
    min-height: 60px;
    margin: 0 0 14px;
    display: block;
}

#detail-kegiatan .kegiatan-card .kegiatan-description {
    font-size: 13px;
    line-height: 1.65;
    margin: 0 0 12px;
}

#detail-kegiatan .kegiatan-card .kegiatan-info {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

#detail-kegiatan .kegiatan-card .kegiatan-info-item {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 12px;
    line-height: 1.5;
}

#detail-kegiatan .kegiatan-card .kegiatan-info-item i {
    flex: 0 0 14px;
    font-size: 13px;
    margin-top: 1px;
}

#detail-kegiatan .kegiatan-card .kegiatan-detail {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    min-height: 34px;
    flex: 0 0 auto;
    margin-top: 8px !important;
    padding: 8px 0 0;
    border: 0;
    border-top: 1px solid #e8e8e8;
    background: transparent;
    color: #a72537;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
    text-align: left;
    cursor: pointer;
    visibility: visible !important;
    opacity: 1 !important;
}

#detail-kegiatan .kegiatan-card .kegiatan-detail span,
#detail-kegiatan .kegiatan-card .kegiatan-detail i {
    display: inline-block;
    visibility: visible !important;
    opacity: 1 !important;
}

#detail-kegiatan .kegiatan-card .kegiatan-detail i {
    font-size: 15px;
    margin-left: 8px;
}

/* Tombol Lihat Detail mengikuti deskripsi agar tidak ada ruang kosong berlebihan. */
#detail-kegiatan .kegiatan-card .kegiatan-detail {
    position: static !important;
    left: auto;
    right: auto;
    bottom: auto;
    width: 100% !important;
    margin: 8px 0 0 !important;
}


/* =====================================================
   GALERI BERBAGI REZEKI: 3 KOLOM x 2 BARIS
===================================================== */
#detail-kegiatan .kegiatan-rezeki-main-photo {
    width: 100%;
    max-width: 1000px;
    margin: 0 auto 28px;
    overflow: hidden;
    border-radius: 14px;
}

#detail-kegiatan .kegiatan-rezeki-main-photo img {
    display: block;
    width: 100%;
    max-height: 560px;
    height: auto;
    object-fit: cover;
    object-position: center;
}

#detail-kegiatan .kegiatan-rezeki-gallery {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    width: 100%;
    margin-top: 20px;
}

#detail-kegiatan .kegiatan-rezeki-gallery .kegiatan-dokumentasi-item {
    width: 100%;
    height: auto;
    aspect-ratio: 4 / 3;
    overflow: hidden;
    border-radius: 12px;
}

#detail-kegiatan .kegiatan-rezeki-gallery .kegiatan-dokumentasi-item img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@media (max-width: 1100px) {
    #detail-kegiatan .kegiatan-list {
        grid-template-columns: repeat(2, minmax(0, 330px));
    }
}

@media (max-width: 600px) {
    #detail-kegiatan .kegiatan-list {
        grid-template-columns: minmax(0, 1fr);
    }

    #detail-kegiatan .kegiatan-card {
        width: 100%;
    }

    #detail-kegiatan .kegiatan-rezeki-gallery {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
}



/* Perapat jarak konten card Kegiatan Sosial pada handphone */
@media (max-width: 600px) {
    #detail-kegiatan .kegiatan-card .kegiatan-title {
        height: auto !important;
        min-height: 0 !important;
        margin: 0 0 8px !important;
        line-height: 1.3;
    }

    #detail-kegiatan .kegiatan-card .kegiatan-description {
        margin: 0 0 8px !important;
        line-height: 1.5;
    }

    #detail-kegiatan .kegiatan-card .kegiatan-detail {
        margin-top: 6px !important;
        padding-top: 7px;
    }
}

</style>


            {{-- ============================================================
     JAVASCRIPT
============================================================ --}}

<script>

/* ============================================================
   BUKA DETAIL VIDEO / FOTO
============================================================ */

function bukaDetailKegiatan(jenis) {
    const listPage = document.getElementById('kegiatanListPage');
    const videoPage = document.getElementById('kegiatanVideoPage');
    const takjilPage = document.getElementById('kegiatanTakjilPage');
    const rezekiPage = document.getElementById('kegiatanRezekiPage');

    if (!listPage || !videoPage || !takjilPage || !rezekiPage) return;

    listPage.style.display = 'none';
    videoPage.classList.remove('active');
    takjilPage.classList.remove('active');
    rezekiPage.classList.remove('active');

    if (jenis === 'video') {
        videoPage.classList.add('active');
    } else if (jenis === 'takjil') {
        takjilPage.classList.add('active');
    } else if (jenis === 'rezeki') {
        rezekiPage.classList.add('active');
    }

    document.getElementById('detail-kegiatan').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

/* Kembali ke daftar seluruh kegiatan */
function kembaliKeKegiatan() {
    const listPage = document.getElementById('kegiatanListPage');
    const videoPage = document.getElementById('kegiatanVideoPage');
    const takjilPage = document.getElementById('kegiatanTakjilPage');
    const rezekiPage = document.getElementById('kegiatanRezekiPage');

    if (listPage) listPage.style.display = 'block';
    if (videoPage) videoPage.classList.remove('active');
    if (takjilPage) takjilPage.classList.remove('active');
    if (rezekiPage) rezekiPage.classList.remove('active');

    document.getElementById('detail-kegiatan').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

</script>

    {{-- =====================================================
         DETAIL TEORI
    ====================================================== --}}
    <section
        class="materi-detail"
        id="detail-teori"
    >

        <div class="edu-container">



            <div class="section-heading">

                <small>
                    Pengetahuan
                </small>

                <h2>
                    Teori Umum
                </h2>

                <p>
                    Materi dasar yang membantu memahami komunikasi
                    profesional dan pengenalan perdagangan.
                </p>

            </div>


            <div class="teori-list">

                <div class="teori-item">

                    <div class="teori-number">
                        01
                    </div>

                    <div>

                        <h3>
                            Komunikasi Profesional
                        </h3>

                        <p>
                            Komunikasi profesional merupakan kemampuan
                            menyampaikan informasi dengan jelas, sopan,
                            dan bertanggung jawab dalam lingkungan kerja.
                        </p>

                    </div>

                </div>


                <div class="teori-item">

                    <div class="teori-number">
                        02
                    </div>

                    <div>

                        <h3>
                            Pengenalan Perdagangan
                        </h3>

                        <p>
                            Pengenalan perdagangan memberikan gambaran
                            mengenai aktivitas perdagangan dan bagaimana
                            berbagai pihak berinteraksi dalam kegiatan
                            ekonomi.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


<script>

    /* =========================================================
       BUKA MATERI
    ========================================================= */

    function bukaMateri(id) {

        const hero =
            document.getElementById('eduHero');

        const utama =
            document.getElementById('materiUtama');

        const semuaDetail =
            document.querySelectorAll('.materi-detail');


        /* Sembunyikan HERO */

        if (hero) {
            hero.style.display = 'none';
        }

        const crumb = document.getElementById('eduBreadcrumb');
        if (crumb) {
            crumb.style.display = 'none';
        }

        /* Sembunyikan 3 card utama */

        utama.style.display = 'none';


        /* Sembunyikan semua detail */

        semuaDetail.forEach(function(detail) {
            detail.classList.remove('active');
        });


        /* Tampilkan detail yang dipilih */

        const target =
            document.getElementById('detail-' + id);

        if (target) {
            target.classList.add('active');
        }


        /* Scroll ke atas */

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }


    /* =========================================================
       TUTUP MATERI
    ========================================================= */

    function tutupMateri() {

        const hero =
            document.getElementById('eduHero');

        const utama =
            document.getElementById('materiUtama');

        const semuaDetail =
            document.querySelectorAll('.materi-detail');


        /* Tampilkan kembali HERO */

        if (hero) {
            hero.style.display = 'block';
        }

        const crumb = document.getElementById('eduBreadcrumb');
        if (crumb) {
            crumb.style.display = '';
        }

        /* Sembunyikan semua detail */

        semuaDetail.forEach(function(detail) {
            detail.classList.remove('active');
        });


        /* Tampilkan kembali 3 card */

        utama.style.display = 'block';


        /* Kembali ke halaman awal */

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }


    /* =========================================================
       SCROLL KE JURUSAN
    ========================================================= */

    function scrollKeJurusan() {

        const target =
            document.getElementById('jurusanMagang');

        if (!target) {
            return;
        }

        target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }



    /* =========================================================
       SLIDER PENGALAMAN MAGANG
    ========================================================= */

    function geserPengalaman(arah) {

        const track =
            document.getElementById('experienceTrack');

        if (!track) {
            return;
        }

        const card =
            track.querySelector('.experience-card');

        if (!card) {
            return;
        }

        const jarak =
            card.offsetWidth + 22;

        track.scrollBy({
            left: jarak * arah,
            behavior: 'smooth'
        });
    }



    /* =========================================================
   FAQ
========================================================= */

function toggleFaq(button) {

    const item =
        button.closest('.faq-item');

    if (!item) {
        return;
    }

    item.classList.toggle('open');
}


/* =========================================================
   DATA PENGALAMAN MAGANG
========================================================= */

const dataPengalamanMagang =
    @json($pengalamanMagang);


/* =========================================================
   BUKA FORM PENGALAMAN
========================================================= */

function bukaFormPengalaman() {

    const modal =
        document.getElementById(
            'experienceFormModal'
        );

    if (!modal) {

        console.error(
            'experienceFormModal tidak ditemukan.'
        );

        return;
    }

    modal.classList.add('active');

    modal.setAttribute(
        'aria-hidden',
        'false'
    );

    document.body.classList.add(
        'experience-modal-open'
    );
}


/* =========================================================
   TUTUP FORM PENGALAMAN
========================================================= */

function tutupFormPengalaman() {

    const modal =
        document.getElementById(
            'experienceFormModal'
        );

    if (!modal) {
        return;
    }

    modal.classList.remove('active');

    modal.setAttribute(
        'aria-hidden',
        'true'
    );

    document.body.classList.remove(
        'experience-modal-open'
    );
}


/* =========================================================
   BUKA DETAIL PENGALAMAN
========================================================= */

function bukaPengalaman(id) {

    const pengalaman =
        dataPengalamanMagang.find(
            function(item) {

                return Number(item.id) === Number(id);

            }
        );

    if (!pengalaman) {

        console.error(
            'Data pengalaman dengan ID ' +
            id +
            ' tidak ditemukan.'
        );

        return;
    }


    const photo =
        document.getElementById(
            'experienceDetailPhoto'
        );

    const name =
        document.getElementById(
            'experienceDetailName'
        );

    const institution =
        document.getElementById(
            'experienceDetailInstitution'
        );

    const review =
        document.getElementById(
            'experienceDetailReview'
        );


    if (photo) {

        photo.src =
            '/storage/' + pengalaman.photo;

        photo.alt =
            'Foto ' + pengalaman.name;
    }


    if (name) {

        name.textContent =
            pengalaman.name;
    }


    if (institution) {

        institution.textContent =
            pengalaman.institution;
    }


    if (review) {

        review.textContent =
            pengalaman.review;
    }


    const modal =
        document.getElementById(
            'experienceDetailModal'
        );

    if (!modal) {

        console.error(
            'experienceDetailModal tidak ditemukan.'
        );

        return;
    }


    modal.classList.add('active');

    modal.setAttribute(
        'aria-hidden',
        'false'
    );

    document.body.classList.add(
        'experience-modal-open'
    );
}


/* =========================================================
   TUTUP DETAIL PENGALAMAN
========================================================= */

function tutupPengalaman() {

    const modal =
        document.getElementById(
            'experienceDetailModal'
        );

    if (!modal) {
        return;
    }

    modal.classList.remove('active');

    modal.setAttribute(
        'aria-hidden',
        'true'
    );

    document.body.classList.remove(
        'experience-modal-open'
    );
}


/* =========================================================
   ARTIKEL DAN PAGINATION KEGIATAN LITERASI
========================================================= */
const dataLiterasi = [
    {
        id: 'literasi',
        label: 'LITERASI KEUANGAN',
        title: 'Universitas PGRI Semarang',
        excerpt: 'Avengers Team berbagi wawasan kepada siswa dan mahasiswa mengenai dunia kerja, pengenalan industri, serta pengetahuan dasar perdagangan berjangka.',
        meta: '',
        coverImage: 'cover-sosialisasi.jpg',
        bannerImage: 'banner-sosialisasi.jpg',

        sections: [
            {
                heading: '',
                paragraphs: [
                    'Kegiatan literasi keuangan di Universitas PGRI Semarang menjadi salah satu bentuk edukasi untuk memperkenalkan pengetahuan dasar mengenai keuangan dan perdagangan berjangka kepada mahasiswa. Melalui kegiatan ini, mahasiswa diajak untuk memahami dunia industri keuangan, menambah wawasan, serta mengenal peluang dan tantangan di bidang tersebut.'
                ],
                image: 'sosialisasi-01.jpg'
            },
            {
                heading: 'Mengenal Dunia Industri',
                paragraphs: [
                    'Dalam kegiatan tersebut, peserta mendapatkan pengenalan mengenai dunia industri serta pengetahuan dasar perdagangan berjangka. Penyampaian materi dilakukan sebagai sarana untuk menambah wawasan dan memberikan gambaran mengenai bidang industri yang diperkenalkan.',
                    'Kegiatan ini juga menjadi kesempatan bagi peserta untuk berinteraksi secara langsung, menyampaikan pertanyaan, dan berdiskusi mengenai materi yang disampaikan.'
                ],
                image: 'sosialisasi-02.jpg'
            }
        ]
    },
    {
        id: 'trading',
        label: 'TRADING EXPERIENCE',
        title: 'Universitas Kristen Satya Wacana',
        excerpt: 'Pengenalan pengalaman trading kepada mahasiswa melalui edukasi mengenai perdagangan berjangka, analisis pasar, serta simulasi aktivitas trading.',
        meta: '',
        coverImage: 'cover-kunjungan-industri.jpg',
        bannerImage: 'banner-kunjungan-industri.jpg',
        gallery: [
            'kunjungan-industri-galeri-01.jpg',
            'kunjungan-industri-galeri-02.jpg',
            'kunjungan-industri-galeri-03.jpg'
        ],
        sections: [
            {
                heading: '',
                paragraphs: [
                    'Trading Experience merupakan kegiatan literasi edukasi yang memberikan kesempatan kepada mahasiswa Universitas Kristen Satya Wacana untuk mengenal lebih dekat dunia trading dan perdagangan berjangka. Kegiatan ini menjadi sarana untuk memperkenalkan pengetahuan dasar mengenai aktivitas perdagangan serta perkembangan pasar keuangan.'
                ],
                image: 'kunjungan-industri-01.jpg'
            },
            {
                heading: 'Mengenal Lingkungan Kerja Secara Langsung',
                paragraphs: [
                    'Dalam kegiatan ini, mahasiswa diperkenalkan dengan konsep dasar trading, cara kerja pasar, serta berbagai instrumen perdagangan yang tersedia. Peserta juga mendapatkan wawasan mengenai pentingnya memahami pergerakan harga dan informasi pasar sebelum mengambil keputusan dalam aktivitas trading.',
                    'Melalui kegiatan Trading Experience, mahasiswa diharapkan dapat memperoleh pengetahuan dan pengalaman baru mengenai dunia perdagangan berjangka serta memahami gambaran aktivitas trading secara lebih dekat.'
                ],
                image: 'kunjungan-industri-02.jpg'
            }

        ]
    },
    {
        id: 'trading-experience',
        label: 'TRADING LITERACY',
        title: 'Media Semarang',
        excerpt: 'Kegiatan kunjungan untuk mengenalkan lingkungan kerja, aktivitas profesional, dan gambaran dunia industri secara langsung kepada peserta.',
        meta: '',

        coverImage: 'cover-trading-experience.jpg',
        bannerImage: 'banner-trading-experience.jpg',

        gallery: [
            'trading-experience-galeri-01.jpg',
            'trading-experience-galeri-02.jpg',
            'trading-experience-galeri-03.jpg'
        ],

        sections: [
            {
                heading: '',
                paragraphs: [
                    'Kunjungan industri merupakan kegiatan yang memberikan kesempatan kepada peserta untuk mengenal lingkungan kerja secara lebih dekat. Melalui kunjungan ini, peserta dapat memperoleh gambaran mengenai suasana dan aktivitas yang berlangsung di lingkungan industri.'
                ],
                image: 'trading-experience-01.jpg'
            },
            {
                heading: 'Mengenal Dunia Trading',
                paragraphs: [
                    'Selain memperkenalkan lingkungan kerja, kegiatan ini menjadi sarana untuk melihat keterkaitan antara pengetahuan yang diperoleh dengan penerapannya dalam dunia profesional. Peserta juga dapat mengenal aktivitas kerja serta budaya profesional secara langsung.',
                    'Dengan adanya kegiatan kunjungan industri, diharapkan peserta memperoleh pengalaman dan wawasan tambahan sebagai bekal untuk mengenal dunia kerja.'
                ],
                image: 'trading-experience-02.jpg'
            }
        ]
    },

    {
        id: 'mou-smk-swadaya',
        label: 'EDUCATION PARTNERSHIP',
        title: 'SMK Swadaya Semarang',
        excerpt: 'Penandatanganan Memorandum of Understanding (MOU) antara SMK Swadaya Semarang dan PT Rifan Financindo Berjangka Semarang sebagai bentuk kerja sama antara dunia pendidikan dan dunia industri.',

        meta: 'Semarang',

        coverImage: 'cover-mou-smk-swadaya.jpg',
        bannerImage: 'banner-mou-smk-swadaya.jpg',

        gallery: [
            'mou-smk-swadaya-galeri-01.jpg',
            'mou-smk-swadaya-galeri-02.jpg',
            'mou-smk-swadaya-galeri-03.jpg'
        ],

        sections: [
            {
                heading: '',
                paragraphs: [
                    'Penandatanganan Memorandum of Understanding (MOU) antara SMK Swadaya Semarang dan PT Rifan Financindo Berjangka Semarang merupakan bentuk kerja sama antara lembaga pendidikan dan dunia industri. Kegiatan ini menjadi langkah dalam membangun hubungan kerja sama yang mendukung keterkaitan antara pendidikan dan dunia kerja.'
                ],
                image: 'mou-smk-swadaya-01.jpg'
            },
            {
                heading: 'Kerja Sama Pendidikan dan Industri',
                paragraphs: [
                    'Melalui penandatanganan MOU ini, kedua pihak menjalin kesepahaman untuk membangun hubungan kerja sama dalam bidang pendidikan dan industri. Kerja sama ini diharapkan dapat menjadi sarana pengenalan dunia kerja serta memberikan wawasan mengenai lingkungan industri kepada peserta didik.'
                ],
                image: 'mou-smk-swadaya-02.jpg'
            }
        ]
    },

    {
        id: 'alsa-business-financial-development',
        label: 'FINANCIAL LITERACY',
        title: 'Universitas Diponegoro X OJK Literasi',
        excerpt: 'Kegiatan literasi keuangan yang melibatkan Universitas Diponegoro bersama OJK Literasi sebagai upaya meningkatkan wawasan mengenai dunia bisnis dan keuangan.',

        meta: 'Universitas Diponegoro',

        coverImage: 'cover-alsa-business-financial-development.jpg',
        bannerImage: 'banner-alsa-business-financial-development.jpg',

        gallery: [
            'alsa-business-financial-development-galeri-01.jpg',
            'alsa-business-financial-development-galeri-02.jpg',
            'alsa-business-financial-development-galeri-03.jpg'
        ],

        sections: [
            {
                heading: '',
                paragraphs: [
                    'Kegiatan ALSA Business and Financial Development yang melibatkan Universitas Diponegoro bersama OJK Literasi menjadi salah satu bentuk edukasi untuk memperluas wawasan mengenai dunia bisnis dan keuangan. Kegiatan ini menghadirkan kesempatan bagi peserta untuk mengenal lebih jauh pentingnya pemahaman keuangan dalam kehidupan sehari-hari maupun dunia profesional.'
                ],
                image: 'alsa-business-financial-development-01.jpg'
            },
            {
                heading: 'Meningkatkan Wawasan Bisnis dan Keuangan',
                paragraphs: [
                    'Melalui kegiatan literasi ini, peserta diajak untuk memperluas pengetahuan mengenai bidang bisnis dan keuangan serta memahami pentingnya literasi keuangan dalam mengambil keputusan. Kolaborasi bersama OJK Literasi juga menjadi bagian dari upaya memperkenalkan wawasan keuangan kepada lingkungan akademis.'
                ],
                image: 'alsa-business-financial-development-02.jpg'
            }
        ]
    },


    {
        id: 'alsa-business-financial-development-unnes',
        label: 'FINANCIAL LITERACY',
        title: 'Universitas Negeri Semarang',
        excerpt: 'Kegiatan ALSA Business and Financial Development di Universitas Negeri Semarang sebagai upaya memperluas wawasan mengenai dunia bisnis dan keuangan.',

        meta: 'Universitas Negeri Semarang',

        coverImage: 'cover-alsa-business-financial-development-unnes.jpg',
        bannerImage: 'banner-alsa-business-financial-development-unnes.jpg',

        gallery: [
            'alsa-business-financial-development-unnes-galeri-01.jpg',
            'alsa-business-financial-development-unnes-galeri-02.jpg',
            'alsa-business-financial-development-unnes-galeri-03.jpg'
        ],

        sections: [
            {
                heading: '',
                paragraphs: [
                    'Kegiatan Trading Experience di Universitas Negeri Semarang menjadi kesempatan bagi peserta untuk mengenal lebih dekat dunia trading dan memahami dinamika pasar keuangan. Melalui kegiatan ini, peserta mendapatkan wawasan mengenai dasar-dasar trading, pergerakan pasar, serta berbagai faktor yang memengaruhi pengambilan keputusan dalam aktivitas perdagangan instrumen keuangan.'                ],
                image: 'alsa-business-financial-development-unnes-01.jpg'
            },
            {
                heading: 'Meningkatkan Wawasan Bisnis dan Keuangan',
                paragraphs: [
                    'Melalui pengalaman ini, peserta diajak untuk memahami strategi trading, mengenali peluang dan risiko, serta mengembangkan kemampuan analisis dalam menghadapi kondisi pasar. Kegiatan ini juga menjadi sarana untuk menambah pengetahuan dan pengalaman praktis mengenai dunia trading di lingkungan akademis Universitas Negeri Semarang.'
                    ],
                image: 'alsa-business-financial-development-unnes-02.jpg'
            }
        ]
    },


];
const jumlahArtikelPerHalaman = 6;
let halamanLiterasiAktif = 1;

function renderArtikelLiterasi() {
    const grid = document.getElementById('literasiActivityGrid');
    if (!grid) return;

    const totalHalaman = Math.max(1, Math.ceil(dataLiterasi.length / jumlahArtikelPerHalaman));
    halamanLiterasiAktif = Math.min(Math.max(1, halamanLiterasiAktif), totalHalaman);
    const awal = (halamanLiterasiAktif - 1) * jumlahArtikelPerHalaman;
    const artikelHalaman = dataLiterasi.slice(awal, awal + jumlahArtikelPerHalaman);

    grid.innerHTML = artikelHalaman.map(function(data) {
        return `
            <article class="literasi-activity-card" role="button" tabindex="0"
                onclick="bukaLiterasiDetail('${data.id}')"
                onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaLiterasiDetail('${data.id}'); }">
                <div class="literasi-activity-image" aria-label="Foto kegiatan">
                    <img src="{{ asset('images/literasi') }}/${data.coverImage}" alt="${data.title}" loading="lazy">
                </div>
                <div class="literasi-activity-content">
                    <span class="literasi-activity-date">${data.label}</span>
                    <h3>${data.title}</h3>
                    <p>${data.excerpt}</p>
                    <span class="literasi-activity-link">Baca Artikel <i class="bi bi-arrow-right"></i></span>
                </div>
            </article>`;
    }).join('');

    const prev = document.getElementById('literasiPrevPage');
    const next = document.getElementById('literasiNextPage');
    const info = document.getElementById('literasiPageInfo');
    if (prev) prev.disabled = halamanLiterasiAktif === 1;
    if (next) next.disabled = halamanLiterasiAktif === totalHalaman;
    if (info) info.textContent = `Halaman ${halamanLiterasiAktif} dari ${totalHalaman}`;
}

function ubahHalamanLiterasi(arah) {
    const totalHalaman = Math.max(1, Math.ceil(dataLiterasi.length / jumlahArtikelPerHalaman));
    const halamanBaru = halamanLiterasiAktif + arah;
    if (halamanBaru < 1 || halamanBaru > totalHalaman) return;
    halamanLiterasiAktif = halamanBaru;
    renderArtikelLiterasi();
    document.getElementById('literasiListPage')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function bukaLiterasiDetail(id) {
    const data = dataLiterasi.find(function(item) { return item.id === id; });
    const listPage = document.getElementById('literasiListPage');
    const detailPage = document.getElementById('literasiDetailPage');
    if (!data || !listPage || !detailPage) return;

    document.getElementById('literasiDetailLabel').textContent = data.label;
    document.getElementById('literasiDetailTitle').textContent = data.title;
    document.getElementById('literasiDetailMeta').textContent = data.meta || '';

    const bannerImage = document.getElementById('literasiDetailBannerImage');

    if (bannerImage && data.bannerImage) {
        const gambarPreload = preloadBannerLiterasi[data.id];

        bannerImage.loading = 'eager';
        bannerImage.fetchPriority = 'high';
        bannerImage.alt = `Banner ${data.title}`;

        bannerImage.src = gambarPreload
            ? gambarPreload.src
            : `{{ asset('images/literasi') }}/${data.bannerImage}`;

    } else if (bannerImage) {
        bannerImage.removeAttribute('src');
    }

    const articleBody = document.getElementById('literasiArticleBody');
    articleBody.innerHTML = data.sections.map(function(section) {
        const heading = section.heading ? `<h3>${section.heading}</h3>` : '';
        const paragraphs = section.paragraphs.map(function(paragraph) {
            return `<p>${paragraph}</p>`;
        }).join('');
        const photoSlot = section.image
            ? `<figure class="literasi-article-photo-slot">
                    <img src="{{ asset('images/literasi') }}/${section.image}" alt="Dokumentasi ${data.title}" loading="lazy">
               </figure>`
            : '';
        return `${heading}${paragraphs}${photoSlot}`;
    }).join('');

    // Foto galeri diatur melalui array gallery pada masing-masing artikel.
    const gallery = document.getElementById('literasiDetailGallery');
    gallery.innerHTML = (data.gallery || []).map(function(file, index) {
        return `<figure class="literasi-gallery-item">
                    <img src="{{ asset('images/literasi') }}/${file}" alt="Dokumentasi ${data.title} ${index + 1}" loading="lazy">
                </figure>`;
    }).join('');

    listPage.style.display = 'none';
    detailPage.classList.add('active');
    detailPage.setAttribute('aria-hidden', 'false');
    window.scrollTo({
        top: 0,
        behavior: 'auto'
    });
}

// PRELOAD BANNER LITERASI SEJAK SCRIPT DIJALANKAN
const preloadBannerLiterasi = {};

dataLiterasi.forEach(function(item) {
    if (item.bannerImage) {
        const img = new Image();
        img.fetchPriority = 'high';
        img.src = `{{ asset('images/literasi') }}/${item.bannerImage}`;

        preloadBannerLiterasi[item.id] = img;
    }
});


// =========================================================
// INFO LOWONGAN PEKERJAAN
// =========================================================

const nomorWhatsAppLowongan = '6285185297662';

const dataLowongan = [

    {
        id: 'consultant-staff',
        title: 'Consultant Staff',
        label: 'FULL TIME',
        location: 'Semarang, Jawa Tengah',
        date: 'Lowongan Tersedia',

        intro: 'PT Rifan Financindo merupakan perusahaan yang bergerak di bidang perdagangan berjangka komoditi. Consultant Staff berperan melayani calon nasabah serta memberikan informasi mengenai perusahaan dan layanan yang tersedia.',

        description: 'Bertanggung jawab dalam menjalin komunikasi dan melayani calon nasabah, membantu memberikan informasi terkait profil perusahaan dan layanan yang tersedia, serta menjalin dan menjaga hubungan baik dengan nasabah.',

        requirements: [
            'Pria dan wanita.',
            'Pendidikan minimal D3/S1 semua jurusan.',
            'Tidak ada batasan usia.',
            'Terbuka untuk fresh graduate.',
            'Memiliki kemampuan komunikasi yang baik.',
            'Bersedia ditempatkan di Semarang.',
            'Melengkapi CV dan surat lamaran beserta fotokopi KTP, KK, ijazah, dan pas foto ukuran 4x6 sebanyak 1 lembar.'
        ],

        responsibilities: [
            'Membantu memberikan informasi terkait profil perusahaan dan layanan yang tersedia.',
            'Menjalin dan menjaga hubungan baik dengan nasabah.',
            'Bertanggung jawab dalam menjalin komunikasi dan melayani calon nasabah.'
        ]
    },

    {
        id: 'administration-staff',
        title: 'Administration Staff',
        label: 'FULL TIME',
        location: 'Semarang, Jawa Tengah',
        date: 'Lowongan Tersedia',

        intro: 'Administration Staff berperan dalam mendukung kegiatan operasional kantor melalui pengelolaan data, dokumen, dan administrasi perusahaan.',

        description: 'Bertanggung jawab dalam melakukan pengolahan data secara akurat, melayani, mengolah, dan memeriksa reporting yang dikirimkan kepada customer, mencari informasi data reporting, serta memasukkan data dan informasi ke dalam database perusahaan.',

        requirements: [
            'Wanita, pendidikan SMA/SMK semua jurusan.',
            'Menguasai komputer (Microsoft Office).',
            'Warga Negara Indonesia.',
            'Terbuka untuk pelamar berpengalaman maupun non-pengalaman.',
            'Bersedia ditempatkan di Semarang.',
            'Memiliki ketelitian yang tinggi dan disiplin dalam bekerja.',
            'Memiliki kartu identitas (KTP/SIM/Paspor).',
            'Melengkapi CV dan surat lamaran beserta fotokopi KTP, KK, ijazah, dan pas foto ukuran 4x6 sebanyak 1 lembar.'
        ],

        responsibilities: [
            'Melakukan pengolahan data secara akurat.',
            'Melayani, mengolah, dan memeriksa reporting yang dikirimkan kepada customer.',
            'Mencari informasi data reporting.',
            'Memasukkan data dan informasi ke dalam database perusahaan.'
        ]
    },


    {
        id: 'call-center-officer',
        title: 'Call Center Officer',
        label: 'FULL TIME',
        location: 'Semarang, Jawa Tengah',
        date: 'Lowongan Tersedia',

        intro: 'Call Center Officer berperan dalam menjalin komunikasi melalui telepon dengan customer serta memberikan informasi mengenai profil dan layanan perusahaan.',

        description: 'Memberikan pelayanan dan informasi secara responsif melalui komunikasi inbound dan outbound kepada customer melalui media telekomunikasi. Inbound merupakan kegiatan menerima panggilan customer yang masuk ke perusahaan, sedangkan outbound merupakan kegiatan menghubungi customer. Posisi ini juga bertugas menyampaikan informasi mengenai fasilitas dan jasa terbaru dari perusahaan.',

        requirements: [
            'Pendidikan SMA/SMK semua jurusan.',
            'Terbuka untuk fresh graduate.',
            'Memiliki tutur kata yang baik dan ramah.',
            'Mampu berkomunikasi dengan baik.',
            'Memiliki kartu identitas (KTP/SIM/Paspor).',
            'Melengkapi CV dan surat lamaran beserta fotokopi KTP, KK, ijazah, dan pas foto ukuran 4x6 sebanyak 1 lembar.'
        ],

        responsibilities: [
            'Memberikan pelayanan dan informasi secara responsif melalui komunikasi inbound dan outbound.',
            'Menerima setiap panggilan customer yang masuk ke perusahaan (inbound).',
            'Menghubungi customer melalui telepon (outbound).',
            'Menyampaikan informasi mengenai profil, fasilitas, dan jasa terbaru dari perusahaan.'
        ]
    },


    {
        id: 'schedule-maker',
        title: 'Schedule Maker',
        label: 'FULL TIME',
        location: 'Semarang, Jawa Tengah',
        date: 'Lowongan Tersedia',

        intro: 'Schedule Maker berperan dalam mengatur dan mengoordinasikan jadwal pertemuan antara customer dengan pihak perusahaan.',

        description: 'Bertanggung jawab menyusun, mengatur, dan memastikan jadwal pertemuan tersampaikan dengan baik kepada pihak-pihak yang berkaitan.',

        requirements: [
            'Pria dan wanita.',
            'Pendidikan minimal D3/S1 semua jurusan.',
            'Terbuka untuk fresh graduate maupun yang sudah berpengalaman.',
            'Memiliki kemampuan komunikasi yang baik.',
            'Mampu mengatur waktu dan menyusun jadwal.',
            'Teliti, disiplin, dan bertanggung jawab.',
            'Bersedia ditempatkan di Semarang.',
            'Melengkapi CV dan surat lamaran beserta fotokopi KTP, KK, ijazah, dan pas foto ukuran 4x6 sebanyak 1 lembar.'
        ],

        responsibilities: [
            'Menyusun dan mengatur jadwal pertemuan antara customer dengan pihak perusahaan.',
            'Memastikan jadwal pertemuan tersampaikan dengan baik kepada pihak-pihak terkait.',
            'Mengonfirmasi dan memperbarui jadwal pertemuan apabila terdapat perubahan.'
        ]
    },

];

let lowonganAktif = null;


// =========================================================
// MENAMPILKAN DAFTAR LOWONGAN
// =========================================================

function renderDaftarLowongan() {
    const list = document.getElementById('lowonganList');

    if (!list) return;

    list.innerHTML = dataLowongan.map(function(item) {
        return `
            <article class="lowongan-card">
                <div class="lowongan-card-content">
                    <span class="lowongan-card-label">
                        ${item.label}
                    </span>

                    <h3>${item.title}</h3>

                    <p>${item.location}</p>

                    <span class="lowongan-card-date">
                        ${item.date}
                    </span>
                </div>

                <button
                    type="button"
                    onclick="bukaDetailLowongan('${item.id}')"
                >
                    Lihat Detail
                    <i class="bi bi-arrow-right"></i>
                </button>
            </article>
        `;
    }).join('');
}


// =========================================================
// MEMBUKA DETAIL LOWONGAN
// =========================================================


function bukaDetailLowongan(id) {
    const item = dataLowongan.find(function(row) {
        return row.id === id;
    });

    if (!item) return;

    lowonganAktif = item;

    document.getElementById('lowonganDetailTitle').textContent =
        item.title;

    document.getElementById('lowonganDetailLabel').textContent =
        item.label;

    document.getElementById('lowonganDetailMeta').textContent =
        [item.location, item.date].filter(Boolean).join(' • ');

    document.getElementById('lowonganDetailBody').innerHTML = `
        <h3>Informasi Perusahaan</h3>
        <p>${item.intro}</p>

        <h3>Deskripsi Pekerjaan</h3>
        <p>${item.description}</p>

        <h3>Kualifikasi</h3>
        <ul>
            ${item.requirements.map(value => `<li>${value}</li>`).join('')}
        </ul>

        <h3>Tanggung Jawab Pekerjaan</h3>
        <ul>
            ${item.responsibilities.map(value => `<li>${value}</li>`).join('')}
        </ul>
    `;

    // Sembunyikan seluruh bagian halaman depan
    document.getElementById('lowonganHeader').hidden = true;

    // Tampilkan halaman detail
    document.getElementById('lowonganDetail').hidden = false;

    perbaruiTombolSimpanLowongan();
}


// =========================================================
// KEMBALI KE DAFTAR LOWONGAN
// =========================================================


function kembaliKeDaftarLowongan() {
    document.getElementById('lowonganDetail').hidden = true;

    // Tampilkan kembali halaman depan
    document.getElementById('lowonganHeader').hidden = false;

    lowonganAktif = null;
}


// =========================================================
// BAGIKAN LOWONGAN
// =========================================================

function bagikanLowongan() {
    if (!lowonganAktif) return;

    const url = window.location.href;
    const text = `${lowonganAktif.title} - ${url}`;

    if (navigator.share) {
        navigator.share({
            title: lowonganAktif.title,
            text: text,
            url: url
        }).catch(() => {});
    } else if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Informasi lowongan berhasil disalin.');
        });
    } else {
        alert(text);
    }
}


// =========================================================
// SIMPAN LOWONGAN
// =========================================================

function simpanLowonganAktif() {
    if (!lowonganAktif) return;

    const key = 'avengers_lowongan_tersimpan';

    let saved = [];

    try {
        saved = JSON.parse(localStorage.getItem(key) || '[]');
    } catch (error) {
        saved = [];
    }

    const index = saved.indexOf(lowonganAktif.id);

    if (index >= 0) {
        saved.splice(index, 1);
    } else {
        saved.push(lowonganAktif.id);
    }

    localStorage.setItem(key, JSON.stringify(saved));

    perbaruiTombolSimpanLowongan();
}


function perbaruiTombolSimpanLowongan() {
    const button = document.getElementById('lowonganSaveButton');

    if (!button || !lowonganAktif) return;

    let saved = [];

    try {
        saved = JSON.parse(
            localStorage.getItem('avengers_lowongan_tersimpan') || '[]'
        );
    } catch (error) {
        saved = [];
    }

    const isSaved = saved.includes(lowonganAktif.id);

    button.innerHTML = isSaved
        ? '<i class="bi bi-bookmark-check-fill"></i> Tersimpan'
        : '<i class="bi bi-bookmark"></i> Simpan';
}


// =========================================================
// MEMBUKA DAN MENUTUP FORM LAMARAN
// =========================================================

function bukaFormLamaran() {
    if (!lowonganAktif) return;

    const modal = document.getElementById('lowonganApplyModal');

    if (!modal) return;

    modal.classList.add('active');
    modal.setAttribute('aria-hidden', 'false');
}


function tutupFormLamaran() {
    const modal = document.getElementById('lowonganApplyModal');

    if (!modal) return;

    modal.classList.remove('active');
    modal.setAttribute('aria-hidden', 'true');
}


function kirimLamaranWhatsApp(event) {
    event.preventDefault();

    if (!lowonganAktif) {
        alert('Silakan pilih posisi lowongan terlebih dahulu.');
        return;
    }

    const form = event.currentTarget;
    const data = new FormData(form);

    const nama = data.get('nama');
    const pendidikan = data.get('pendidikan');
    const domisili = data.get('domisili');

    if (!nama || !pendidikan || !domisili) {
        alert('Mohon lengkapi semua data terlebih dahulu.');
        return;
    }

    const nomorTujuan = nomorWhatsAppLowongan.replace(/\D/g, '');

    if (!nomorTujuan) {
        alert('Nomor WhatsApp recruitment belum diatur.');
        return;
    }

    const isiPesan = [
        'Halo, saya ingin melamar pekerjaan di PT Rifan Financindo Berjangka.',
        '',
        'Posisi: ' + lowonganAktif.title,
        '',
        'Data Diri:',
        'Nama Lengkap: ' + nama,
        'Pendidikan Terakhir: ' + pendidikan,
        'Domisili: ' + domisili,
        '',
        'Saya akan melampirkan CV dalam format PDF melalui WhatsApp ini.',
        '',
        'Terima kasih.'
    ].join('\n');

    const linkWhatsApp =
        'https://wa.me/' + nomorTujuan +
        '?text=' + encodeURIComponent(isiPesan);

    window.open(linkWhatsApp, '_blank');

    tutupFormLamaran();
    form.reset();
}


// =========================================================
// MENAMPILKAN LOWONGAN SAAT HALAMAN DIBUKA
// =========================================================

renderDaftarLowongan();
;

// =========================================================
// KINDSHIP TEAM - DAFTAR ZIGZAG DAN DETAIL GALERI PER KEGIATAN
// Foto dibaca otomatis dari setiap subfolder di public/images/kindship.
// kindship-banner.jpg berada di root dan tidak ikut dibaca sebagai foto galeri.
// =========================================================
@php
    $kindshipPath = public_path('images/kindship');
    $dataKindship = [];
    if (\Illuminate\Support\Facades\File::isDirectory($kindshipPath)) {
        $folders = \Illuminate\Support\Facades\File::directories($kindshipPath);
        sort($folders, SORT_NATURAL | SORT_FLAG_CASE);

        foreach ($folders as $folderPath) {
            $folderName = basename($folderPath);
            $category = ucwords(str_replace(['-', '_'], ' ', $folderName));
            $photos = [];
            $locations = [];
            $files = \Illuminate\Support\Facades\File::files($folderPath);

            foreach ($files as $file) {
                $extension = strtolower($file->getExtension());
                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp'])) continue;

                $filename = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                $location = null;
                $sortNumber = 999999;

                // Format nama file: bandung_01, surabaya_02, kota-batu_03.
                // Nomor urut di akhir nama file tidak dihitung sebagai lokasi.
                if (preg_match('/^(.+?)(?:[_-](\d+))?$/u', $filename, $matches)) {
                    $locationPart = trim($matches[1], '_- ');
                    if (!empty($matches[2])) {
                        $sortNumber = (int) $matches[2];
                    }

                    // Garis bawah memisahkan beberapa lokasi; tanda hubung menyambung nama kota.
                    $locationNames = preg_split('/_+/', $locationPart, -1, PREG_SPLIT_NO_EMPTY);
                    foreach ($locationNames as $locationName) {
                        $locationName = mb_convert_case(str_replace('-', ' ', trim($locationName)), MB_CASE_TITLE, 'UTF-8');
                        if ($locationName !== '' && !in_array(mb_strtolower($locationName, 'UTF-8'), array_map(function ($value) {
                            return mb_strtolower($value, 'UTF-8');
                        }, $locations), true)) {
                            $locations[] = $locationName;
                        }
                    }
                    $location = $locationNames ? mb_convert_case(str_replace('-', ' ', trim($locationNames[0])), MB_CASE_TITLE, 'UTF-8') : null;
                }

                $photos[] = [
                    'url' => asset('images/kindship/' . rawurlencode($folderName)) . '/' . rawurlencode($file->getFilename()),
                    'alt' => 'Dokumentasi ' . $category,
                    'location' => $location,
                    'sort' => $sortNumber,
                    'filename' => $file->getFilename(),
                ];
            }

            if (!$photos) continue;
            usort($photos, function ($a, $b) {
                return $a['sort'] === $b['sort']
                    ? strnatcasecmp($a['filename'], $b['filename'])
                    : $a['sort'] <=> $b['sort'];
            });

            $dataKindship[] = [
                'slug' => $folderName,
                'category' => $category,
                'locations' => $locations,
                'photos' => $photos,
            ];
        }
    }
@endphp

const dataKindship = @json($dataKindship);
const kindshipGallery = document.getElementById('kindshipGallery');
const kindshipEmpty = document.getElementById('kindshipEmpty');
const kindshipOverview = document.getElementById('kindshipOverview');
const kindshipEventDetail = document.getElementById('kindshipEventDetail');
const kindshipDetailTitle = document.getElementById('kindshipDetailTitle');
const kindshipDetailDescription = document.getElementById('kindshipDetailDescription');
const kindshipDetailLocation = document.getElementById('kindshipDetailLocation');
const kindshipPhotoGrid = document.getElementById('kindshipPhotoGrid');
const kindshipPage = document.querySelector('#detail-kindship .kindship-page');

function bukaDetailKindship(item) {
    if (!item) return;
    kindshipDetailTitle.textContent = item.category;
    kindshipDetailDescription.textContent = '';
    kindshipDetailDescription.hidden = true;

    kindshipDetailLocation.innerHTML = '';
    const locations = item.locations || [];
    locations.forEach(function(locationName) {
        const tag = document.createElement('span');
        tag.textContent = '📍 ' + locationName;
        tag.style.display = 'block';
        tag.style.width = 'fit-content';
        tag.style.margin = '4px 0';
        kindshipDetailLocation.appendChild(tag);
    });
    kindshipDetailLocation.hidden = locations.length === 0;
    kindshipPhotoGrid.innerHTML = '';

    item.photos.forEach(function(photo) {
        const figure = document.createElement('figure');
        figure.className = 'kindship-photo-item';
        const img = document.createElement('img');
        img.src = photo.url;
        img.alt = photo.alt;
        img.loading = 'lazy';
        img.draggable = false;
        figure.appendChild(img);
        kindshipPhotoGrid.appendChild(figure);
    });

    kindshipOverview.hidden = true;
    kindshipEventDetail.hidden = false;
    if (kindshipPage) kindshipPage.classList.add('is-detail');
    if (!window.history.state || !window.history.state.kindshipDetail) {
        window.history.pushState({ kindshipDetail: true }, '', window.location.href);
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Tombol Back browser mengembalikan pengguna ke daftar zigzag tanpa kontrol tambahan di galeri.
window.addEventListener('popstate', function() {
    if (kindshipEventDetail && !kindshipEventDetail.hidden) {
        kindshipEventDetail.hidden = true;
        kindshipOverview.hidden = false;
        if (kindshipPage) kindshipPage.classList.remove('is-detail');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

if (kindshipGallery) {
    kindshipGallery.innerHTML = '';
    dataKindship.forEach(function(item, index) {
        const imageOnRight = index % 2 === 1;
        const article = document.createElement('article');
        article.className = 'kindship-zigzag-item ' + (imageOnRight ? 'image-right' : 'image-left');
        article.tabIndex = 0;
        article.setAttribute('role', 'button');
        article.setAttribute('aria-label', 'Lihat detail kegiatan ' + item.category);

        const copy = document.createElement('div');
        copy.className = 'kindship-zigzag-copy';
        const heading = document.createElement('h3');
        heading.textContent = item.category;
        copy.appendChild(heading);

        // Semua kegiatan hanya menampilkan judul dan daftar lokasi berikon pin.
        if (item.locations && item.locations.length) {
            const locationList = document.createElement('div');
            locationList.className = 'kindship-zigzag-location';
            item.locations.forEach(function(locationName) {
                const tag = document.createElement('span');
                tag.textContent = '📍 ' + locationName;
                tag.style.display = 'block';
                tag.style.width = 'fit-content';
                tag.style.margin = '4px 0';
                locationList.appendChild(tag);
            });
            copy.appendChild(locationList);
        }

        const photoContainer = document.createElement('div');
        photoContainer.className = 'kindship-zigzag-photo';
        const img = document.createElement('img');
        img.src = item.photos[0].url;
        img.alt = item.photos[0].alt;
        img.loading = 'lazy';
        img.draggable = false;
        const count = document.createElement('span');
        count.className = 'kindship-zigzag-count';
        count.textContent = item.photos.length + ' Foto';
        photoContainer.append(img, count);

        article.append(copy, photoContainer);
        article.addEventListener('click', function() { bukaDetailKindship(item); });
        article.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                bukaDetailKindship(item);
            }
        });
        kindshipGallery.appendChild(article);
    });
    if (kindshipEmpty) kindshipEmpty.hidden = dataKindship.length > 0;
}


renderArtikelLiterasi();

/* =========================================================
   TUTUP MODAL DENGAN ESCAPE
========================================================= */

document.addEventListener(
    'keydown',
    function(event) {

        if (event.key !== 'Escape') {
            return;
        }

        tutupFormPengalaman();
        tutupFormLamaran();
        tutupPengalaman();
    }
);

</script>



@endsection
