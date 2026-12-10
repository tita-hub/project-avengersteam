@extends('layouts.app')

@section('content')

<style>
    /* =====================================================
       EDUKASI KONSULTAN
       FONT SANS-SERIF
    ===================================================== */

    .edu-page,
    .edu-page *,
    .edu-page button,
    .edu-page input,
    .edu-page textarea,
    .edu-page select {
        font-family: 'Arial',sans-serif !important;
    }

    .edu-page {
        font-family: 'Arial',sans-serif;

        --green: #166534;
        --green-dark: #166534;
        --green-light: #166534;
        --green-soft: #eaf5ef;

        --red: #8d2634;
        --red-dark: #721d29;
        --red-soft: #faeeee;

        --text: #252525;
        --muted: #6f7672;
        --line: #e2e7e4;
        --white: #fff;

        color: var(--text);
        background: transparent;
        padding-bottom: 80px;
    }



    HERO EDUKASI KONSULTAN
    ===================================================== */

    .edu-page .edu-hero {
        position: relative;
        display: flex;
        align-items: center;

        width: 100%;
        min-height: 230px;
        height: auto;
        max-height: none;

        padding: 30px 25px !important;
        margin-bottom: 28px;

        box-sizing: border-box;
        overflow: hidden;
        isolation: isolate;

        border-radius: 20px;

        background: linear-gradient(
            120deg,
            #166534 0%,
            #166534 60%,
            #166534 100%
        );

        color: #ffffff;
        box-shadow: 0 9px 22px rgba(23, 107, 77, 0.11);
    }

    .edu-page .edu-hero::before {
        content: "";
        position: absolute;
        z-index: -1;

        width: 180px;
        height: 180px;

        border: 34px solid rgba(255, 255, 255, 0.055);
        border-radius: 50%;

        right: -50px;
        top: -75px;
        pointer-events: none;
    }

    .edu-page .edu-hero::after {
        content: "";
        position: absolute;
        z-index: -1;

        width: 110px;
        height: 110px;

        border: 21px solid rgba(141, 38, 52, 0.16);
        border-radius: 50%;

        right: 120px;
        bottom: -72px;
        pointer-events: none;
    }

    .edu-page .edu-hero .hero-content {
        position: relative;
        z-index: 1;

        display: flex;
        align-items: center;

        width: 100%;
        height: auto;
        min-height: 170px;

        padding: 0 !important;
        margin: 0 !important;

        padding-left: 0 !important;
        margin-left: 0 !important;

        width: 100% !important;
        max-width: none !important;
        padding: 0 !important;
        justify-content: flex-start !important;
    }

    .edu-page .edu-hero .hero-text {
        position: relative;
        z-index: 2;

        display: block;
        width: 100%;
        max-width: 900px;

        margin: 0 !important;
        padding: 0 !important;

        visibility: visible;
        opacity: 1;

        padding-left: 0 !important;
        margin-left: 0 !important;
    }

    .edu-page .edu-hero .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        margin-bottom: 10px;
        padding: 5px 12px;

        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 20px;

        background: rgba(255, 255, 255, 0.09);

        color: #ffffff !important;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.4;
        letter-spacing: 0.3px;
    }

    .edu-page .edu-hero .hero-label i {
        color: #ffffff !important;
        font-size: 13px;

    }

    .edu-page .edu-hero .hero-title {
        display: block;

        margin: 0 0 8px !important;
        padding: 0 !important;

        color: #ffffff !important;
        font-family: Arial, sans-serif !important;
        font-size: 38px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.7px;

        visibility: visible;
        opacity: 1;
    }

    .edu-page .edu-hero .hero-description {
        display: block;
        max-width: 850px;

        margin: 0 !important;
        padding: 0 !important;

        color: rgba(255, 255, 255, 0.94) !important;
        font-family: Arial, sans-serif !important;
        font-size: 16px;
        line-height: 1.7;

        visibility: visible;
        opacity: 1;
    }

    /* Tampilan tablet dan HP */
    @media (max-width: 768px) {
        .edu-page .edu-hero {
            min-height: 220px;
            padding: 28px 25px !important;
            border-radius: 18px;
        }

        .edu-page .edu-hero .hero-content {
            min-height: 160px;
        }

        .edu-page .edu-hero .hero-title {
            font-size: 30px;
        }

        .edu-page .edu-hero .hero-description {
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .edu-page .edu-hero {
            min-height: 230px;
            padding: 25px 20px !important;
        }

        .edu-page .edu-hero .hero-title {
            font-size: 26px;
        }

        .edu-page .edu-hero .hero-description {
            font-size: 12px;
        }

    }

    .edu-page .edu-hero .hero-title {
        display: block;

        margin: 0 0 8px !important;
        padding: 0 !important;

        color: #ffffff !important;
        font-family: Arial, sans-serif !important;
        font-size: 38px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.7px;

        visibility: visible;
        opacity: 1;
    }

    .edu-page .edu-hero .hero-description {
        display: block;
        max-width: 850px;

        margin: 0 !important;
        padding: 0 !important;

        color: rgba(255, 255, 255, 0.94) !important;
        font-family: Arial, sans-serif !important;
        font-size: 14px;
        line-height: 1.6;

        visibility: visible;
        opacity: 1;
    }

    /* Tampilan tablet dan HP */
    @media (max-width: 768px) {
        .edu-page .edu-hero {
            min-height: 220px;
            padding: 28px 25px !important;
            border-radius: 18px;
        }

        .edu-page .edu-hero .hero-content {
            min-height: 160px;
        }

        .edu-page .edu-hero .hero-title {
            font-size: 30px;
        }

        .edu-page .edu-hero .hero-description {
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .edu-page .edu-hero {
            min-height: 230px;
            padding: 25px 20px !important;
        }

        .edu-page .edu-hero .hero-title {
            font-size: 26px;
        }

        .edu-page .edu-hero .hero-description {
            font-size: 12px;
        }
    }



    /* =====================================================
       SECTION HEADING
    ===================================================== */

    .section-heading {
        margin-bottom: 20px;
    }


    .section-marker {
        width: 70px;
        height: 5px;

        margin-bottom: 12px;

        border-radius: 20px;

        background: linear-gradient(
            90deg,
            #8d2634,
            #166534
        );
    }


    .section-heading h2 {
        margin: 0 0 5px;

        color: #202522;

        font-family: 'Arial', sans-serif !important;

        font-size: 27px;

        font-weight: 800;
    }


    .section-heading p {
        margin: 0;

        color: #6d756f;

        font-size: 15px;

        line-height: 1.7;
    }


    /* =====================================================
    AKSES KONSULTAN
    ===================================================== */

    .access-grid {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 20px;

        margin-bottom: 38px;
    }


    .access-card {
        position: relative;

        overflow: hidden;

        padding: 24px;

        background: #fff;

        border: 1px solid #e4e9e5;

        border-radius: 18px;

        display: flex;

        align-items: center;

        gap: 22px;

        transition:
            transform .3s ease,
            box-shadow .3s ease,
            border-color .3s ease;
    }


    .access-card:hover {
        transform: translateY(-5px);

        border-color: rgba(23,107,77,.25);

        box-shadow:
            0 14px 30px rgba(23,107,77,.10);
    }


    .access-card::before {
        content: "";

        position: absolute;

        width: 90px;
        height: 90px;

        right: -30px;
        top: -30px;

        border-radius: 50%;

        background: rgba(23,107,77,.05);
    }


    /* =====================================================
    GAMBAR AKSES KONSULTAN
    ===================================================== */

    .access-icon {
        position: relative;

        z-index: 1;

        flex: 0 0 120px;

        width: 140px;
        height: 92px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 7px;

        overflow: hidden;

        background: #f5f7f6;

        border: 1px solid #e4e9e5;

        box-shadow:
            0 4px 12px rgba(0,0,0,.05);
    }


    .access-icon img {
        width: 90%;
        height: 90%;

        display: block;

        object-fit: contain;

        object-position: center;
    }


    /* =====================================================
    KARTU KEDUA
    ===================================================== */

    .access-card:nth-child(2) .access-icon {
        background: #fdf5f6;
    }


    /* =====================================================
    ISI CARD
    ===================================================== */

    .access-card-content {
        position: relative;

        z-index: 1;

        flex: 1;

        min-width: 0;
    }


    /* =====================================================
    JUDUL CARD
    ===================================================== */

    .access-card h3 {
        margin: 0 0 7px;

        color: #202522;

        font-family: 'Arial'sans-serif !important;

        font-size: 18px;

        font-weight: 800;
    }


    /* =====================================================
    DESKRIPSI CARD
    ===================================================== */

    .access-card p {
        margin: 0 0 17px;

        color: #6d756f;

        font-size: 15px;

        line-height: 1.7;
    }


    /* =====================================================
    TOMBOL
    ===================================================== */

    .access-btn {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        padding: 9px 15px;

        border-radius: 10px;

        background: #166534;

        color: #fff !important;

        text-decoration: none;

        font-size: 13px;

        font-weight: 700;

        transition: .3s ease;
    }


    .access-btn:hover {
        background: #166534;

        transform: translateX(3px);

        color: #fff !important;
    }


    .access-card:nth-child(2) .access-btn {
        background: #8d2634;
    }


    .access-card:nth-child(2) .access-btn:hover {
        background: #731f2b;
    }


    /* =====================================================
    RESPONSIVE
    ===================================================== */

    @media (max-width: 900px) {

        .edu-page {
            padding: 22px 20px 40px;
        }


        .edu-hero {
            height: 175px !important;
            min-height: 175px !important;
            max-height: 175px !important;
        }


        .hero-text {
            margin-left: 32px !important;

            padding-top: 22px !important;

            padding-right: 25px;
        }


        .access-grid {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 600px) {

        .edu-page {
            padding: 18px 15px 35px;
        }


        .edu-hero {
            height: 165px !important;
            min-height: 165px !important;
            max-height: 165px !important;

            border-radius: 16px !important;
        }


        .hero-text {
            margin-left: 22px !important;

            padding-top: 20px !important;

            padding-right: 18px;
        }


        .hero-title {
            font-size: 28px !important;
        }


        .hero-description {
            font-size: 11px !important;
        }


        .section-heading h2 {
            font-size: 23px;
        }


        .access-card {
            padding: 18px;

            gap: 15px;
        }


        .access-icon {
            flex: 0 0 90px;

            width: 90px;
            height: 65px;
        }


        .access-card h3 {
            font-size: 16px;
        }


        .access-card p {
            font-size: 11px;

            line-height: 1.6;
        }


        .access-btn {
            padding: 8px 13px;

            font-size: 10px;
        }

    }


        .edu-page .edu-hero .hero-content {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            justify-content: flex-start !important;
        }

        .edu-page .edu-hero .hero-text {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Jarak konten dari tepi kiri banner */
        .edu-page .edu-hero {
            padding-left: 30px !important;
            padding-right: 30px !important;
        }



        /* =====================================================
        PERBESAR CARD AKSES KONSULTAN
        ===================================================== */

        .edu-page {
            padding-bottom: 30px;
        }

        .edu-page .access-grid {
            margin-bottom: 20px;
        }

        .edu-page .access-card {
            min-height: 210px;
            padding: 30px;
            box-sizing: border-box;
        }

        .edu-page .access-icon {
            width: 150px;
            height: 110px;
            flex: 0 0 150px;
        }

        /* RESPONSIVE TABLET DAN HP */
        @media (max-width: 600px) {
            .edu-page .access-card {
                min-height: 180px;
                padding: 22px;
                gap: 15px;
            }

            .edu-page .access-icon {
                width: 100px;
                height: 80px;
                flex: 0 0 100px;
            }
        }

        @media (max-width: 380px) {
            .edu-page .access-card {
                padding: 16px;
                gap: 12px;
            }

            .edu-page .access-icon {
                width: 80px;
                height: 65px;
                flex: 0 0 80px;
            }
        }




        /* AKSEN WARNA STATIS DI BAGIAN ATAS DAN BAWAH KARTU */
        .edu-page .access-card {
            border-left-color: transparent;
            border-right-color: transparent;
            border-top: 3px solid #166534;
            border-bottom: 3px solid #166534;
            box-shadow: 0 7px 22px rgba(0, 150, 95, 0.08);
        }

        .edu-page .access-card:nth-child(2) {
            border-top-color: #a72537;
            border-bottom-color: #a72537;
            box-shadow: 0 7px 22px rgba(32, 185, 210, 0.08);
        }

        .edu-page .access-card:nth-child(3) {
            border-top-color: #e8b900;
            border-bottom-color: #ffe58a;
            box-shadow: 0 7px 22px rgba(232, 185, 0, 0.08);
        }

        .edu-page .access-card:hover {
            border-left-color: transparent;
            border-right-color: transparent;
            box-shadow: 0 12px 28px rgba(0, 150, 95, 0.13);
        }

        @media (prefers-reduced-motion: reduce) {
            .edu-page .access-card {
                transition: none !important;
            }
        }

        /* =====================================================
        PENYESUAIAN UKURAN FONT EDUKASI KONSULTAN
        MENYESUAIKAN EDUKASI NASABAH
        ===================================================== */

        /* JUDUL DAN DESKRIPSI BANNER */

        .edu-page .edu-hero .hero-title {
            font-size: 42px !important;
            font-weight: 800 !important;
            line-height: 1.1 !important;
            letter-spacing: -0.7px;
        }

        .edu-page .edu-hero .hero-description {
        font-size: 15px !important;
        line-height: 1.6 !important;
       }

       /* LABEL BANNER */
       .edu-page .edu-hero .hero-label {
        font-size: 11px !important;
       }

       /* JUDUL SECTION */
       .edu-page .section-heading h2 {
        font-size: clamp(30px, 4vw, 42px) !important;
        font-weight: 800 !important;
        line-height: 1.15;
       }

       .edu-page .section-heading p {
        font-size: 15px !important;
        line-height: 1.75 !important;
       }

       /* JUDUL CARD */
       .edu-page .access-card h3 {
        font-size: 20px !important;
        font-weight: 800 !important;
        line-height: 1.3;
       }

       /* DESKRIPSI CARD */
       .edu-page .access-card p {
        font-size: 15px !important;
        line-height: 1.7 !important;
       }

       /* TOMBOL CARD */
       .edu-page .access-btn {
        font-size: 13px !important;
       }

       /* TABLET */
       @media (max-width: 768px) {
        .edu-page .edu-hero .hero-title {
        font-size: 32px !important;
       }

       .edu-page .edu-hero .hero-description {
        font-size: 13px !important;
       }

       .edu-page .section-heading h2 {
        font-size: 28px !important;
       }
    }
        /* HP */
        @media (max-width: 480px) {
        .edu-page .edu-hero .hero-title {
        font-size: 27px !important;
       }

       .edu-page .edu-hero .hero-description {
        font-size: 12px !important;
       }

       .edu-page .section-heading h2 {
        font-size: 24px !important;
       }

        .edu-page .access-card h3 {
        font-size: 17px !important;
       }

       .edu-page .access-card p {
        font-size: 12px !important;
       }
    }



    /* =====================================================
       HERO MOBILE: SAMAKAN UKURAN DENGAN EDUKASI NASABAH
       Font tetap proporsional dan card mengikuti isi konten.
    ===================================================== */
    @media (max-width: 768px) {
        .edu-page .edu-hero {
            width: 100% !important;
            min-height: 190px !important;
            height: auto !important;
            max-height: none !important;
            padding: 28px 25px !important;
            margin-bottom: 28px !important;
            box-sizing: border-box !important;
            border-radius: 20px !important;
            align-items: center !important;
        }

        .edu-page .edu-hero .hero-content {
            width: 100% !important;
            min-height: 0 !important;
            height: auto !important;
            align-items: flex-start !important;
        }

        .edu-page .edu-hero .hero-text {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
        }

        .edu-page .edu-hero .hero-label {
            margin-bottom: 10px !important;
            padding: 5px 12px !important;
            font-size: 12px !important;
            line-height: 1.4 !important;
        }

        .edu-page .edu-hero .hero-label i {
            font-size: 13px !important;
        }

        .edu-page .edu-hero .hero-title {
            margin: 0 0 8px !important;
            font-size: 30px !important;
            line-height: 1.1 !important;
            letter-spacing: normal !important;
        }

        .edu-page .edu-hero .hero-description {
            max-width: 100% !important;
            font-size: 15px !important;
            line-height: 1.6 !important;
        }
    }

    @media (max-width: 480px) {
        .edu-page .edu-hero {
            min-height: 190px !important;
            padding: 28px 25px !important;
            border-radius: 20px !important;
        }

        .edu-page .edu-hero .hero-title {
            font-size: 30px !important;
        }

        .edu-page .edu-hero .hero-description {
            font-size: 15px !important;
        }
    }

</style>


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

    <section class="edu-hero">

        <div class="hero-content">

            <div class="hero-text">

                <div class="hero-label">

                    <i class="bi bi-mortarboard-fill"></i>

                    PUSAT PEMBELAJARAN

                </div>


                <h1 class="hero-title">

                    Edukasi Konsultan

                </h1>


                <p class="hero-description">

                    Ruang pembelajaran untuk membantu konsultan meningkatkan
                    kemampuan komunikasi, analisis pasar, serta memahami etika
                    dan kepatuhan dalam menjalankan aktivitas profesional.

                </p>

            </div>

        </div>

    </section>



    {{-- =====================================================
         AKSES KONSULTAN
    ====================================================== --}}

    <section>

        <div class="section-heading">

            <div class="section-marker"></div>


            <h2>

                Akses Konsultan

            </h2>


            <p>

                Akses sistem pendukung aktivitas dan pelaporan konsultan.

            </p>

        </div>



        <div class="access-grid">


            {{-- =================================================
                 INPUT APPOINTMENT
            ================================================== --}}

            <div class="access-card">

                <div class="access-icon">

                    <img
                        src="{{ asset('images/appointment-login.png') }}"
                        alt="Appointment Login"
                    >

                </div>


                <div class="access-card-content">

                    <h3>
                        Report Appointment
                    </h3>


                    <p>
                        Gunakan sistem appointment untuk melakukan pengajuan
                        kebutuhan mobil kantor dalam aktivitas konsultan.
                    </p>


                    <a
                        href="https://www.rf-berjangkasemarang.com/login"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="access-btn"
                    >

                        Buka Sistem

                        <i class="bi bi-arrow-up-right"></i>

                    </a>

                </div>

            </div>



            {{-- =================================================
                 REPORT KINERJA
            ================================================== --}}

            <div class="access-card">

                <div class="access-icon">

                    <img
                        src="{{ asset('images/performance-login.png') }}"
                        alt="Daily Report Performance Login"
                    >

                </div>


                <div class="access-card-content">

                    <h3>
                        Daily Report Performance
                    </h3>


                    <p>
                        Gunakan sistem untuk melakukan input dan pemantauan
                        laporan kinerja harian konsultan.
                    </p>


                    <a
                        href="https://performance-rfbsmg.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="access-btn"
                    >

                        Buka Sistem

                        <i class="bi bi-arrow-up-right"></i>

                    </a>

                </div>

            </div>

    </section>


</div>

@endsection
