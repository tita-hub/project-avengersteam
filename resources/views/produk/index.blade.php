@extends('layouts.app')

@section('content')

<style>

/* ============================================================
   PRODUK PAGE
   ============================================================ */

.produk-wrapper {
    font-family: 'Arial', sans-serif;
}

/* HEADER */

.produk-header {
    font-family: 'Arial', sans-serif;
    text-align: center;
    max-width: 850px;
    margin: 0 auto 45px;
    animation: fadeDown 0.8s ease;
}

.produk-header .label {
    color: #166534;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.produk-header h1 {
    margin: 0;
    font-size: 38px;
    font-weight: 900;
    color: #000000;
    line-height: 1.2;
    letter-spacing: .2px;
}

.produk-header p {
    margin: 12px auto 0;
    max-width: 720px;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.75;
    color: #000000;
    opacity: .9;
}

/* PRODUCT CONTAINER */

.produk-container {
    font-family: 'Arial', sans-serif;
    max-width: 1240px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 26px;
    align-items: stretch;
}

/* SECTION HEADING */

.produk-section-heading {
    text-align: center;
    margin-bottom: 32px;
}

.produk-lainnya-section {
    margin-top: 75px;
}

.produk-section-heading h2 {
    margin: 0;
    font-size: 28px;
    font-weight: 750;
    color: #166534;
    line-height: 1.25;
    letter-spacing: .2px;
}

.produk-section-heading h2::after {
    content: "";
    display: block;
    width: 42px;
    height: 3px;
    margin: 11px auto 0;
    border-radius: 999px;
    background: #166534;
}

/* PRODUCT CARD */

.produk-card {
    --card-bg: #ffffff;

    background: linear-gradient(145deg, #ffffff, #f9fafb);
    border: 1px solid #e5e7eb;
    border-radius: 26px;
    padding: 26px 25px 22px;
    box-shadow:
        0 12px 35px rgba(15,23,42,.07),
        0 2px 8px rgba(15,23,42,.03);

    display: flex;
    flex-direction: column;
    min-height: 0;
    height: auto;
    box-sizing: border-box;
    position: relative;
    overflow: hidden;

    transition:
        transform .45s cubic-bezier(.2,.8,.2,1),
        box-shadow .45s ease,
        border-color .35s ease;

    animation: productCardReveal .8s cubic-bezier(.2,.8,.2,1) both;
    isolation: isolate;
}

.produk-card:nth-child(1) {
    animation-delay: .08s;
}

.produk-card:nth-child(2) {
    animation-delay: .18s;
}

.produk-card:nth-child(3) {
    animation-delay: .28s;
}

/* ACCENT LINE */

.produk-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 24px;
    right: 24px;
    width: auto;
    height: 3px;
    border-radius: 0 0 10px 10px;
    background: linear-gradient(
        90deg,
        transparent,
        var(--produk-color),
        transparent
    );
    transform: scaleX(.35);
    transform-origin: center;
    opacity: .75;
    transition:
        transform .45s ease,
        opacity .45s ease;
}

.produk-card:hover {
    transform: translateY(-12px);
    border-color: #166534;
    box-shadow:
        0 24px 55px rgba(15,23,42,.12),
        0 8px 22px rgba(22,101,52,.12);
}

.produk-card:hover::before {
    transform: scaleX(1);
    opacity: 1;
}

.produk-card:hover::after {
    transform: scale(1.45);
    opacity: .09;
}

/* IMAGE AREA */

.produk-image-wrapper {
    width: 100% !important;
    aspect-ratio: 1.45 / 1 !important;
    height: auto !important;
    margin: 4px auto 22px;
    padding: 0;
    border-radius: 14px;
    background: #f9fafb;
    display: block;
    position: relative;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    box-shadow: 0 8px 22px rgba(15, 23, 42, .08);
    transform: none !important;
}

.produk-image-wrapper::before,
.produk-image-wrapper::after {
    display: none !important;
    content: none !important;
}

.produk-image-wrapper > img:not(.produk-currency-badge) {
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: 100%;
    max-height: 100%;
    object-fit: contain !important;
    object-position: center;
    border-radius: 0 !important;
    clip-path: none !important;
    transform: none !important;
    transition: none !important;
    filter: none !important;
}

.produk-image-wrapper .produk-currency-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 65px !important;
    height: auto !important;
    object-fit: contain !important;
    border-radius: 0 !important;
    z-index: 5;
    transform: none !important;
}

.produk-card:hover .produk-image-wrapper,
.produk-card:hover .produk-image-wrapper img {
    transform: none !important;
    filter: none !important;
}

/* CATEGORY */

.produk-category {
    text-align: center;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
    color: #166534;
    margin-bottom: 7px;
    min-height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-transform: uppercase;
}

/* TITLE */

.produk-card h2 {
    font-family: 'Arial', sans-serif;
    color: #171717;
    text-align: center;
    font-size: 29px;
    line-height: 1.25;
    margin: 0 0 11px;
    min-height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    letter-spacing: -.3px;
    transition:
        color .3s ease,
        transform .35s ease;
}

.produk-card:hover h2 {
    color: #166534;
    transform: translateY(-2px);
}

/* DECORATION LINE */

.produk-line {
    width: 42px;
    height: 3px;
    border-radius: 20px;
    background: #166534;
    margin: 0 auto 20px;
    flex-shrink: 0;
    box-shadow: 0 3px 10px rgba(22,101,52,.18);
    transition:
        width .4s cubic-bezier(.2,.8,.2,1),
        box-shadow .4s ease;
}

.produk-card:hover .produk-line {
    width: 78px;
    box-shadow: 0 5px 16px rgba(22,101,52,.25);
}

/* DESCRIPTION */

.produk-description {
    color: #737373;
    text-align: center;
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
    height: 122px;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    flex-shrink: 0;
}

/* PRODUCT INFO */

.produk-info {
    margin-top: 4px;
    padding: 15px 17px;
    border-radius: 15px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-left: 3px solid #166534;
    color: #737373;
    font-size: 13px;
    line-height: 1.7;
    min-height: 100px;
    box-sizing: border-box;
    flex-shrink: 0;
    transition:
        transform .35s ease,
        box-shadow .35s ease,
        background .35s ease;
}

.produk-card:hover .produk-info {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(15,23,42,.06);
    background: #ffffff;
}

.produk-info strong {
    color: #171717;
    display: inline-block;
    margin-bottom: 2px;
    font-size: 13px;
}

/* BUTTON */

.btn-detail {
    width: 100%;
    height: 50px;
    border-radius: 13px;
    border: 1px solid #166534;
    background: #ffffff;
    color: #166534;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: .15px;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition:
        color .35s ease,
        transform .25s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}

.btn-detail::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 0;
    height: 100%;
    background: #166534;
    transition: width .4s cubic-bezier(.2,.8,.2,1);
    z-index: 0;
}

.btn-detail::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -80%;
    width: 45%;
    height: 200%;
    background: rgba(255,255,255,.22);
    transform: rotate(20deg);
    transition: left .65s ease;
    z-index: 1;
}

.btn-detail:hover::before {
    width: 100%;
}

.btn-detail:hover::after {
    left: 125%;
}

.btn-detail:hover {
    color: #ffffff;
    border-color: #166534;
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(22,101,52,.18);
}

.btn-detail:active {
    transform: translateY(-1px) scale(.99);
}

.btn-detail span {
    position: relative;
    z-index: 2;
}

/* SCROLL REVEAL */

@keyframes productCardReveal {
    0% {
        opacity: 0;
        transform: translateY(45px) scale(.97);
    }

    65% {
        opacity: 1;
    }

    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* RESPONSIVE */

@media (max-width: 1050px) {
    .produk-container {
        grid-template-columns: 1fr;
        max-width: 560px;
        gap: 24px;
    }

    .produk-card {
        min-height: auto;
    }
}

@media (max-width: 650px) {
    .produk-container {
        gap: 20px;
    }

    .produk-card {
        border-radius: 22px;
        padding: 23px 20px 20px;
    }

    .produk-image-wrapper {
        aspect-ratio: 1.45 / 1 !important;
    }

    .produk-card h2 {
        font-size: 26px;
    }

    .produk-description {
        height: auto;
        min-height: 105px;
    }

    .produk-info {
        min-height: 96px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .produk-card,
    .produk-card *,
    .produk-card::before,
    .produk-card::after {
        animation: none !important;
        transition: none !important;
    }
}

/* ============================================================
   MODAL
   ============================================================ */

.produk-modal {
    font-family: 'Arial', sans-serif;
    position: fixed;
    inset: 0;
    background: rgba(10, 20, 35, 0.55);
    backdrop-filter: blur(5px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 25px;
    z-index: 9999;
    opacity: 0;
}

.produk-modal.active {
    display: flex;
    animation: modalBackground 0.3s ease forwards;
}

/* MODAL BOX */

.produk-modal-box {
    font-family: 'Arial', sans-serif;
    width: min(900px, 100%);
    max-height: 90vh;
    overflow-y: auto;
    background: #ffffff;
    border-radius: 22px;
    box-shadow: 0 25px 70px rgba(0,0,0,0.25);
    position: relative;
    transform: scale(0.85);
    opacity: 0;
    animation: modalOpen 0.35s ease forwards;
}

/* MODAL HEADER */

.modal-header {
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 30px;
    border-bottom: 1px solid #e5e7eb;
}

.modal-image {
    width: 125px;
    height: 125px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 8px 25px rgba(0,0,0,0.10);
    flex-shrink: 0;
}

.modal-title {
    flex: 1;
}

.modal-title small {
    display: block;
    color: #166534;
    font-weight: bold;
    margin-bottom: 7px;
    text-transform: uppercase;
}

.modal-title h2 {
    font-family: 'Arial', sans-serif;
    margin: 0;
    color: #171717;
    font-size: 32px;
}

/* CLOSE BUTTON */

.modal-close {
    position: sticky;
    top: 18px;
    margin-left: auto;
    margin-right: 20px;
    margin-bottom: -38px;
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 50%;
    background: #f3f4f6;
    color: #171717;
    font-size: 23px;
    cursor: pointer;
    transition:
        background 0.25s ease,
        transform 0.25s ease;
    z-index: 20;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-close:hover {
    background: #e5e7eb;
    transform: rotate(90deg);
}

/* MODAL CONTENT */

.modal-content {
    padding: 30px;
}

.modal-content h3 {
    color: #171717;
    font-family: 'Arial', sans-serif;
    margin-top: 0;
    margin-bottom: 20px;
}

/* INFORMATION TABLE */

.informasi-produk {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 25px;
}

.info-label,
.info-value {
    padding: 13px 16px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
}

.info-label {
    background: #f9fafb;
    font-weight: bold;
    color: #737373;
}

.info-value {
    color: #171717;
    background: #ffffff;
}

/* RISK BOX */

.produk-detail-note + .risk-box {
    margin-top: 18px !important;
}

.risk-box {
    padding: 18px 20px;
    background: #f9fafb;
    border: 1px solid #d1d5db;
    border-radius: 13px;
    color: #737373;
    font-size: 14px;
    line-height: 1.7;
}

.risk-box strong {
    display: block;
    margin-bottom: 5px;
    color: #171717;
}

/* ANIMATION */

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-25px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes cardAppear {
    from {
        opacity: 0;
        transform: translateY(35px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes modalBackground {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

@keyframes modalOpen {
    from {
        opacity: 0;
        transform: scale(0.85) translateY(20px);
    }

    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

/* RESPONSIVE MODAL */

@media (max-width: 1050px) {
    .produk-container {
        grid-template-columns: 1fr;
        max-width: 550px;
    }
}

@media (max-width: 650px) {
    .produk-wrapper {
        padding: 30px 20px 50px;
    }

    .produk-header h1 {
        font-size: 32px;
    }

    .produk-header p {
        font-size: 15px;
    }

    .produk-card {
        min-height: auto;
        padding: 25px;
    }

    .produk-description {
        height: auto;
        min-height: 100px;
    }

    .produk-info {
        height: auto;
        min-height: 100px;
    }

    .modal-header {
        flex-direction: column;
        text-align: center;
        padding: 35px 25px 25px;
    }

    .modal-title h2 {
        font-size: 27px;
    }

    .informasi-produk {
        grid-template-columns: 1fr;
    }
}

/* BODY LOCK */

body.modal-open {
    overflow: hidden;
}

/* ============================================================
   DETAIL PRODUK - GOLD / NIKKEI / AUD
   ============================================================ */

.produk-detail-modern {
    padding: 0 30px 35px;
}

.produk-detail-hero {
    text-align: center;
    padding: 10px 0 25px;
}

.produk-detail-hero img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    display: block;
    margin: 0 auto 22px;
    border: 8px solid #ffffff;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.produk-detail-hero .detail-label {
    display: inline-block;
    padding: 6px 13px;
    border-radius: 999px;
    background: #f3f4f6;
    color: #166534;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.produk-detail-hero h2 {
    margin: 0;
    color: #171717;
    font-family: 'Arial', sans-serif;
    font-size: 30px;
    line-height: 1.3;
}

.produk-detail-description {
    margin: 0 0 30px;
    padding: 22px 24px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #166534;
    border-radius: 15px;
    color: #737373;
    font-size: 15px;
    line-height: 1.9;
    text-align: justify;
}

.produk-detail-description p {
    margin: 0;
}

.produk-spec-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0 0 15px;
}

.produk-spec-heading::before {
    content: "";
    width: 5px;
    height: 28px;
    border-radius: 8px;
    background: #166534;
    flex-shrink: 0;
}

.produk-spec-heading h3 {
    margin: 0 !important;
    font-size: 24px;
    color: #171717;
}

.produk-table-title {
    margin: 0 0 12px;
    color: #171717;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.6;
}

.produk-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5e7eb;
    border-radius: 15px;
    box-shadow: 0 8px 22px rgba(15,23,42,0.05);
    margin-bottom: 18px;
    -webkit-overflow-scrolling: touch;
}

.produk-detail-table {
    width: 100%;
    min-width: 720px;
    border-collapse: collapse;
    background: #ffffff;
    font-size: 13px;
}

.produk-detail-table th,
.produk-detail-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
    line-height: 1.55;
}

.produk-detail-table thead th {
    background: #166534;
    color: #ffffff;
    font-weight: 800;
    text-align: center;
    white-space: nowrap;
}

.produk-detail-table thead th:first-child {
    text-align: left;
    width: 34%;
}

.produk-detail-table tbody td:first-child {
    color: #171717;
    font-weight: 700;
    background: #f9fafb;
}

.produk-detail-table tbody td:not(:first-child) {
    color: #737373;
}

.produk-detail-table tbody tr:last-child td {
    border-bottom: none;
}

.produk-detail-table tbody tr:hover td {
    background: #f0fdf4;
}

.produk-detail-table .group-row td {
    padding-top: 8px;
    padding-bottom: 8px;
    background: #f3f4f6;
    color: #737373;
    font-weight: 700;
    text-align: center;
}

.produk-detail-note {
    margin-top: 18px;
    padding: 15px 18px;
    border-radius: 12px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    color: #737373;
    font-size: 13px;
    line-height: 1.7;
}

.produk-detail-note strong {
    color: #171717;
}

.produk-risk-modern {
    margin-top: 18px;
}

/* RESPONSIVE DETAIL */

@media (max-width: 650px) {
    .produk-detail-modern {
        padding: 0 20px 28px;
    }

    .produk-detail-hero img {
        width: 125px;
        height: 125px;
    }

    .produk-detail-hero h2 {
        font-size: 25px;
    }

    .produk-detail-description {
        padding: 18px;
        font-size: 14px;
        line-height: 1.8;
    }

    .produk-spec-heading h3 {
        font-size: 21px;
    }

    .produk-detail-table {
        min-width: 680px;
        font-size: 12px;
    }

    .produk-detail-table th,
    .produk-detail-table td {
        padding: 10px 11px;
    }
}

/* SAMAKAN WARNA AKSEN SEMUA KARTU PRODUK */

.produk-card {
    --produk-color: #166534 !important;
}

.produk-card::before {
    display: none !important;
}

/* ============================================================
   DETAIL PRODUK - DESAIN SERAGAM SEMUA MODAL
   ============================================================ */

.produk-modal-box {
    --produk-color: #166534;
    background: #ffffff;
    color: #171717;
}

/* KONTEN */

.produk-detail-modern {
    padding: 0 30px 35px;
    font-family: Arial, sans-serif;
}

/* HEADER */

.produk-detail-hero {
    text-align: center;
    padding: 10px 0 25px;
}

.produk-detail-hero img {
    display: block;
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    margin: 0 auto 22px;
    border: 8px solid #ffffff;
    box-shadow: 0 12px 30px rgba(0,0,0,.10);
}

/* LABEL KATEGORI */

.produk-detail-hero .detail-label {
    display: inline-block;
    padding: 6px 13px;
    border-radius: 999px;
    background: #f0fdf4;
    color: #166534;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

/* JUDUL */

.produk-detail-hero h2 {
    margin: 0;
    color: #171717;
    font-family: Arial, sans-serif;
    font-size: 30px;
    line-height: 1.3;
    font-weight: 750;
}

/* KODE INSTRUMEN */

.produk-kode {
    display: block;
    margin-top: 6px;
    color: #737373;
    font-size: 15px;
    font-weight: 700;
}

/* DESKRIPSI */

.produk-detail-description {
    margin: 0 0 30px;
    padding: 22px 24px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #166534;
    border-radius: 15px;
    color: #737373;
    font-size: 15px;
    line-height: 1.9;
    text-align: justify;
}

/* JUDUL SPESIFIKASI */

.produk-spec-heading {
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0 0 15px;
}

.produk-spec-heading::before {
    content: "";
    width: 5px;
    height: 28px;
    border-radius: 8px;
    background: #166534;
    flex-shrink: 0;
}

.produk-spec-heading h3 {
    margin: 0 !important;
    font-size: 24px;
    color: #171717;
}

/* JUDUL TABEL */

.produk-table-title {
    margin: 0 0 12px;
    color: #171717;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.6;
}

/* PEMBUNGKUS TABEL */

.produk-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5e7eb;
    border-radius: 15px;
    box-shadow: 0 8px 22px rgba(15,23,42,.05);
    margin-bottom: 18px;
    -webkit-overflow-scrolling: touch;
}

/* TABEL */

.produk-detail-table {
    width: 100%;
    min-width: 680px;
    border-collapse: collapse;
    background: #ffffff;
    font-size: 13px;
}

.produk-detail-table th,
.produk-detail-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
    line-height: 1.55;
}

.produk-detail-table thead th {
    background: #166534;
    color: #ffffff;
    font-weight: 800;
    text-align: center;
}

.produk-detail-table tbody td:first-child {
    color: #171717;
    font-weight: 700;
    background: #f9fafb;
}

.produk-detail-table tbody td:not(:first-child) {
    color: #737373;
}

.produk-detail-table tbody tr:last-child td {
    border-bottom: none;
}

.produk-detail-table tbody tr:hover td {
    background: #f0fdf4;
}

/* BARIS PEMISAH */

.produk-detail-table .group-row td,
.produk-detail-table .table-separator td {
    background: #f3f4f6;
    color: #737373;
    font-weight: 700;
    text-align: center;
}

/* CATATAN */

.produk-detail-note {
    margin-top: 18px;
    padding: 15px 18px;
    border-radius: 12px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    color: #737373;
    font-size: 13px;
    line-height: 1.7;
}

.produk-detail-note strong {
    color: #171717;
}

/* RISIKO */

.risk-box {
    margin-top: 18px;
    padding: 18px 20px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    color: #737373;
    font-size: 14px;
    line-height: 1.7;
}

.risk-box strong {
    display: block;
    margin-bottom: 5px;
    color: #171717;
}

/* RESPONSIVE */

@media (max-width: 650px) {
    .produk-detail-modern {
        padding: 0 20px 28px;
    }

    .produk-detail-hero img {
        width: 125px;
        height: 125px;
    }

    .produk-detail-hero h2 {
        font-size: 25px;
    }

    .produk-detail-description {
        padding: 18px;
        font-size: 14px;
    }

    .produk-spec-heading h3 {
        font-size: 21px;
    }

    .produk-detail-table {
        min-width: 680px;
        font-size: 12px;
    }

    .produk-detail-table th,
    .produk-detail-table td {
        padding: 10px 11px;
    }
}

.produk-detail-modern .detail-label {
    display: inline-block !important;
    padding: 6px 13px !important;
    border-radius: 999px !important;
    background: #f0fdf4 !important;
    color: #166534 !important;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

/* ============================================================
   GREEN HEADER - PRODUK PERDAGANGAN
   ============================================================ */

.produk-header {
    position: relative;
    width: 100%;
    max-width: none;
    margin: 0 auto 65px;
    padding: 42px 35px;
    box-sizing: border-box;

    background: #166534;
    border-radius: 16px;

    box-shadow: 0 8px 22px rgba(23, 107, 69, 0.12);
}

/* Bingkai luar */
.produk-header::before {
    content: "";
    position: absolute;
    inset: 0;
    border: 1.5px solid #166534;
    border-radius: 16px;
    pointer-events: none;
}

/* Judul putih */
.produk-header h1,
.produk-header h2,
.produk-header .title {
    color: #ffffff !important;
}

/* Deskripsi putih */
.produk-header p {
    color: rgba(255, 255, 255, 0.9) !important;
}


/* Mengatur jarak setelah header produk */
.produk-header {
    margin-bottom: 35px !important;
}

/* Mengatur jarak judul Instrumen Unggulan */
.produk-section-title {
    margin-top: 0 !important;
    padding-top: 0 !important;
}


</style>

<div class="produk-wrapper">


    {{-- ========================================================
         HEADER
    ========================================================= --}}
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Produk'],
    ]" />

    <div class="produk-header">

        <h1>
            Produk Perdagangan
        </h1>

        <p>
            RFB Semarang menyediakan berbagai pilihan produk perdagangan berjangka melalui Bursa Berjangka Jakarta (BBJ). Kenali karakteristik setiap produk untuk memahami peluang dan risiko sebelum melakukan transaksi.
        </p>

    </div>


    {{-- ========================================================
         PRODUK UNGGULAN
    ========================================================= --}}

    <div class="produk-section produk-unggulan-section">

        <div class="produk-section-heading">
            <h2>Instrumen Unggulan</h2>
        </div>

        <div class="produk-container">


            {{-- ====================================================
                 EMAS
            ===================================================== --}}

            <div
                class="produk-card"
                style="--produk-color: #8d2634;"
            >

                <div class="produk-image-wrapper">

                    <img
                        src="{{ asset('images/produk/emas.png') }}"
                        alt="Emas Gold"
                    >

                </div>


                <div class="produk-category">
                    KOMODITAS
                </div>


                <h2>
                    Emas (Gold)
                </h2>


                <div class="produk-line"></div>


                <p class="produk-description">
                    Produk perdagangan berjangka dengan
                    emas sebagai aset dasar yang dapat
                    diperdagangkan melalui Bursa Berjangka
                    Jakarta (BBJ).
                </p>


                <div class="produk-button">

                    <button
                        class="btn-detail"
                        onclick="bukaProduk('modalEmas')"
                    >

                        <span>
                            Lihat Detail &nbsp; →
                        </span>

                    </button>

                </div>

            </div>


<div class="produk-modal" id="modalEmas" onclick="tutupJikaBackground(event)">
    <div class="produk-modal-box">

        <button class="modal-close" onclick="tutupProduk()">
            &times;
        </button>

        <div class="produk-detail-modern">

            <!-- HEADER PRODUK -->
            <div class="produk-detail-hero">

                <img
                    src="{{ asset('images/produk/emas.png') }}"
                    alt="Emas Gold"
                >

                <span class="detail-label">KOMODITAS</span>

                <h2>Emas (Gold)</h2>

            </div>


            <!-- DESKRIPSI PRODUK -->
            <div class="produk-detail-description">

                <p>
                    Produk Derivatif Emas Loco London merupakan instrumen
                    perdagangan berbasis harga emas internasional yang mengacu
                    pada pasar London, pusat perdagangan emas fisik terbesar
                    di dunia. Sebagai acuan global, harga emas Loco London
                    mencerminkan dinamika pasar internasional sehingga
                    menawarkan transparansi harga dan likuiditas yang sangat
                    tinggi. Instrumen ini memberikan kesempatan bagi investor
                    untuk memanfaatkan pergerakan harga emas global tanpa
                    harus melakukan kepemilikan fisik. Dengan volatilitas yang
                    menarik dan pergerakan harga yang dipengaruhi oleh berbagai
                    faktor makroekonomi dunia, Produk Derivatif Emas Loco
                    London menjadi pilihan populer bagi pelaku pasar yang
                    memburu peluang capital gain maupun yang membutuhkan
                    sarana lindung nilai (hedging) terhadap risiko fluktuasi
                    harga emas. Didukung oleh standar internasional dan
                    kemudahan akses melalui platform trading, produk ini
                    memungkinkan investor berpartisipasi langsung dalam pasar
                    emas global secara efisien, fleksibel, dan terstruktur.
                    Produk Derivatif Emas Loco London menjadi salah satu
                    instrumen unggulan bagi mereka yang ingin memanfaatkan
                    potensi pasar emas dunia dengan tingkat likuiditas yang
                    kuat dan peluang yang luas.
                </p>

            </div>


            <!-- SPESIFIKASI PRODUK -->
            <div class="produk-spec-heading">
                <h3>Spesifikasi Produk</h3>
            </div>


            <!-- JUDUL TABEL -->
            <div class="produk-table-title">
                Tabel Spesifikasi Kontrak Gulir Harian Emas Loco London
                (XUL10 &amp; XULF)
            </div>


            <!-- TABEL SPESIFIKASI -->
            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>
                        <tr>
                            <th>Items</th>
                            <th>Remarks</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Kode Kontrak</td>
                            <td>XUL10</td>
                            <td>XULF</td>
                        </tr>

                        <tr>
                            <td>Kurs</td>
                            <td>Tetap (USD 1 = IDR 10,000)</td>
                            <td>Mengambang (USD)</td>
                        </tr>

                        <tr>
                            <td>Satuan Kontrak</td>
                            <td>100 Troy Ons</td>
                            <td>100 Troy Ons</td>
                        </tr>

                        <tr>
                            <td>Jam Perdagangan</td>
                            <td>Senin - Jum'at</td>
                            <td>Senin - Jum'at</td>
                        </tr>

                        <tr>
                            <td></td>
                            <td>Summer : 06:00 – 03:30 WIB</td>
                            <td>Summer : 06:00 – 03:30 WIB</td>
                        </tr>

                        <tr>
                            <td></td>
                            <td>Winter : 06:00 – 04:30 WIB</td>
                            <td>Winter : 06:00 – 04:30 WIB</td>
                        </tr>

                        <tr class="table-separator">
                            <td>.</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Margin untuk Transaksi Harian</td>
                            <td>IDR 10,000,000 / lot</td>
                            <td>USD 1,000 / lot</td>
                        </tr>

                        <tr>
                            <td>Margin untuk Transaksi Menginap</td>
                            <td>IDR 30,000,000 / lot</td>
                            <td>USD 3,000 / lot</td>
                        </tr>

                        <tr>
                            <td>Komisi</td>
                            <td>IDR 150,000 / lot / sisi</td>
                            <td>USD 15 / lot / sisi</td>
                        </tr>

                        <tr>
                            <td>Biaya Menginap untuk Jual / Beli</td>
                            <td>IDR 50,000 / lot / malam</td>
                            <td>USD 5 / lot / malam</td>
                        </tr>

                        <tr>
                            <td>PPN*</td>
                            <td>11 % dari Komisi dan Biaya Menginap untuk Jual/Beli</td>
                            <td>11 % dari Komisi dan Biaya Menginap untuk Jual/Beli</td>
                        </tr>

                        <tr>
                            <td>Maintenance Margin</td>
                            <td>70% dari Kebutuhan Margin</td>
                            <td>70% dari Kebutuhan Margin</td>
                        </tr>

                        <tr>
                            <td>Auto Liquidasi</td>
                            <td>30% dari Kebutuhan Margin</td>
                            <td>30% dari Kebutuhan Margin</td>
                        </tr>

                        <tr class="table-separator">
                            <td>.</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Sumber Harga</td>
                            <td>Telequote</td>
                            <td>Telequote</td>
                        </tr>

                        <tr>
                            <td>Harga Acuan</td>
                            <td>Last Trade</td>
                            <td>Last Trade</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Minimum</td>
                            <td>USD 0.40 / troy ons / sisi</td>
                            <td>USD 0.40 / troy ons / sisi</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Maximum</td>
                            <td>USD 1.00 / troy ons / sisi</td>
                            <td>USD 1.00 / troy ons / sisi</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Hectic</td>
                            <td>Based on market</td>
                            <td>Based on market</td>
                        </tr>

                        <tr>
                            <td>Pergerakan Harga Minimum</td>
                            <td>USD 0.01 / troy ons</td>
                            <td>USD 0.01 / troy ons</td>
                        </tr>

                        <tr>
                            <td>Rentang Harga untuk Limit dan Stop Order</td>
                            <td>USD 6 - USD 20</td>
                            <td>USD 6 - USD 20</td>
                        </tr>

                        <tr>
                            <td>Rentang Harga Hectic untuk Limit dan Stop Order</td>
                            <td>Berdasarkan harga pasar</td>
                            <td>Berdasarkan harga pasar</td>
                        </tr>

                        <tr>
                            <td>Penyelesaian</td>
                            <td>Cash Settlement</td>
                            <td>Cash Settlement</td>
                        </tr>

                        <tr class="table-separator">
                            <td>.</td>
                            <td></td>
                            <td></td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- CATATAN -->
            <div class="produk-detail-note">

                <strong>* Catatan:</strong>

                Perubahan biaya PPN menjadi 11%
                (Efektif Pertanggal 01 April 2022)

            </div>


            <!-- CATATAN RISIKO -->
            <div class="risk-box">

                <strong>⚠️ Catatan Risiko</strong>

                <p>
                    Perdagangan berjangka memiliki risiko dan dapat menyebabkan
                    kerugian. Pastikan memahami karakteristik dan risiko produk
                    sebelum melakukan transaksi.
                </p>

            </div>

        </div>

    </div>
</div>


            {{-- ====================================================
                 NIKKEI
            ===================================================== --}}

            <div
                class="produk-card"
                style="--produk-color: #8d2634;"
            >

                <div class="produk-image-wrapper">

                    <img
                        src="{{ asset('images/produk/nikkei.png') }}"
                        alt="Nikkei 225"
                    >

                </div>


                <div class="produk-category">
                    INDEKS SAHAM
                </div>


                <h2>
                    Nikkei 225
                </h2>


                <div class="produk-line"></div>


                <p class="produk-description">
                    Indeks saham utama Jepang yang mencerminkan
                    pergerakan pasar saham Jepang dan menjadi
                    indikator penting dalam melihat kondisi
                    pasar saham.
                </p>


                <div class="produk-button">

                    <button
                        class="btn-detail"
                        onclick="bukaProduk('modalNikkei')"
                    >

                        <span>
                            Lihat Detail &nbsp; →
                        </span>

                    </button>

                </div>

            </div>


            {{-- ====================================================
                 AUD/USD
            ===================================================== --}}

            <div
                class="produk-card"
                style="--produk-color: #8d2634;"
            >

                <div class="produk-image-wrapper">

                    <img
                        src="{{ asset('images/produk/forex.png') }}"
                        alt="AUD USD"
                    >

                </div>


                <div class="produk-category">
                    FOREX
                </div>


                <h2>
                    AUD/USD
                </h2>


                <div class="produk-line"></div>


                <p class="produk-description">
                    Pasangan mata uang populer dengan
                    aktivitas perdagangan dan likuiditas
                    yang tinggi serta banyak digunakan dalam
                    perdagangan valuta asing di pasar global.
                </p>


                <div class="produk-button">

                    <button
                        class="btn-detail"
                        onclick="bukaProduk('modalAud')"
                    >

                        <span>
                            Lihat Detail &nbsp; →
                        </span>

                    </button>

                </div>

            </div>


        </div>

    </div>



    {{-- ========================================================
         PRODUK LAINNYA
    ========================================================= --}}

    <div class="produk-section produk-lainnya-section">

        <div class="produk-section-heading">

            <h2>
                Instrumen Perdagangan Lainnya
            </h2>

        </div>




        <div class="produk-container">

            {{-- ============================================================
     HANGSENG
============================================================= --}}

<div
    class="produk-card"
    style="--produk-color: #8d2634;"
>

    <div class="produk-image-wrapper">

        <img
            src="{{ asset('images/produk/hangseng.png') }}"
            alt="Hang Seng"
        >

    </div>


    <div class="produk-category">

        INDEKS SAHAM

    </div>


    <h2>

        Hangseng

    </h2>


    <div class="produk-line"></div>


    <p class="produk-description">

        Produk derivatif berbasis pergerakan Indeks Hang Seng,
        indeks saham utama Hong Kong yang merefleksikan kinerja
        perusahaan-perusahaan besar di kawasan Asia Pasifik.

    </p>


    <div class="produk-button">

        <button
            class="btn-detail"
            onclick="bukaProduk('modalHangseng')"
        >

            <span>

                Lihat Detail &nbsp; →

            </span>

        </button>

    </div>

</div>

{{-- ============================================================
     MODAL HANGSENG
============================================================= --}}

<div
    id="modalHangseng"
    class="produk-modal"
    onclick="tutupJikaBackground(event)"
>

    <div
        class="produk-modal-box"
        style="--produk-color: #8d2634;"
    >

        <button
            class="modal-close"
            onclick="tutupProduk()"
        >

            ×

        </button>


        <div class="produk-detail-modern">

            <div class="produk-detail-hero">

                <img
                    src="{{ asset('images/produk/hangseng.png') }}"
                    alt="Hang Seng"
                >

                <span class="detail-label">
                    Indeks Saham
                </span>

                <h2>
                    HKK50_BBJ & HKK5U_BBJ
                </h2>

            </div>


            <p class="produk-detail-description">

                Produk Derivatif Indeks Hang Seng merupakan instrumen
                perdagangan berbasis pergerakan Indeks Hang Seng,
                indeks saham utama di Hong Kong yang merefleksikan
                kinerja perusahaan-perusahaan besar di kawasan Asia
                Pasifik. Sebagai salah satu barometer ekonomi regional,
                Indeks Hang Seng dikenal memiliki likuiditas tinggi
                dan dinamika harga yang menarik bagi pelaku pasar global.
                Melalui instrumen derivatif ini, investor dapat
                memanfaatkan fluktuasi indeks tanpa perlu memiliki
                saham fisik dari perusahaan-perusahaan yang tergabung
                di dalamnya. Pergerakan harga yang dipengaruhi oleh
                sentimen pasar, kondisi ekonomi Asia, serta perkembangan
                global memberikan peluang strategis untuk meraih capital
                gain maupun untuk melakukan lindung nilai (hedging)
                terhadap risiko portofolio. Dengan akses yang efisien
                melalui platform trading, Produk Derivatif Indeks Hang
                Seng membuka jalan bagi investor untuk berpartisipasi
                langsung dalam pasar saham Asia yang cepat bergerak,
                transparan, dan penuh potensi. Instrumen ini menjadi
                pilihan menarik bagi mereka yang ingin memanfaatkan
                peluang dari dinamika ekonomi Hong Kong dan kawasan
                Asia secara keseluruhan.

            </p>


            <div class="produk-spec-heading">

                <h3>
                    Spesifikasi Produk
                </h3>

            </div>


            <div class="produk-table-title">

                Tabel Spesifikasi Kontrak Gulir Berkala Indeks Saham Hong Kong
                (HKK50_BBJ & HKK5U_BBJ)

            </div>

            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>

                        <tr>

                            <th>
                                Items
                            </th>

                            <th>
                                Remarks
                            </th>

                            <th>
                                HKK5U_BBJ
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                <strong>Kode Perdagangan</strong>
                            </td>

                            <td>
                                HKK50_BBJ
                            </td>

                            <td>
                                HKK5U_BBJ
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>Kurs</strong>
                            </td>

                            <td>
                                Fixed (USD 1 = IDR 10,000)
                            </td>

                            <td>
                                Mengambang (USD)
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>Ukuran Kontrak</strong>
                            </td>

                            <td>
                                IDR 50,000 / poin
                            </td>

                            <td>
                                USD 5 / poin
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>Jam Perdagangan</strong>
                            </td>

                            <td>
                                Senin - Jum'at
                            </td>

                            <td>
                                Senin - Jum'at
                            </td>

                        </tr>


                        <tr>

                            <td>
                                Sesi Pagi
                            </td>

                            <td>
                                08:15 – 11:00 WIB
                            </td>

                            <td>
                                08:15 – 11:00 WIB
                            </td>

                        </tr>


                        <tr>

                            <td>
                                Sesi Siang
                            </td>

                            <td>
                                12:00 – 15:30 WIB
                            </td>

                            <td>
                                12:00 – 15:30 WIB
                            </td>

                        </tr>


                        <tr>

                            <td>
                                Sesi A.H.F.T
                            </td>

                            <td>
                                16:00 – 02:00 WIB*
                            </td>

                            <td>
                                16:00 – 02:00 WIB*
                            </td>

                        </tr>


                        <tr class="table-separator">

                            <td colspan="3">
                                .
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Margin untuk Transaksi Harian
                                </strong>
                            </td>

                            <td>
                                IDR 10,000,000 / lot
                            </td>

                            <td>
                                USD 1,000 / lot
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Margin untuk Transaksi Menginap
                                </strong>
                            </td>

                            <td>
                                IDR 20,000,000 / lot
                            </td>

                            <td>
                                USD 2,000 / lot
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Komisi
                                </strong>
                            </td>

                            <td>
                                IDR 150,000 / lot / sisi
                            </td>

                            <td>
                                USD 15 / lot / sisi
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Biaya Menginap untuk Beli/Jual
                                </strong>
                            </td>

                            <td>
                                IDR 30,000 / lot / malam
                            </td>

                            <td>
                                USD 3 / lot / malam
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    PPN*
                                </strong>
                            </td>

                            <td>
                                11 % dari Biaya Komisi dan Biaya Menginap
                                untuk Beli/Jual
                            </td>

                            <td>
                                11 % dari Biaya Komisi dan Biaya Menginap
                                untuk Beli/Jual
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Maintenance Margin
                                </strong>
                            </td>

                            <td>
                                70% dari Kebutuhan Margin
                            </td>

                            <td>
                                70% dari Kebutuhan Margin
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Auto Liquidasi
                                </strong>
                            </td>

                            <td>
                                30% dari Kebutuhan Margin
                            </td>

                            <td>
                                30% dari Kebutuhan Margin
                            </td>

                        </tr>


                        <tr class="table-separator">

                            <td colspan="3">
                                .
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Sumber Harga
                                </strong>
                            </td>

                            <td>
                                Winquote / Telequote
                            </td>

                            <td>
                                Winquote / Telequote
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Harga Acuan
                                </strong>
                            </td>

                            <td>
                                Last Trade
                            </td>

                            <td>
                                Last Trade
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Spread Kuotasi Harga Minimum
                                </strong>
                            </td>

                            <td>
                                8 Poin/sisi
                            </td>

                            <td>
                                8 Poin/sisi
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Spread Kuotasi Harga Hectic
                                </strong>
                            </td>

                            <td>
                                Berdasarkan Harga Pasar
                            </td>

                            <td>
                                Berdasarkan Harga Pasar
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Pergerakan Harga Minimum
                                </strong>
                            </td>

                            <td>
                                1 Poin
                            </td>

                            <td>
                                1 Poin
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Rentang Harga untuk Limit dan Stop Order
                                </strong>
                            </td>

                            <td>
                                20 – 500 Poin
                            </td>

                            <td>
                                20 – 500 Poin
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Rentang Harga Hectic untuk Limit dan Stop Order
                                </strong>
                            </td>

                            <td>
                                Berdasarkan harga pasar
                            </td>

                            <td>
                                Berdasarkan harga pasar
                            </td>

                        </tr>


                        <tr>

                            <td>
                                <strong>
                                    Penyelesaian
                                </strong>
                            </td>

                            <td>
                                Cash Settlement
                            </td>

                            <td>
                                Cash Settlement
                            </td>

                        </tr>


                        <tr class="table-separator">

                            <td colspan="3">
                                .
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="produk-detail-note">

                <strong>
                    Catatan:
                </strong>

                <br>

                * A.H.F.T = After Hours Futures Trading

                <br>

                * Efektif: 18 Juni 2019

                <br>

                * Perubahan biaya PPN menjadi 11% (Efektif Pertanggal
                01 April 2022)

            </div>


            <div class="risk-box produk-risk-modern">

                <strong>
                    ⚠️ Catatan Risiko
                </strong>

                Perdagangan indeks memiliki risiko dan dapat menyebabkan
                keuntungan maupun kerugian.

            </div>

        </div>

    </div>

</div>

{{-- Enam produk tambahan akan ditambahkan pada tahap berikutnya. --}}

<div class="produk-card" style="--produk-color: #8d2634;">
    <div class="produk-image-wrapper">
        <img
            src="{{ asset('images/produk/bco.png') }}"
            alt="Brent Crude Oil"
        >
    </div>

    <div class="produk-category">
        KOMODITAS
    </div>

    <h2>Brent Crude Oil</h2>

    <div class="produk-line"></div>

    <p class="produk-description">
        Produk derivatif berbasis harga minyak mentah Brent,
        salah satu acuan harga minyak global yang paling banyak
        digunakan di dunia.
    </p>


    <div class="produk-button">
        <button
            class="btn-detail"
            onclick="bukaProduk('modalBrent')"
        >
            <span>Lihat Detail &nbsp; →</span>
        </button>
    </div>
</div>

<!-- ============================================================
     GBP / USD
     ============================================================ -->

<div class="produk-card" style="--produk-color: #8d2634;">

    <div class="produk-image-wrapper">
        <img
            src="{{ asset('images/produk/gbp-usd.png') }}"
            alt="GBP/USD"
        >
    </div>

    <div class="produk-category">
        FOREX
    </div>

    <h2>GBP/USD</h2>

    <div class="produk-line"></div>

    <p class="produk-description">
        Pasangan mata uang antara Pound Sterling Inggris dan
        Dolar Amerika Serikat yang memiliki karakteristik
        pergerakan dinamis di pasar valuta asing global.
    </p>


    <div class="produk-button">
        <button
            class="btn-detail"
            onclick="bukaProduk('modalGbpUsd')"
        >
            <span>Lihat Detail &nbsp; →</span>
        </button>
    </div>

</div>

<!-- ============================================================
     EUR / USD
     ============================================================ -->

<div class="produk-card" style="--produk-color: #8d2634;">

    <div class="produk-image-wrapper">
        <img
            src="{{ asset('images/produk/eur-usd.png') }}"
            alt="EUR/USD"
        >
    </div>

    <div class="produk-category">
        FOREX
    </div>

    <h2>EUR/USD</h2>

    <div class="produk-line"></div>

    <p class="produk-description">
        Pasangan mata uang utama yang mempertemukan Euro dan
        Dolar Amerika Serikat dengan likuiditas tinggi serta
        dinamika pergerakan yang mengikuti kondisi ekonomi global.
    </p>


    <div class="produk-button">
        <button
            class="btn-detail"
            onclick="bukaProduk('modalEurUsd')"
        >
            <span>Lihat Detail &nbsp; →</span>
        </button>
    </div>

</div>

<!-- ============================================================
     USD / CHF
     ============================================================ -->

<div class="produk-card" style="--produk-color: #8d2634;">

    <div class="produk-image-wrapper">
        <img
            src="{{ asset('images/produk/usd-chf.png') }}"
            alt="USD/CHF"
        >
    </div>

    <div class="produk-category">
        FOREX
    </div>

    <h2>USD/CHF</h2>

    <div class="produk-line"></div>

    <p class="produk-description">
        Pasangan mata uang yang mempertemukan Dolar Amerika
        Serikat dengan Franc Swiss, dengan karakter pergerakan
        yang dipengaruhi kondisi ekonomi dan sentimen global.
    </p>



    <div class="produk-button">
        <button
            class="btn-detail"
            onclick="bukaProduk('modalUsdChf')"
        >
            <span>Lihat Detail &nbsp; →</span>
        </button>
    </div>

</div>

<!-- ============================================================
     USD / JPY
     ============================================================ -->

<div class="produk-card" style="--produk-color: #8d2634;">

    <div class="produk-image-wrapper">
        <img
            src="{{ asset('images/produk/usd-jpy.png') }}"
            alt="USD/JPY"
        >
    </div>

    <div class="produk-category">
        FOREX
    </div>

    <h2>USD/JPY</h2>

    <div class="produk-line"></div>

    <p class="produk-description">
        Pasangan mata uang yang mempertemukan Dolar Amerika
        Serikat dan Yen Jepang dengan karakter pergerakan yang
        dinamis mengikuti kondisi ekonomi dan sentimen pasar global.
    </p>


    <div class="produk-button">
        <button
            class="btn-detail"
            onclick="bukaProduk('modalUsdJpy')"
        >
            <span>Lihat Detail &nbsp; →</span>
        </button>
    </div>

</div>

<!-- ============================================================
     MODAL BRENT CRUDE OIL
     ============================================================ -->

<div
    id="modalBrent"
    class="produk-modal"
    onclick="tutupJikaBackground(event)"
>
    <div class="produk-modal-box">

        <button
            class="modal-close"
            onclick="tutupProduk()"
            aria-label="Tutup"
        >
            &times;
        </button>

        <div class="produk-detail-modern">

            <div class="produk-detail-hero">
                <img
                    src="{{ asset('images/produk/bco.png') }}"
                    alt="Brent Crude Oil"
                >

                <div>
                    <div class="detail-label">
                        KOMODITAS
                    </div>

                    <h2>Brent Crude Oil</h2>


                </div>
            </div>


            <div class="produk-detail-description">

                <p>
                    Produk Derivatif Brent Crude Oil merupakan instrumen
                    perdagangan berbasis harga minyak mentah Brent, salah
                    satu acuan harga minyak global yang paling banyak
                    digunakan di dunia. Sebagai benchmark utama di pasar
                    energi internasional, harga Brent mencerminkan kondisi
                    geopolitik, level produksi global, serta dinamika
                    permintaan dan penawaran energi dunia.
                    Instrumen derivatif ini memberikan kesempatan bagi
                    investor untuk berpartisipasi dalam pergerakan harga
                    minyak tanpa perlu memiliki aset fisiknya. Volatilitas
                    yang tinggi pada komoditas energi menjadikan Brent
                    Crude Oil sebagai pilihan menarik bagi pelaku pasar
                    yang memburu peluang capital gain maupun yang
                    membutuhkan sarana lindung nilai (hedging) dari risiko
                    fluktuasi harga minyak.
                    Dengan likuiditas kuat dan transparansi harga yang
                    mengikuti pasar global, Produk Derivatif Brent Crude
                    Oil dapat dimanfaatkan untuk strategi jangka pendek
                    maupun jangka menengah. Melalui platform trading,
                    investor dapat mengakses pasar energi internasional
                    secara efisien dan terstruktur, sekaligus merespons
                    perubahan-perubahan fundamental yang mempengaruhi
                    harga minyak dunia.
                    Produk ini menjadi salah satu instrumen unggulan bagi
                    pelaku pasar yang ingin memanfaatkan potensi besar di
                    sektor energi global yang terus bergerak cepat dan
                    dinamis.
                </p>

            </div>


            <div class="produk-spec-heading">

                Tabel Spesifikasi Kontrak Berkala Brent Crude Oil
                (BCO10_BBJ &amp; BCOF_BBJ)
            </div>


            <div class="produk-table-wrapper">

                <table class="produk-detail-table">
                    <thead>
                        <tr>
                            <th>SPESIFIKASI</th>
                            <th>BCO10_BBJ</th>
                            <th>BCOF_BBJ</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Kode Kontrak</td>
                            <td>BCO10_BBJ</td>
                            <td>BCOF_BBJ</td>
                        </tr>

                        <tr>
                            <td>Kurs</td>
                            <td>Tetap (USD 1 = IDR 10,000)</td>
                            <td>Mengambang (USD)</td>
                        </tr>

                        <tr>
                            <td>Satuan Kontrak</td>
                            <td>1,000 Barrel</td>
                            <td>1,000 Barrel</td>
                        </tr>

                        <tr>
                            <td>Jam Perdagangan</td>
                            <td>
                                Senin - Jum'at<br>
                                Summer : 07:00 – 03:45 WIB<br>
                                Winter : 08:00 – 03:45 WIB
                            </td>
                            <td>
                                Senin - Jum'at<br>
                                Summer : 07:00 – 03:45 WIB<br>
                                Winter : 08:00 – 03:45 WIB
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Margin untuk Transaksi Harian</td>
                            <td>IDR 10,000,000 / lot</td>
                            <td>USD 1,000 / lot</td>
                        </tr>

                        <tr>
                            <td>Margin untuk Transaksi Menginap</td>
                            <td>IDR 20,000,000 / lot</td>
                            <td>USD 2,000 / lot</td>
                        </tr>

                        <tr>
                            <td>Komisi</td>
                            <td>IDR 150,000 / lot / sisi</td>
                            <td>USD 15 / lot / sisi</td>
                        </tr>

                        <tr>
                            <td>Biaya Menginap untuk Jual / Beli</td>
                            <td>IDR 50,000 / lot / malam</td>
                            <td>USD 5 / lot / malam</td>
                        </tr>

                        <tr>
                            <td>PPN*</td>
                            <td>
                                11 % dari dari Komisi dan Biaya
                                Menginap untuk Jual/Beli
                            </td>
                            <td>
                                11 % dari dari Komisi dan Biaya
                                Menginap untuk Jual/Beli
                            </td>
                        </tr>

                        <tr>
                            <td>Maintenance Margin</td>
                            <td>70% dari Kebutuhan Margin</td>
                            <td>70% dari Kebutuhan Margin</td>
                        </tr>

                        <tr>
                            <td>Auto Liquidasi</td>
                            <td>30% dari Kebutuhan Margin</td>
                            <td>30% dari Kebutuhan Margin</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Sumber Harga</td>
                            <td>Winquote / Telequote</td>
                            <td>Winquote / Telequote</td>
                        </tr>

                        <tr>
                            <td>Harga Acuan</td>
                            <td>Last Trade</td>
                            <td>Last Trade</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Minimum</td>
                            <td>USD 0,10 pips / barrel/ sisi</td>
                            <td>USD 0,10 pips / barrel/ sisi</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Maksimum</td>
                            <td>USD 0.30 pips / Barrel / sisi</td>
                            <td>USD 0.30 pips / Barrel / sisi</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Hectic</td>
                            <td>Based on market</td>
                            <td>Based on market</td>
                        </tr>

                        <tr>
                            <td>Pergerakan Harga Minimum</td>
                            <td>USD 0,01 / Barrel</td>
                            <td>USD 0,01 / Barrel</td>
                        </tr>

                        <tr>
                            <td>Rentang Harga untuk Limit dan Stop Order</td>
                            <td>USD 1 - USD 20</td>
                            <td>USD 1 - USD 20</td>
                        </tr>

                        <tr>
                            <td>
                                Rentang Harga Hectic untuk Limit dan
                                Stop Order
                            </td>
                            <td>Berdasarkan harga pasar</td>
                            <td>Berdasarkan harga pasar</td>
                        </tr>

                        <tr>
                            <td>Penyelesaian</td>
                            <td>Cash Settlement</td>
                            <td>Cash Settlement</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                    </tbody>
                </table>

            </div>


            <div class="produk-detail-note">

                <strong>* Catatan:</strong>

                <p>
                    * Perubahan biaya PPN menjadi 11%
                    (Efektif Pertanggal 01 April 2022)
                </p>

            </div>


            <div class="risk-box produk-risk-modern">

                <strong>⚠️ Catatan Risiko</strong>

                <p>
                    Perdagangan berjangka memiliki risiko dan dapat
                    menyebabkan kerugian. Pastikan memahami karakteristik
                    dan risiko produk sebelum melakukan transaksi.
                </p>

            </div>

        </div>

    </div>
</div>

<!-- ============================================================
     MODAL GBP / USD
     ============================================================ -->

<div
    id="modalGbpUsd"
    class="produk-modal"
    onclick="tutupJikaBackground(event)"
>
    <div class="produk-modal-box">

        <button
            class="modal-close"
            onclick="tutupProduk()"
            aria-label="Tutup"
        >
            &times;
        </button>

        <div class="produk-detail-modern">

            <div class="produk-detail-hero">

                <img
                    src="{{ asset('images/produk/gbp-usd.png') }}"
                    alt="GBP/USD"
                >

                <div>

                    <div class="detail-label">
                        FOREX
                    </div>

                    <h2>GBP/USD</h2>

                </div>

            </div>


            <div class="produk-detail-description">

                <p>
                    Di tengah riuhnya pasar valuta asing, GBP/USD selalu
                    tampil sebagai pasangan yang penuh karakter.
                    Pergerakannya kerap bertenaga, dipengaruhi oleh
                    dinamika ekonomi Inggris dan Amerika Serikat yang
                    sama-sama punya pengaruh besar di kancah global.
                    Bagi trader yang menyukai peluang dengan ritme cepat
                    namun terukur, pasangan ini menjadi arena strategis.
                    Dengan volatilitas yang menarik, GBP/USD menawarkan
                    ruang bagi Anda untuk memanfaatkan rilis data ekonomi,
                    perubahan kebijakan moneter, hingga sentimen pasar
                    yang bergeser dari waktu ke waktu.
                    Fluktuasi Pound terhadap Dolar sering kali menghadirkan
                    momentum yang bisa dimaksimalkan melalui strategi yang
                    tepat.
                    Melalui platform kami, Anda mendapatkan akses pada
                    eksekusi yang responsif, chart real-time, serta
                    transparansi harga yang memudahkan Anda membaca pola
                    dan peluang.
                    Baik ketika Pound menguat karena prospek ekonomi yang
                    solid, maupun saat Dolar mengambil alih panggung
                    berkat data fundamental yang kuat—setiap fase membawa
                    kemungkinan baru.
                </p>

            </div>


            <div class="produk-spec-heading">

                FOREX TRADE TABLE

                <br>

                GU10F_BBJ &amp; GU1010_BBJ

            </div>


            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>
                        <tr>
                            <th>SPECIFICATIONS</th>
                            <th>GU10F_BBJ</th>
                            <th>GU1010_BBJ</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Great Britain Pound Sterling</td>
                            <td colspan="2">
                                GBP/USD
                            </td>
                        </tr>

                        <tr>
                            <td>Trade Code</td>
                            <td>GU10F_BBJ</td>
                            <td>GU1010_BBJ</td>
                        </tr>

                        <tr>
                            <td>Rate</td>
                            <td>Floating ( USD )</td>
                            <td>
                                ( USD 1 = IDR 10.000 )
                            </td>
                        </tr>

                        <tr>
                            <td>Contract Size</td>
                            <td>GBP 100,000</td>
                            <td>GBP 100,000</td>
                        </tr>

                        <tr>
                            <td>Trading Days</td>
                            <td>Senin - Jumat</td>
                            <td>Senin - Jumat</td>
                        </tr>

                        <tr>
                            <td>Trading Hours</td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Daytrade</td>
                            <td>USD 1,000 / Lot</td>
                            <td>IDR 10.000.000 / Lot</td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Overnight</td>
                            <td>USD 2,000 / Lot</td>
                            <td>IDR 20.000.000 / Lot</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Facility Fee</td>
                            <td>USD15/Lot/Side</td>
                            <td>IDR 150.000/Lot/Side</td>
                        </tr>

                        <tr>
                            <td>Rollover Facility For Buy/Sell</td>
                            <td>USD5/Lot/Night</td>
                            <td>IDR 50.000/Lot/Night</td>
                        </tr>

                        <tr>
                            <td>Value Added Tax (VAT)*</td>
                            <td>
                                11% of Facility Fee and Rollover
                                Facility for Buy/Sell
                            </td>
                            <td>
                                11% of Facility Fee and Rollover
                                Facility for Buy/Sell
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Maintenance Margin</td>
                            <td>70% of Initial Margin</td>
                            <td>70% of Initial Margin</td>
                        </tr>

                        <tr>
                            <td>Auto Liquidation</td>
                            <td>30% of Initial Margin</td>
                            <td>30% of Initial Margin</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Price Source</td>
                            <td>Telequote</td>
                            <td>Telequote</td>
                        </tr>

                        <tr>
                            <td>Price Guidance</td>
                            <td>Last Trade</td>
                            <td>Last Trade</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Minimum Price Spread Quote</td>
                            <td>4 pips/side</td>
                            <td>4 pips/side</td>
                        </tr>

                        <tr>
                            <td>Hectic Price Spread Quote</td>
                            <td>Based on Market</td>
                            <td>Based on Market</td>
                        </tr>

                        <tr>
                            <td>Minimum Price Movement</td>
                            <td>
                                0.0001 pip
                                (Tick value : USD 10)
                            </td>
                            <td>
                                0.0001 pip
                                (Tick value : USD 10)
                            </td>
                        </tr>

                        <tr>
                            <td>Range for limit and stop order</td>
                            <td>20-2000 Points/pips</td>
                            <td>20-2000 Points/pips</td>
                        </tr>

                        <tr>
                            <td>
                                Hectic Range Price For Limit &amp;
                                Stop Order
                            </td>
                            <td>Base On Market</td>
                            <td>Base On Market</td>
                        </tr>

                        <tr>
                            <td>Delivery</td>
                            <td>Cash Settlement</td>
                            <td>Cash Settlement</td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="produk-detail-note">

                <strong>* Catatan:</strong>

                <p>
                    Changes in VAT fees to 11%
                    (Effective as of April 01st, 2022)
                </p>

            </div>


            <div class="risk-box">

                <strong>⚠️ Catatan Risiko</strong>

                <p>
                    Perdagangan valuta asing memiliki risiko tinggi.
                    Nilai mata uang dapat berubah mengikuti kondisi
                    pasar.
                </p>

            </div>

        </div>

    </div>
</div>

        </div>

    </div>

    </div>

    <!-- ============================================================
     MODAL EUR / USD
     ============================================================ -->

<div
    id="modalEurUsd"
    class="produk-modal"
    onclick="tutupJikaBackground(event)"
>
    <div class="produk-modal-box">

        <button
            class="modal-close"
            onclick="tutupProduk()"
            aria-label="Tutup"
        >
            &times;
        </button>

        <div class="produk-detail-modern">

            <div class="produk-detail-hero">

                <img
                    src="{{ asset('images/produk/eur-usd.png') }}"
                    alt="EUR/USD"
                >

                <div>

                    <div class="detail-label">
                        FOREX
                    </div>

                    <h2>EUR/USD</h2>

                </div>

            </div>


            <div class="produk-detail-description">

                <p>
                    Saat pasar global berdenyut, EUR/USD selalu jadi
                    panggung utama tempat para pelaku pasar menguji
                    naluri dan strateginya. Pasangan ini ibarat tarian
                    dua ekonomi raksasa—zona Euro dan Amerika Serikat—
                    yang setiap gerak datanya bisa membuka peluang baru
                    bagi trader yang sigap.
                    Dengan likuiditas tinggi, spread yang kompetitif,
                    dan akses informasi yang melimpah, EUR/USD menjadi
                    instrumen yang cocok untuk trader yang ingin
                    memanfaatkan dinamika ekonomi global.
                    Rilis data inflasi, kebijakan suku bunga, hingga
                    sentimen pasar internasional sering kali menjadi
                    pemantik pergerakan harga yang menarik untuk
                    ditangkap.
                    Melalui platform kami, Anda bisa menikmati eksekusi
                    cepat, analisis real-time, serta fleksibilitas untuk
                    membuka posisi dalam berbagai kondisi pasar.
                    Baik saat Euro menguat karena optimisme ekonomi,
                    maupun ketika Dolar menunjukkan taringnya lewat
                    data tenaga kerja—setiap momentum adalah kesempatan.
                </p>

            </div>


            <div class="produk-spec-heading">

                FOREX TRADE TABLE

                <br>

                EU1010_BBJ &amp; EU10F_BBJ

            </div>


            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>
                        <tr>
                            <th>SPECIFICATIONS</th>
                            <th>EU10F_BBJ</th>
                            <th>EU1010_BBJ</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Euro</td>
                            <td colspan="2">
                                EUR/USD
                            </td>
                        </tr>

                        <tr>
                            <td>Trade Code</td>
                            <td>EU10F_BBJ</td>
                            <td>EU1010_BBJ</td>
                        </tr>

                        <tr>
                            <td>Rate</td>
                            <td>Floating ( USD )</td>
                            <td>( USD 1 = IDR 10.000 )</td>
                        </tr>

                        <tr>
                            <td>Contract Size</td>
                            <td>EUR 100,000</td>
                            <td>EUR 100,000</td>
                        </tr>

                        <tr>
                            <td>Trading Days</td>
                            <td>Senin - Jumat</td>
                            <td>Senin - Jumat</td>
                        </tr>

                        <tr>
                            <td>Trading Hours</td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Daytrade</td>
                            <td>USD 1,000 / Lot</td>
                            <td>IDR 10.000.000 / Lot</td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Overnight</td>
                            <td>USD 2,000 / Lot</td>
                            <td>IDR 20.000.000 / Lot</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Facility Fee</td>
                            <td>USD15/Lot/Side</td>
                            <td>IDR 150.000/Lot/Side</td>
                        </tr>

                        <tr>
                            <td>Rollover Facility For Buy/Sell</td>
                            <td>USD5/Lot/Night</td>
                            <td>IDR 50.000/Lot/Night</td>
                        </tr>

                        <tr>
                            <td>Value Added Tax (VAT)*</td>
                            <td>
                                11% of Facility Fee and Rollover
                                Facility for Buy/Sell
                            </td>
                            <td>
                                11% of Facility Fee and Rollover
                                Facility for Buy/Sell
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Maintenance Margin</td>
                            <td>70% of Initial Margin</td>
                            <td>70% of Initial Margin</td>
                        </tr>

                        <tr>
                            <td>Auto Liquidation</td>
                            <td>30% of Initial Margin</td>
                            <td>30% of Initial Margin</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Price Source</td>
                            <td>Telequote</td>
                            <td>Telequote</td>
                        </tr>

                        <tr>
                            <td>Price Guidance</td>
                            <td>Last Trade</td>
                            <td>Last Trade</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Minimum Price Spread Quote</td>
                            <td>4 pips/side</td>
                            <td>4 pips/side</td>
                        </tr>

                        <tr>
                            <td>Hectic Price Spread Quote</td>
                            <td>Based on Market</td>
                            <td>Based on Market</td>
                        </tr>

                        <tr>
                            <td>Minimum Price Movement</td>
                            <td>
                                0.0001 pip
                                (Tick value : USD 10)
                            </td>
                            <td>
                                0.0001 pip
                                (Tick value : USD 10)
                            </td>
                        </tr>

                        <tr>
                            <td>Range for limit and stop order</td>
                            <td>20-2000 Points/pips</td>
                            <td>20-2000 Points/pips</td>
                        </tr>

                        <tr>
                            <td>
                                Hectic Range Price For Limit &amp;
                                Stop Order
                            </td>
                            <td>Base On Market</td>
                            <td>Base On Market</td>
                        </tr>

                        <tr>
                            <td>Delivery By</td>
                            <td>Cash Settlement</td>
                            <td>Cash Settlement</td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="produk-detail-note">

                <strong>* Catatan:</strong>

                <p>
                    Changes in VAT fees to 11%
                    (Effective as of April 01st, 2022)
                </p>

            </div>


            <div class="risk-box">

                <strong>⚠️ Catatan Risiko</strong>

                <p>
                    Perdagangan valuta asing memiliki risiko tinggi.
                    Nilai mata uang dapat berubah mengikuti kondisi
                    pasar.
                </p>

            </div>

        </div>

    </div>
</div>

<!-- ============================================================
     MODAL USD / CHF
     ============================================================ -->

<div
    id="modalUsdChf"
    class="produk-modal"
    onclick="tutupJikaBackground(event)"
>
    <div class="produk-modal-box">

        <button
            class="modal-close"
            onclick="tutupProduk()"
            aria-label="Tutup"
        >
            &times;
        </button>

        <div class="produk-detail-modern">

            <div class="produk-detail-hero">

                <img
                    src="{{ asset('images/produk/usd-chf.png') }}"
                    alt="USD/CHF"
                >

                <div>

                    <div class="detail-label">
                        FOREX
                    </div>

                    <h2>USD/CHF</h2>

                </div>

            </div>


            <div class="produk-detail-description">

                <p>
                    Saat pasar global bergerak penuh dinamika, USD/CHF
                    menjadi arena yang mencerminkan pertarungan antara
                    dorongan pertumbuhan ekonomi Amerika Serikat dan
                    ketenangan Franc Swiss sebagai aset pelindung nilai.
                    Pasangan ini ibarat dialog antara ekspansi dan
                    kehati-hatian—di mana setiap rilis data, perubahan
                    kebijakan moneter, atau gejolak geopolitik dapat
                    memicu peluang bagi trader yang peka terhadap
                    sentimen.
                    Dengan karakter pergerakan yang relatif stabil,
                    likuiditas yang solid, serta spread yang kompetitif,
                    USD/CHF cocok bagi trader yang mengutamakan presisi
                    dan manajemen risiko.
                    Data inflasi AS, arah suku bunga The Fed, hingga
                    aliran dana menuju safe haven sering menjadi katalis
                    utama pergerakan harga.
                    Melalui platform kami, Anda dapat memanfaatkan
                    eksekusi cepat, analisis real-time, dan fleksibilitas
                    strategi di berbagai kondisi pasar.
                    Baik saat Dolar AS menguat karena data ekonomi yang
                    solid, maupun ketika Franc Swiss mengambil peran
                    utama di tengah ketidakpastian global—setiap
                    perubahan momentum membuka ruang.
                </p>

            </div>


            <div class="produk-spec-heading">

                FOREX TRADE TABLE

                <br>

                UC10F_BBJ &amp; UC1010_BBJ

            </div>


            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>
                        <tr>
                            <th>SPECIFICATIONS</th>
                            <th>UC10F_BBJ</th>
                            <th>UC1010_BBJ</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Swiss Franc</td>
                            <td colspan="2">
                                USD/CHF
                            </td>
                        </tr>

                        <tr>
                            <td>Trade Code</td>
                            <td>UC10F_BBJ</td>
                            <td>UC1010_BBJ</td>
                        </tr>

                        <tr>
                            <td>Rate</td>
                            <td>Floating ( USD )</td>
                            <td>
                                ( USD 1 = IDR 10.000 )
                            </td>
                        </tr>

                        <tr>
                            <td>Contract Size</td>
                            <td>USD 100,000</td>
                            <td>USD 100,000</td>
                        </tr>

                        <tr>
                            <td>Trading Days</td>
                            <td>Senin - Jumat</td>
                            <td>Senin - Jumat</td>
                        </tr>

                        <tr>
                            <td>Trading Hours</td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Daytrade</td>
                            <td>USD 1,000 / Lot</td>
                            <td>IDR 10.000.000 / Lot</td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Overnight</td>
                            <td>USD 2,000 / Lot</td>
                            <td>IDR 20.000.000 / Lot</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Facility Fee</td>
                            <td>USD15/Lot/Side</td>
                            <td>IDR 150.000/Lot/Side</td>
                        </tr>

                        <tr>
                            <td>Rollover Facility For Buy/Sell</td>
                            <td>USD5/Lot/Night</td>
                            <td>IDR 50.000/Lot/Night</td>
                        </tr>

                        <tr>
                            <td>Value Added Tax (VAT)*</td>
                            <td>
                                11% of Facility Fee and Rollover Facility
                                for Buy/Sell
                            </td>
                            <td>
                                11% of Facility Fee and Rollover Facility
                                for Buy/Sell
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Maintenance Margin</td>
                            <td>70% of Initial Margin</td>
                            <td>70% of Initial Margin</td>
                        </tr>

                        <tr>
                            <td>Auto Liquidation</td>
                            <td>30% of Initial Margin</td>
                            <td>30% of Initial Margin</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Price Source</td>
                            <td>Telequote</td>
                            <td>Telequote</td>
                        </tr>

                        <tr>
                            <td>Price Guidance</td>
                            <td>Last Trade</td>
                            <td>Last Trade</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Minimum Price Spread Quote</td>
                            <td>4 pips/side</td>
                            <td>4 pips/side</td>
                        </tr>

                        <tr>
                            <td>Hectic Price Spread Quote</td>
                            <td>Based on Market</td>
                            <td>Based on Market</td>
                        </tr>

                        <tr>
                            <td>Minimum Price Movement</td>
                            <td>
                                0.0001 pip
                                (Tick value : CHF 10)
                            </td>
                            <td>
                                0.0001 pip
                                (Tick value : CHF 10)
                            </td>
                        </tr>

                        <tr>
                            <td>Range for limit and stop order</td>
                            <td>20-2000 Points/pips</td>
                            <td>20-2000 Points/pips</td>
                        </tr>

                        <tr>
                            <td>
                                Hectic Range Price For Limit &amp;
                                Stop Order
                            </td>
                            <td>Base On Market</td>
                            <td>Base On Market</td>
                        </tr>

                        <tr>
                            <td>Delivery By</td>
                            <td>Cash Settlement</td>
                            <td>Cash Settlement</td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="produk-detail-note">

                <strong>* Catatan:</strong>

                <p>
                    Changes in VAT fees to 11%
                    (Effective as of April 01st, 2022)
                </p>

            </div>


            <div class="risk-box">

                <strong>⚠️ Catatan Risiko</strong>

                <p>
                    Perdagangan valuta asing memiliki risiko tinggi.
                    Nilai mata uang dapat berubah mengikuti kondisi
                    pasar.
                </p>

            </div>

        </div>

    </div>
</div>

<!-- ============================================================
     MODAL USD / JPY
     ============================================================ -->

<div
    id="modalUsdJpy"
    class="produk-modal"
    onclick="tutupJikaBackground(event)"
>
    <div class="produk-modal-box">

        <button
            class="modal-close"
            onclick="tutupProduk()"
            aria-label="Tutup"
        >
            &times;
        </button>

        <div class="produk-detail-modern">

            <div class="produk-detail-hero">

                <img
                    src="{{ asset('images/produk/usd-jpy.png') }}"
                    alt="USD/JPY"
                >

                <div>

                    <div class="detail-label">
                        FOREX
                    </div>

                    <h2>USD/JPY</h2>

                </div>

            </div>


            <div class="produk-detail-description">

                <p>
                    Di tengah pasar global yang tak pernah tidur,
                    USD/JPY berdiri sebagai pasangan mata uang yang
                    penuh denyut. Hubungan antara kekuatan ekonomi
                    Amerika Serikat dan karakter Yen sebagai safe haven
                    menciptakan ritme harga yang sering membuka peluang
                    menarik—baik bagi trader agresif maupun yang bermain
                    strategi berlapis.
                    Ketika sentimen risiko dunia berubah, USD/JPY
                    biasanya bergerak terlebih dahulu. Dolar menguat
                    saat ekonomi AS menunjukkan keperkasaannya,
                    sementara Yen mengambil alih panggung ketika pasar
                    membutuhkan perlindungan.
                    Pergantian tempo inilah yang kerap menjadi ruang
                    bagi trader untuk memaksimalkan momentum. Dengan
                    akses ke eksekusi cepat, transparansi harga, dan
                    analisis real-time, Anda dapat membaca transisi
                    sentimen dan mengubahnya menjadi keputusan yang
                    lebih tajam.
                    Pergerakan harian USD/JPY menawarkan kombinasi
                    keseimbangan dan dinamika—cukup stabil untuk dibaca,
                    cukup aktif untuk dimanfaatkan.
                </p>

            </div>


            <div class="produk-spec-heading">

                FOREX TRADE TABLE

                <br>

                UJ1010_BBJ &amp; UJ10F_BBJ

            </div>


            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>
                        <tr>
                            <th>SPECIFICATIONS</th>
                            <th>UJ10F_BBJ</th>
                            <th>UJ1010_BBJ</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Japanese Yen</td>
                            <td colspan="2">
                                USD/JPY
                            </td>
                        </tr>

                        <tr>
                            <td>Trade Code</td>
                            <td>UJ10F_BBJ</td>
                            <td>UJ1010_BBJ</td>
                        </tr>

                        <tr>
                            <td>Rate</td>
                            <td>Floating ( USD )</td>
                            <td>
                                ( USD 1 = IDR 10.000 )
                            </td>
                        </tr>

                        <tr>
                            <td>Contract Size</td>
                            <td>USD 100,000</td>
                            <td>USD 100,000</td>
                        </tr>

                        <tr>
                            <td>Trading Days</td>
                            <td>Monday - Friday</td>
                            <td>Monday - Friday</td>
                        </tr>

                        <tr>
                            <td>Trading Hours</td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                            <td>
                                Summer (Daylight Saving Time)
                                07:00-03:00 WIB<br>
                                Winter 07:00-04:00 WIB
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Daytrade</td>
                            <td>USD 1,000 / Lot</td>
                            <td>IDR 10.000.000 / Lot</td>
                        </tr>

                        <tr>
                            <td>Initial Margin for Overnight</td>
                            <td>USD 2,000 / Lot</td>
                            <td>IDR 20.000.000 / Lot</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Facility Fee</td>
                            <td>USD15/Lot/Side</td>
                            <td>IDR 150.000/Lot/Side</td>
                        </tr>

                        <tr>
                            <td>Rollover Facility For Buy/Sell</td>
                            <td>USD5/Lot/Night</td>
                            <td>IDR 50.000/Lot/Night</td>
                        </tr>

                        <tr>
                            <td>Value Added Tax (VAT)*</td>
                            <td>
                                11% of Facility Fee and Rollover Facility
                                for Buy/Sell
                            </td>
                            <td>
                                11% of Facility Fee and Rollover Facility
                                for Buy/Sell
                            </td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Maintenance Margin</td>
                            <td>70% of Initial Margin</td>
                            <td>70% of Initial Margin</td>
                        </tr>

                        <tr>
                            <td>Auto Liquidation</td>
                            <td>30% of Initial Margin</td>
                            <td>30% of Initial Margin</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Price Source</td>
                            <td>Telequote</td>
                            <td>Telequote</td>
                        </tr>

                        <tr>
                            <td>Price Guidance</td>
                            <td>Last Trade</td>
                            <td>Last Trade</td>
                        </tr>

                        <tr class="table-separator">
                            <td colspan="3"></td>
                        </tr>

                        <tr>
                            <td>Minimum Price Spread Quote</td>
                            <td>4 pips/side</td>
                            <td>4 pips/side</td>
                        </tr>

                        <tr>
                            <td>Hectic Price Spread Quote</td>
                            <td>Based on Market</td>
                            <td>Based on Market</td>
                        </tr>

                        <tr>
                            <td>Minimum Price Movement</td>
                            <td>
                                0.01 pip
                                (Tick value : JPY 1000)
                            </td>
                            <td>
                                0.01 pip
                                (Tick value : JPY 1000)
                            </td>
                        </tr>

                        <tr>
                            <td>Range For Limit &amp; Stop Order</td>
                            <td>
                                20 - 2000 Points/Pips
                            </td>
                            <td>
                                20 - 2000 Points/Pips
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Hectic Range Price For Limit
                                &amp; Stop Order
                            </td>
                            <td>Based on Market</td>
                            <td>Based on Market</td>
                        </tr>

                        <tr>
                            <td>Delivery By</td>
                            <td>Cash Settlement</td>
                            <td>Cash Settlement</td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="produk-detail-note">

                <strong>* Catatan:</strong>

                <p>
                    Changes in VAT fees to 11%
                    (Effective as of April 01st, 2022)
                </p>

            </div>


            <div class="risk-box">

                <strong>⚠️ Catatan Risiko</strong>

                <p>
                    Perdagangan valuta asing memiliki risiko tinggi.
                    Nilai mata uang dapat berubah mengikuti kondisi
                    pasar.
                </p>

            </div>

        </div>

    </div>
</div>


{{-- ============================================================

     MODAL NIKKEI

============================================================= --}}



<div
    id="modalNikkei"
    class="produk-modal"
    onclick="tutupJikaBackground(event)"
>
    <div class="produk-modal-box">

        <button class="modal-close" onclick="tutupProduk()">
            &times;
        </button>

        <div class="produk-detail-modern">

            <!-- HEADER PRODUK -->
            <div class="produk-detail-hero">

                <img
                    src="{{ asset('images/produk/nikkei.png') }}"
                    alt="Nikkei 225"
                >

                <span class="detail-label">INDEKS SAHAM</span>

                <h2>Produk Derivatif Indeks Nikkei 225 (SGX)</h2>

            </div>


            <!-- DESKRIPSI PRODUK -->
            <div class="produk-detail-description">

                <p>
                    Produk Derivatif Indeks Nikkei 225 (SGX) merupakan instrumen perdagangan berbasis pergerakan Indeks Nikkei 225, salah satu indeks saham paling berpengaruh di dunia yang merefleksikan kinerja 225 perusahaan besar Jepang. Diperdagangkan melalui Singapore Exchange (SGX), kontrak derivatif ini menawarkan akses yang stabil, likuid, dan terstandarisasi bagi investor yang ingin berpartisipasi dalam dinamika pasar saham Jepang. Sebagai barometer utama ekonomi Jepang, pergerakan Nikkei 225 dipengaruhi oleh sentimen global, kebijakan moneter Jepang, perkembangan teknologi, hingga kondisi industri manufaktur. Fluktuasi harga yang dinamis tersebut memberikan peluang strategis bagi pelaku pasar untuk memperoleh capital gain, sekaligus menjadi instrumen lindung nilai (hedging) terhadap risiko portofolio. Melalui Produk Derivatif Indeks Nikkei 225 yang diperdagangkan di SGX, investor dapat memanfaatkan keunggulan transparansi harga, efisiensi eksekusi, dan likuiditas yang kuat. Instrumen ini menjadi pilihan menarik bagi mereka yang ingin memanfaatkan potensi pertumbuhan ekonomi Jepang dan pergerakan pasar Asia secara terstruktur dan fleksibel.
                </p>

            </div>


            <!-- SPESIFIKASI PRODUK -->
            <div class="produk-spec-heading">
                <h3>Spesifikasi Produk</h3>
            </div>


            <!-- JUDUL TABEL -->
            <div class="produk-table-title">
                Tabel Periodik Spesifikasi Kontrak Gulir Indeks Saham Jepang
                (JPK50_BBJ &amp; JPK5U_BBJ)
            </div>


            <!-- TABEL SPESIFIKASI -->
            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>
                        <tr>
                            <th>Items</th>
                            <th>JPK50_BBJ</th>
                            <th>JPK5U_BBJ</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Kode Kontrak</td>
                            <td>JPK50_BBJ</td>
                            <td>JPK5U_BBJ</td>
                        </tr>

                        <tr>
                            <td>Kurs</td>
                            <td>Tetap (USD 1 = IDR 10,000)</td>
                            <td>Mengambang (USD)</td>
                        </tr>

                        <tr>
                            <td>Kode Kontrak</td>
                            <td>IDR 50,000 / poin</td>
                            <td>USD 5 / poin</td>
                        </tr>

                        <tr>
                            <td>Jam Perdagangan</td>
                            <td>
                                Senin - Jum'at<br>
                                Sesi I : 06:30 – 13:55 WIB<br>
                                Sesi II : 14:10 – 03:45 WIB
                            </td>
                            <td>
                                Senin - Jum'at<br>
                                Sesi I : 06:30 – 13:55 WIB<br>
                                Sesi II : 14:10 – 03:45 WIB
                            </td>
                        </tr>

                        <tr class="group-row">
                            <td colspan="3">.</td>
                        </tr>

                        <tr>
                            <td>Margin untuk Transaksi Harian</td>
                            <td>IDR 10,000,000 / lot</td>
                            <td>USD 1,000 / lot</td>
                        </tr>

                        <tr>
                            <td>Margin untuk Transaksi Menginap</td>
                            <td>IDR 20,000,000 / lot</td>
                            <td>USD 2,000 / lot</td>
                        </tr>

                        <tr>
                            <td>Komisi</td>
                            <td>IDR 150,000 / lot / sisi</td>
                            <td>USD 15 / lot / sisi</td>
                        </tr>

                        <tr>
                            <td>Biaya Menginap untuk Jual / Beli</td>
                            <td>IDR 20,000 / lot / malam</td>
                            <td>USD 2 / lot / malam</td>
                        </tr>

                        <tr>
                            <td>PPN*</td>
                            <td>11 % dari Komisi dan Biaya Menginap untuk Jual/Beli</td>
                            <td>11 % dari Komisi dan Biaya Menginap untuk Jual/Beli</td>
                        </tr>

                        <tr>
                            <td>Maintenance Margin</td>
                            <td>70% dari Kebutuhan Margin</td>
                            <td>70% dari Kebutuhan Margin</td>
                        </tr>

                        <tr>
                            <td>Auto Liquidasi</td>
                            <td>30% dari Kebutuhan Margin</td>
                            <td>30% dari Kebutuhan Margin</td>
                        </tr>

                        <tr class="group-row">
                            <td colspan="3">.</td>
                        </tr>

                        <tr>
                            <td>Sumber Harga</td>
                            <td>Winquote / Telequote</td>
                            <td>Winquote / Telequote</td>
                        </tr>

                        <tr>
                            <td>Harga Acuan</td>
                            <td>Last Trade</td>
                            <td>Last Trade</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Minimum</td>
                            <td>10 Poin/sisi</td>
                            <td>10 Poin/sisi</td>
                        </tr>

                        <tr>
                            <td>Spread Kuotasi Harga Hectic</td>
                            <td>Based on market</td>
                            <td>Based on market</td>
                        </tr>

                        <tr>
                            <td>Pergerakan Harga Minimum</td>
                            <td>5 Poin</td>
                            <td>5 Poin</td>
                        </tr>

                        <tr>
                            <td>Rentang Harga untuk Limit dan Stop Order</td>
                            <td>20 – 500 Poin</td>
                            <td>20 – 500 Poin</td>
                        </tr>

                        <tr>
                            <td>Rentang Harga Hectic untuk Limit dan Stop Order</td>
                            <td>Berdasarkan harga pasar</td>
                            <td>Berdasarkan harga pasar</td>
                        </tr>

                        <tr>
                            <td>Penyelesaian</td>
                            <td>Cash Settlement</td>
                            <td>Cash Settlement</td>
                        </tr>

                        <tr class="group-row">
                            <td colspan="3">.</td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- CATATAN -->
            <div class="produk-detail-note">

                <strong>Catatan:</strong><br>

                * Transaksi JPK50_BBJ &amp; JPK5U_BBJ telah diperpanjang sampai 03:45 (pagi)<br>

                ** Efektif Pertanggal 26 Juli 2016<br>

                *** Perubahan biaya PPN menjadi 11% (Efektif Pertanggal 01 April 2022)

            </div>


            <!-- CATATAN RISIKO -->
            <div class="risk-box produk-risk-modern">

                <strong>⚠️ Catatan Risiko</strong>

                <p>
                    Perdagangan indeks memiliki risiko. Pergerakan pasar dapat menyebabkan keuntungan maupun kerugian.
                </p>

            </div>

        </div>

    </div>
</div>



{{-- ============================================================

     MODAL AUD/USD

============================================================= --}}


<div

    id="modalAud"

    class="produk-modal"

    onclick="tutupJikaBackground(event)"

>

    <div

        class="produk-modal-box"

        style="--produk-color: #8d2634;"

    >

        <button

            class="modal-close"

            onclick="tutupProduk()"

        >

            ×

        </button>



        <div class="produk-detail-modern">

            <div class="produk-detail-hero">

                <img

                    src="{{ asset('images/produk/forex.png') }}"

                    alt="AUD USD"

                >



                <span class="detail-label">Forex</span>

                <h2>Produk Derivatif AUD/USD</h2>

            </div>



            <p class="produk-detail-description">

                Produk Derivatif AUD/USD memberikan akses bagi pelaku pasar untuk memperdagangkan pasangan mata uang antara Dolar Australia dan Dolar Amerika Serikat—salah satu pasangan paling aktif dan likuid di pasar global. AUD/USD dikenal sensitif terhadap pergerakan harga komoditas, kebijakan suku bunga, serta dinamika ekonomi regional Asia–Pasifik, sehingga menciptakan peluang trading yang kaya dan berkelanjutan. Fluktuasi pasangan ini membuka ruang strategis bagi investor untuk memanfaatkan peluang capital gain baik saat AUD menguat maupun melemah terhadap USD. Instrumen derivatif AUD/USD juga dapat menjadi sarana lindung nilai bagi pelaku usaha dan investor yang memiliki eksposur terhadap perubahan nilai tukar antara dua mata uang tersebut. Didukung transparansi harga, eksekusi cepat, dan pasar yang beroperasi hampir 24 jam, Produk Derivatif AUD/USD menghadirkan fleksibilitas bagi trader yang ingin merespons pergerakan global secara real-time. Dengan ekosistem yang likuid dan terstandarisasi, AUD/USD menjadi pilihan yang solid untuk diversifikasi dan penangkapan peluang di pasar valuta asing.

            </p>



            <div class="produk-spec-heading">

                <h3>Spesifikasi Produk</h3>

            </div>



            <div class="produk-table-title">

                FOREX TRADE TABLE<br>

                AU10F_BBJ &amp; AU1010_BBJ

            </div>

            <div class="produk-table-wrapper">

                <table class="produk-detail-table">

                    <thead>

                        <tr>

                            <th>SPECIFICATIONS</th>

                            <th>AU10F_BBJ</th>

                            <th>AU1010_BBJ</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr class="group-row"><td colspan="3">AUSTRALIAN DOLLAR</td></tr>

                        <tr class="group-row"><td colspan="3">AUD/USD</td></tr>

                        <tr><td>Trade Code</td><td>AU10F_BBJ</td><td>AU1010_BBJ</td></tr>

                        <tr><td>Rate</td><td>Floating (USD)</td><td>(USD 1 = IDR 10.000)</td></tr>

                        <tr><td>Contract Size</td><td>AUD 100,000</td><td>AUD 100,000</td></tr>

                        <tr><td>Trading Days</td><td>Senin - Jumat</td><td>Senin - Jumat</td></tr>

                        <tr><td>Trading Hours</td><td>Summer (Daylight Saving Time): 07:00-03:00 WIB<br>Winter: 07:00-04:00 WIB</td><td>Summer (Daylight Saving Time): 07:00-03:00 WIB<br>Winter: 07:00-04:00 WIB</td></tr>

                        <tr class="group-row"><td colspan="3">.</td></tr>

                        <tr><td>Initial Margin for Daytrade</td><td>USD 1,000 / Lot</td><td>IDR 10.000.000 / Lot</td></tr>

                        <tr><td>Initial Margin for Overnight</td><td>USD 2,000 / Lot</td><td>IDR 20.000.000 / Lot</td></tr>

                        <tr class="group-row"><td colspan="3">.</td></tr>

                        <tr><td>Facility Fee</td><td>USD15/Lot/Side</td><td>IDR 150.000/Lot/Side</td></tr>

                        <tr><td>Rollover Fee For Buy/Sell</td><td>USD5/Lot/Night</td><td>IDR 50.000/Lot/Night</td></tr>

                        <tr><td>Value Added Tax (VAT)*</td><td>11% of Commission Fee</td><td>11% of Commission Fee</td></tr>

                        <tr class="group-row"><td colspan="3">.</td></tr>

                        <tr><td>Maintenance Margin</td><td>70% of Initial Margin</td><td>70% of Initial Margin</td></tr>

                        <tr><td>Auto Liquidation</td><td>30% of Initial Margin</td><td>30% of Initial Margin</td></tr>

                        <tr class="group-row"><td colspan="3">.</td></tr>

                        <tr><td>Price Source</td><td>Telequote</td><td>Telequote</td></tr>

                        <tr><td>Price Guidance</td><td>Last Trade</td><td>Last Trade</td></tr>

                        <tr class="group-row"><td colspan="3">.</td></tr>

                        <tr><td>Minimum Price Spread Quote</td><td>4 pips/side</td><td>4 pips/side</td></tr>

                        <tr><td>Hectic Price Spread Quote</td><td>Based on Market</td><td>Based on Market</td></tr>

                        <tr><td>Minimum Price Movement</td><td>0.0001 pip (Tick value : USD 10)</td><td>0.0001 pip (Tick value : USD 10)</td></tr>

                        <tr><td>Range for limit and stop order</td><td>20-2000 Points/pips</td><td>20-2000 Points/pips</td></tr>

                        <tr><td>Hectic Range Price For Limit &amp; Stop Order</td><td>Base On Market</td><td>Base On Market</td></tr>

                        <tr><td>Delivery By</td><td>Cash Settlement</td><td>Cash Settlement</td></tr>

                    </tbody>

                </table>

            </div>



            <div class="produk-detail-note">

                <strong>* Catatan:</strong><br>

                Changes in VAT fees to 11% (Effective as of April 01st, 2022)

            </div>



            <div class="risk-box produk-risk-modern">

                <strong>⚠️ Catatan Risiko</strong>

                Perdagangan valuta asing memiliki risiko tinggi. Nilai mata uang dapat berubah mengikuti kondisi pasar.

            </div>

        </div>

    </div>

</div>

<script>

    function bukaProduk(id) {

        const modal =
            document.getElementById(id);

        if (!modal) {

            return;

        }

        modal.classList.add('active');

        document.body.classList.add('modal-open');

    }



    function tutupProduk() {

        document
            .querySelectorAll('.produk-modal')
            .forEach(function(modal) {

                modal.classList.remove('active');

            });

        document.body.classList.remove('modal-open');

    }



    function tutupJikaBackground(event) {

        if (

            event.target.classList.contains(

                'produk-modal'

            )

        ) {

            tutupProduk();

        }

    }



    document.addEventListener(

        'keydown',

        function(event) {

            if (event.key === 'Escape') {

                tutupProduk();

            }

        }

    );

</script>


@endsection
