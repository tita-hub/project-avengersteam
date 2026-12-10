
@extends('layouts.app')

@section('title', 'Kalender Ekonomi')

@section('content')

<style>
    .economic-calendar-page {
        padding: 35px 20px 60px;
        color: #172b4d;
        font-family: Arial, sans-serif;
    }

    .economic-calendar-card {
        max-width: 1500px;
        margin: auto;
        overflow: hidden;
        background: #fff;
        border: 2px solid #108040;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,.10);
    }

    .economic-calendar-header {
        padding: 30px 20px;
        text-align: center;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .economic-calendar-header h1 {
        margin: 0;
        color: #111827;
        font-size: 32px;
        font-weight: 800;
    }

    .economic-calendar-header p {
        margin: 10px 0 0;
        color: #64748b;
        font-size: 14px;
    }

    .economic-calendar-content {
        padding: 25px;
        background: #f8fafc;
    }

    .economic-calendar-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .economic-calendar-toolbar h2 {
        margin: 0;
        font-size: 19px;
    }

    .economic-calendar-toolbar p {
        margin: 7px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .economic-calendar-reset {
        padding: 11px 16px;
        border: 0;
        border-radius: 7px;
        font-weight: 700;
        cursor: pointer;
    }

.economic-calendar-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.calendar-btn {
    height: 42px;
    padding: 0 20px;
    border: 1px solid #008f44;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
}

.calendar-btn-primary {
    background: #008f44;
    color: #fff;
}

.calendar-btn-primary:hover {
    background: #007638;
    border-color: #007638;
}

.calendar-btn-outline {
    background: #fff;
    color: #008f44;
}

.calendar-btn-outline:hover {
    background: #008f44;
    color: #fff;
}

    .economic-calendar-filters {
        display: grid;
        grid-template-columns: repeat(4, minmax(150px, 1fr));
        gap: 14px;
        padding: 18px;
        margin-bottom: 16px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .economic-calendar-filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .economic-calendar-filter-group label {
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .economic-calendar-filter-group input,
    .economic-calendar-filter-group select {
        width: 100%;
        min-height: 39px;
        box-sizing: border-box;
        padding: 9px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #172b4d;
        font-size: 13px;
    }

    .economic-calendar-filter-group input:focus,
    .economic-calendar-filter-group select:focus {
        outline: 2px solid #008f44;
        outline-offset: 1px;
    }

    .economic-calendar-filter-actions {
        display: flex;
        align-items: flex-end;
        grid-column: 3 / span 2; /* di bawah "Sampai tanggal" dan "Negara" */
    }

.economic-calendar-search-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.economic-calendar-quick-filter button {
    height: 40px;
    box-sizing: border-box;
    margin: 0;
}

.economic-calendar-search {
    position: relative;
    display: flex;
    align-items: stretch;
    flex: 0 1 340px;
    height: 40px;
    margin: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
}

.economic-calendar-search:focus-within {
    border-color: #008f44;
    box-shadow: 0 0 0 2px rgba(0, 143, 68, .2);
}

.economic-calendar-search-icon {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
}

.economic-calendar-search input {
    flex: 1;
    min-width: 0;
    height: 100%;
    padding: 0 12px 0 36px;
    border: 0;
    outline: 0;
    background: transparent;
    color: #172b4d;
    font-size: 13px;
}

.economic-calendar-search-btn {
    padding: 0 20px;
    border: 0;
    background: #00a651;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease;
}

.economic-calendar-search-btn:hover {
    background: #008f44;
}

.economic-calendar-quick-filter {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin: 0;
}

@media (max-width: 576px) {
    .economic-calendar-search {
        flex: 1 1 100%;
    }
}

    .economic-calendar-reset {
    width: 100%;
    min-height: 39px;
    background: #008f44;
    color: #fff;
}

.economic-calendar-reset:hover {
    background: #007638;
}

    .economic-calendar-result-info {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 12px;
        color: #64748b;
        font-size: 12px;
    }

    .economic-calendar-table-wrap {
        width: 100%;
        overflow-x: auto;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .economic-calendar-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .economic-calendar-table thead {
        background: #008f44;
        color: #fff;
    }

    .economic-calendar-table th {
        padding: 14px 12px;
        text-align: left;
        white-space: nowrap;
        font-size: 12px;
    }

    .economic-calendar-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e9eef5;
        color: #334155;
        vertical-align: middle;
    }

    .economic-calendar-table tbody tr:hover {
        background: #f8fafc;
    }

    .economic-calendar-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .calendar-date,
    .calendar-time,
    .calendar-currency {
        white-space: nowrap;
        font-weight: 700;
    }

    .economic-calendar-impact {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    font-weight: 700;
}

    .economic-calendar-impact.impact-high   { color: #ef4444; background: none; }
    .economic-calendar-impact.impact-medium { color: #f59e0b; background: none; }
    .economic-calendar-impact.impact-low    { color: #22c55e; background: none; }

    .calendar-detail-button {
        padding: 7px 10px;
        border: 1px solid #008f44;
        border-radius: 6px;
        background: #fff;
        color: #008f44;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .calendar-detail-button:hover {
        background: #008f44;
        color: #fff;
    }

    .economic-calendar-status {
        padding: 30px 15px;
        text-align: center;
        color: #64748b;
        line-height: 1.7;
    }

    .economic-calendar-error {
        color: #b91c1c;
    }

    /* Modal detail */
    .calendar-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15,23,42,.65);
    }

    .calendar-modal.show {
        display: flex;
    }

    .calendar-modal-content {
        width: 100%;
        max-width: 800px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 25px;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 15px 50px rgba(0,0,0,.25);
    }

    .calendar-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e2e8f0;
    }

    .calendar-modal-header h2 {
        margin: 0;
        color: #172b4d;
        font-size: 21px;
    }

    .calendar-modal-close {
        border: 0;
        background: transparent;
        color: #64748b;
        font-size: 27px;
        cursor: pointer;
        line-height: 1;
    }

    .calendar-detail-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 15px 0;
    }

    .calendar-detail-meta span {
        padding: 7px 10px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .calendar-detail-values {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin: 18px 0;
    }

    .calendar-detail-value {
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
    }

    .calendar-detail-value small {
        display: block;
        margin-bottom: 7px;
        color: #64748b;
    }

    .calendar-detail-value strong {
        font-size: 18px;
        color: #172b4d;
    }

    .calendar-detail-section {
        margin-top: 22px;
    }

    .calendar-detail-section h3 {
        margin: 0 0 10px;
        color: #172b4d;
        font-size: 15px;
    }

    .calendar-detail-section p {
        margin: 6px 0;
        color: #475569;
        font-size: 13px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .calendar-history-wrap {
        overflow-x: auto;
    }

    .calendar-history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .calendar-history-table th {
        padding: 10px;
        background: #008f44;
        color: #fff;
        text-align: left;
    }

    .calendar-history-table td {
        padding: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    @media (max-width: 900px) {
        .economic-calendar-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .economic-calendar-page {
            padding: 18px 9px 35px;
        }

        .economic-calendar-content {
            padding: 13px;
        }

        .economic-calendar-header h1 {
            font-size: 25px;
        }

        .economic-calendar-filters {
            grid-template-columns: 1fr;
        }

        .calendar-detail-values {
            grid-template-columns: 1fr;
        }

        .calendar-modal-content {
            padding: 17px;
        }
    }

    @media (max-width: 900px) {
    .economic-calendar-filter-actions {
        grid-column: 1 / -1;
    }
}

    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body * {
            visibility: hidden !important;
        }

        .economic-calendar-page,
        .economic-calendar-page * {
            visibility: visible !important;
        }

        .economic-calendar-filters,
        .economic-calendar-actions,
        .calendar-detail-button,
        .calendar-modal {
            display: none !important;
        }

        .economic-calendar-page {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 0;
        }

        .economic-calendar-card {
            box-shadow: none;
        }

        .economic-calendar-content {
            padding: 10px;
            background: #fff;
        }

        .economic-calendar-table {
            min-width: 0;
            font-size: 9px;
        }

        .economic-calendar-table th,
        .economic-calendar-table td {
            padding: 6px;
        }
    }

.economic-calendar-quick-filter button {
    padding: 0px 16px;
    border: 1px solid #008f44;
    border-radius: 7px;
    background: #fff;
    color: #008f44;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
}

.economic-calendar-quick-filter button:hover {
    background: #008f44;
    color: #fff;
}

.economic-calendar-quick-filter button.active {
    background: #008f44;
    color: #fff;
}

@media (max-width: 576px) {
    .economic-calendar-quick-filter button {
        flex: 1 1 calc(50% - 8px);
    }

    .economic-calendar-actions {
    width: 100%;
}

.calendar-btn {
    flex: 1 1 auto;
}
}

@media print {
    .economic-calendar-search-row {
    display: none !important;
}
}



.economic-calendar-impact-stars {
    font-size: 16px;
    letter-spacing: 1px;
    font-weight: 900;
}

.economic-calendar-content { min-height: 600px; }

.country-picker { position: relative; }

.country-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    width: 100%;
    min-height: 39px;
    padding: 9px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    background: #fff;
    color: #172b4d;
    font-size: 13px;
    cursor: pointer;
    box-sizing: border-box;
}

.country-trigger span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.country-trigger:focus-visible { outline: 2px solid #008f44; outline-offset: 1px; }

.country-panel {
    position: absolute;
    top: calc(100% + 6px);
    right: 0;
    z-index: 50;
    width: min(760px, calc(100vw - 40px));
    max-height: 480px;
    display: flex;
    flex-direction: column;
    padding: 16px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(0,0,0,.18);
    box-sizing: border-box;
}

.country-panel[hidden] { display: none; }

.country-search {
    width: 100%;
    height: 42px;
    padding: 0 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    box-sizing: border-box;
}

.country-search:focus { outline: 2px solid #008f44; outline-offset: 1px; }

.country-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 12px 0 8px;
    font-size: 12px;
}

.country-count { color: #64748b; }

.country-toolbar button {
    border: 0;
    background: none;
    color: #008f44;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.country-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    max-height: 68px;
    overflow-y: auto;
    margin-bottom: 8px;
}

.country-chips:empty { display: none; }

.country-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 8px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
}

.country-chip button {
    border: 0;
    background: none;
    color: #94a3b8;
    font-size: 15px;
    line-height: 1;
    cursor: pointer;
}

.country-chip button:hover { color: #ef4444; }

.country-list {
    flex: 1;
    overflow-y: auto;
    padding-right: 4px;
}

.country-group-title {
    margin: 14px 0 6px;
    font-size: 14px;
    font-weight: 800;
    color: #111827;
}

.country-group-title small { color: #94a3b8; font-weight: 500; }

.country-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 4px;
}

.country-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border: 0;
    border-radius: 6px;
    background: transparent;
    color: #1e293b;
    font-size: 13px;
    text-align: left;
    cursor: pointer;
}

.country-item:hover { background: #f8fafc; }

.country-item.selected { background: #e8f5ee; }

.country-item .check {
    margin-left: auto;
    color: #008f44;
    font-weight: 900;
    visibility: hidden;
}

.country-item.selected .check { visibility: visible; }

.cp-flag {
    width: 20px;
    height: 14px;
    flex-shrink: 0;
    object-fit: cover;
    border-radius: 2px;
}

.country-footer {
    display: flex;
    justify-content: flex-end;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
}

.country-empty { padding: 20px; text-align: center; color: #94a3b8; font-size: 13px; }

@media (max-width: 900px) {
    .country-panel { position: static; width: 100%; margin-top: 6px; }
    .country-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 480px) {
    .country-grid { grid-template-columns: 1fr; }
}

@media print { .country-panel { display: none !important; } }

.economic-calendar-page > .news-breadcrumb {
    padding-top: 0;
    margin-bottom: 12px;
}
.economic-calendar-page { padding-top: 10px; }
</style>

<div class="economic-calendar-page">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Analisis', 'children' => [
            ['label' => 'Berita',            'url' => route('news.index')],
            ['label' => 'Kalender Ekonomi',  'url' => route('analisis.kalender-ekonomi')],
            ['label' => 'Data Historis',     'url' => route('analisis.data-historis')],
            ['label' => 'Pivot & Fibonacci', 'url' => route('analisis.pivot-fibonacci')],
        ]],
        ['label' => 'Kalender Ekonomi'],
    ]" max="1500px" />

    <section class="economic-calendar-card">

        <header class="economic-calendar-header">
            <h1>Kalender Ekonomi</h1>
            <p>
                Pantau jadwal rilis data ekonomi global, tingkat kepentingan,
                hasil aktual, dan perkiraan pasar.
            </p>
        </header>

        <div class="economic-calendar-content">

            <div class="economic-calendar-toolbar">
                <div>
                    <h2>Jadwal Rilis Data Ekonomi</h2>
                    <p>Informasi jadwal dan indikator ekonomi pasar global.</p>
                </div>

                <div class="economic-calendar-actions">
    <button type="button" class="calendar-btn calendar-btn-primary"
        onclick="loadEconomicCalendar()">
        Refresh
    </button>

    <button type="button" class="calendar-btn calendar-btn-outline"
        onclick="downloadEconomicCalendarCSV()">
        Unduh CSV
    </button>

    <button type="button" class="calendar-btn calendar-btn-outline"
        onclick="downloadEconomicCalendarPDF()">
        Unduh PDF
    </button>
</div>
            </div>

            <div class="economic-calendar-filters">

                <div class="economic-calendar-filter-group">
                    <label for="calendarDate">Tanggal tertentu</label>
                    <input type="date" id="calendarDate">
                </div>

                <div class="economic-calendar-filter-group">
                    <label for="calendarStartDate">Dari tanggal</label>
                    <input type="date" id="calendarStartDate">
                </div>

                <div class="economic-calendar-filter-group">
                    <label for="calendarEndDate">Sampai tanggal</label>
                    <input type="date" id="calendarEndDate">
                </div>

                <div class="economic-calendar-filter-group">
    <label>Negara</label>

    <div class="country-picker" id="countryPicker">
        <button type="button" class="country-trigger" id="countryTrigger">
            <span id="countryTriggerText">Semua Negara</span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="3" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </button>

        <div class="country-panel" id="countryPanel" hidden>
            <input type="search" id="countrySearch" class="country-search"
                placeholder="Cari negara...">

            <div class="country-toolbar">
                <span class="country-count" id="countryCount">Semua negara</span>
                <div>
                    <button type="button" id="countrySelectAll">Pilih Semua</button>
                    <button type="button" id="countryClearAll">Hapus Semua</button>
                </div>
            </div>

            <div class="country-chips" id="countryChips"></div>

            <div class="country-list" id="countryList"></div>

            <div class="country-footer">
                <button type="button" class="calendar-btn calendar-btn-primary"
                    id="countryApply">Terapkan</button>
            </div>
        </div>
    </div>
</div>

                <div class="economic-calendar-filter-group">
                    <label for="calendarCurrency">Mata uang</label>
                    <select id="calendarCurrency">
                        <option value="">Semua Mata Uang</option>
                    </select>
                </div>

                <div class="economic-calendar-filter-group">
                    <label for="calendarImpact">Tingkat dampak</label>
                    <select id="calendarImpact">
                        <option value="">Semua Dampak</option>
                        <option value="3">Tinggi</option>
                        <option value="2">Sedang</option>
                        <option value="1">Rendah</option>
                    </select>
                </div>

                <div class="economic-calendar-filter-actions">
                    <button type="button"
                        class="economic-calendar-reset"
                        onclick="resetEconomicCalendarFilters()">
                        Reset Semua Filter
                    </button>
                </div>
            </div>

            <div class="economic-calendar-search-row">

            <div class="economic-calendar-quick-filter">
                <button type="button" onclick="setCalendarQuickFilter('yesterday')">Kemarin</button>
                <button type="button" onclick="setCalendarQuickFilter('today')">Hari Ini</button>
                <button type="button" onclick="setCalendarQuickFilter('tomorrow')">Besok</button>
                <button type="button" onclick="setCalendarQuickFilter('lastWeek')">Minggu Lalu</button>
                <button type="button" onclick="setCalendarQuickFilter('thisWeek')">Minggu Ini</button>
                <button type="button" onclick="setCalendarQuickFilter('nextWeek')">Minggu Depan</button>
            </div>

            <div class="economic-calendar-search">
    <svg class="economic-calendar-search-icon" width="16" height="16"
        viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        aria-hidden="true">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
    </svg>

    <input type="search" id="calendarSearch"
        placeholder="Cari peristiwa...">

    <button type="button" class="economic-calendar-search-btn"
        onclick="searchEconomicCalendar()">
        Cari
    </button>
</div>

        </div>

            <div class="economic-calendar-result-info">
                <span id="calendarResultInfo">Memuat data kalender ekonomi...</span>
                <span id="calendarLastUpdated"></span>
            </div>

            <div class="economic-calendar-table-wrap">
                <table class="economic-calendar-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Mata Uang</th>
                            <th>Dampak</th>
                            <th>Peristiwa Ekonomi</th>
                            <th>Aktual</th>
                            <th>Perkiraan</th>
                            <th>Sebelumnya</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody id="economicCalendarBody">
                        <tr>
                            <td colspan="9">
                                <div class="economic-calendar-status">
                                    Memuat data kalender ekonomi...
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </section>
</div>

<!-- Modal detail peristiwa -->
<div class="calendar-modal" id="calendarDetailModal"
    onclick="closeCalendarDetailOutside(event)">

    <div class="calendar-modal-content">
        <div class="calendar-modal-header">
            <h2 id="calendarDetailTitle">Detail Peristiwa Ekonomi</h2>
            <button type="button" class="calendar-modal-close"
                onclick="closeCalendarDetail()" aria-label="Tutup">
                &times;
            </button>
        </div>

        <div id="calendarDetailContent"></div>
    </div>
</div>

<script>
const economicCalendarEndpoint = '/api/economic-calendar';

let economicCalendarEvents = [];
let calendarRequestNumber = 0;
let calendarSearchTimer = null;

const COUNTRY_GROUPS = [
    { name: 'Eropa', items: [
        ['eu','Zona Euro'],['de','Jerman'],['fr','Prancis'],['it','Italia'],['es','Spanyol'],
        ['gb','Inggris'],['ch','Swiss'],['nl','Belanda'],['be','Belgia'],['at','Austria'],
        ['ie','Irlandia'],['pt','Portugal'],['gr','Yunani'],['fi','Finlandia'],['se','Swedia'],
        ['no','Norwegia'],['dk','Denmark'],['pl','Polandia'],['cz','Republik Ceko'],
        ['hu','Hungaria'],['ru','Rusia'],['tr','Turki']
    ]},
    { name: 'Amerika', items: [
        ['us','Amerika Serikat'],['ca','Kanada'],['mx','Meksiko'],['br','Brasil'],
        ['ar','Argentina'],['cl','Chili'],['co','Kolombia'],['pe','Peru']
    ]},
    { name: 'Asia', items: [
        ['id','Indonesia'],['cn','Tiongkok'],['jp','Jepang'],['kr','Korea Selatan'],
        ['in','India'],['sg','Singapura'],['hk','Hong Kong'],['tw','Taiwan'],
        ['th','Thailand'],['my','Malaysia'],['ph','Filipina'],['vn','Vietnam']
    ]},
    { name: 'Pasifik', items: [['au','Australia'],['nz','Selandia Baru']] },
    { name: 'Timur Tengah', items: [['sa','Arab Saudi'],['ae','Uni Emirat Arab'],['il','Israel']] },
    { name: 'Afrika', items: [['za','Afrika Selatan'],['ng','Nigeria'],['eg','Mesir'],['ke','Kenya']] }
];

const COUNTRY_NAMES = Object.fromEntries(
    COUNTRY_GROUPS.flatMap(g => g.items)
);

const selectedCountries = new Set();

function countryFlag(code) {
    return `<img class="cp-flag" src="https://flagcdn.com/w20/${code}.png"
        alt="" loading="lazy" onerror="this.style.visibility='hidden'">`;
}

function updateCountryTrigger() {
    const text = document.getElementById('countryTriggerText');
    const count = document.getElementById('countryCount');
    const n = selectedCountries.size;

    if (n === 0) {
        text.textContent = 'Semua Negara';
        count.textContent = 'Semua negara';
    } else if (n <= 2) {
        text.textContent = [...selectedCountries]
            .map(c => COUNTRY_NAMES[c] || c.toUpperCase()).join(', ');
        count.textContent = n + ' negara dipilih';
    } else {
        text.textContent = n + ' negara dipilih';
        count.textContent = n + ' negara dipilih';
    }
}

function renderCountryPicker() {
    const keyword = document.getElementById('countrySearch').value.trim().toLowerCase();
    const list = document.getElementById('countryList');
    const chips = document.getElementById('countryChips');

    chips.innerHTML = [...selectedCountries].map(code => `
        <span class="country-chip">
            ${countryFlag(code)} ${code.toUpperCase()}
            <button type="button" data-remove="${code}" aria-label="Hapus">&times;</button>
        </span>
    `).join('');

    let html = '';

    COUNTRY_GROUPS.forEach(group => {
        const items = group.items.filter(([code, name]) =>
            !keyword || name.toLowerCase().includes(keyword) || code.includes(keyword)
        );

        if (!items.length) return;

        html += `
            <div class="country-group-title">${group.name}
                <small>(${items.length})</small></div>
            <div class="country-grid">
                ${items.map(([code, name]) => `
                    <button type="button"
                        class="country-item ${selectedCountries.has(code) ? 'selected' : ''}"
                        data-code="${code}">
                        ${countryFlag(code)}
                        <span>${name}</span>
                        <span class="check">&#10003;</span>
                    </button>
                `).join('')}
            </div>
        `;
    });

    list.innerHTML = html || '<div class="country-empty">Negara tidak ditemukan.</div>';
    updateCountryTrigger();
}

function setupCountryPicker() {
    const picker = document.getElementById('countryPicker');
    const panel = document.getElementById('countryPanel');

    document.getElementById('countryTrigger').addEventListener('click', () => {
        panel.hidden = !panel.hidden;
        if (!panel.hidden) document.getElementById('countrySearch').focus();
    });

    document.getElementById('countrySearch').addEventListener('input', renderCountryPicker);

    document.getElementById('countryList').addEventListener('click', e => {
        const btn = e.target.closest('[data-code]');
        if (!btn) return;
        const code = btn.dataset.code;
        selectedCountries.has(code) ? selectedCountries.delete(code) : selectedCountries.add(code);
        renderCountryPicker();
    });

    document.getElementById('countryChips').addEventListener('click', e => {
        const btn = e.target.closest('[data-remove]');
        if (!btn) return;
        selectedCountries.delete(btn.dataset.remove);
        renderCountryPicker();
    });

    document.getElementById('countrySelectAll').addEventListener('click', () => {
        COUNTRY_GROUPS.forEach(g => g.items.forEach(([c]) => selectedCountries.add(c)));
        renderCountryPicker();
    });

    document.getElementById('countryClearAll').addEventListener('click', () => {
        selectedCountries.clear();
        renderCountryPicker();
    });

    document.getElementById('countryApply').addEventListener('click', () => {
        panel.hidden = true;
        loadEconomicCalendar();
    });

    document.addEventListener('click', e => {
        if (!picker.contains(e.target) && !panel.hidden) {
            panel.hidden = true;
            loadEconomicCalendar();
        }
    });

    renderCountryPicker();
}

function escapeCalendarHTML(value) {
    return String(value ?? '-').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function getImpactInfo(impact) {
    const value = Number(impact);

    if (value === 3) {
        return { label: 'Tinggi', className: 'impact-high' };
    }

    if (value === 2) {
        return { label: 'Sedang', className: 'impact-medium' };
    }

    if (value === 1) {
        return { label: 'Rendah', className: 'impact-low' };
    }

    return { label: 'Tidak diketahui', className: 'impact-low' };
}

function formatCalendarDate(dateValue) {
    if (!dateValue) return '-';

    const parts = String(dateValue).split('-');

    if (parts.length !== 3) return escapeCalendarHTML(dateValue);

    const date = new Date(
        Number(parts[0]),
        Number(parts[1]) - 1,
        Number(parts[2])
    );

    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

function getCalendarFilters() {
    return {
        date: document.getElementById('calendarDate').value,
        start_date: document.getElementById('calendarStartDate').value,
        end_date: document.getElementById('calendarEndDate').value,
        country: [...selectedCountries].join(','),
        currency: document.getElementById('calendarCurrency').value,
        impact: document.getElementById('calendarImpact').value,
        search: document.getElementById('calendarSearch').value.trim()
    };
}


function buildCalendarURL(filters = getCalendarFilters()) {
    const url = new URL(economicCalendarEndpoint, window.location.origin);

    Object.entries(filters).forEach(([key, value]) => {
        if (value !== '') {
            url.searchParams.set(key, value);
        }
    });

    return url;
}


async function fetchCalendarData(filters = {}) {
    const response = await fetch(buildCalendarURL(filters), {
        headers: { 'Accept': 'application/json' }
    });

    const result = await response.json();

    if (!response.ok || !Array.isArray(result.data)) {
        throw new Error(result.message || 'Gagal mengambil data kalender.');
    }

    return result;
}

async function loadCalendarFilterOptions() {
    const currencySelect = document.getElementById('calendarCurrency');

    const result = await fetchCalendarData();

    const currencies = [...new Set(
        result.data.map(event =>
            String(event.currency ?? '').trim().toUpperCase()
        ).filter(Boolean)
    )].sort();

    currencySelect.innerHTML =
        '<option value="">Semua Mata Uang</option>' +
        currencies.map(currency => `
            <option value="${escapeCalendarHTML(currency)}">
                ${escapeCalendarHTML(currency)}
            </option>
        `).join('');
}

function renderEconomicCalendar(events) {
    const tbody = document.getElementById('economicCalendarBody');
    const resultInfo = document.getElementById('calendarResultInfo');

    economicCalendarEvents = events;

    if (!events.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9">
                    <div class="economic-calendar-status">
                        Tidak ada data ekonomi yang sesuai dengan filter.
                    </div>
                </td>
            </tr>
        `;

        resultInfo.textContent = 'Tidak ada data yang ditemukan.';
        return;
    }

    tbody.innerHTML = events.map((event, index) => {
        const impact = getImpactInfo(event.impact);

        return `
            <tr>
                <td class="calendar-date">
                    ${formatCalendarDate(event.date)}
                </td>

                <td class="calendar-time">
                    ${escapeCalendarHTML(event.time)}
                </td>

                <td class="calendar-currency">
                    ${escapeCalendarHTML(event.currency)}
                </td>

                <td>
                    <span class="economic-calendar-impact ${impact.className}">
                        <span class="economic-calendar-impact-stars">
                            ${'★'.repeat(Number(event.impact) || 1)}
                        </span>
                        <span>${impact.label}</span>
                    </span>
                </td>

                <td>${escapeCalendarHTML(event.title)}</td>

                <td>${escapeCalendarHTML(event.actual)}</td>
                <td>${escapeCalendarHTML(event.forecast)}</td>
                <td>${escapeCalendarHTML(event.previous)}</td>

                <td>
                    <button type="button"
                        class="calendar-detail-button"
                        onclick="showCalendarDetail(${index})">
                        Lihat Detail
                    </button>
                </td>
            </tr>
        `;
    }).join('');

    resultInfo.textContent =
        `Menampilkan ${events.length} peristiwa ekonomi.`;
}

async function loadEconomicCalendar(silent = false) {
    const currentRequest = ++calendarRequestNumber;
    const tbody = document.getElementById('economicCalendarBody');

    if (!silent) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9">
                    <div class="economic-calendar-status">
                        Memuat data kalender ekonomi...
                    </div>
                </td>
            </tr>
        `;
    }

    try {
        const filters = getCalendarFilters();

        if (
            filters.start_date &&
            filters.end_date &&
            filters.start_date > filters.end_date
        ) {
            throw new Error('Tanggal awal tidak boleh melebihi tanggal akhir.');
        }

        if (filters.date && (filters.start_date || filters.end_date)) {
            throw new Error(
                'Gunakan tanggal tertentu atau rentang tanggal, bukan keduanya sekaligus.'
            );
        }

        const result = await fetchCalendarData(filters);

        // Mengabaikan respons lama jika pengguna mengganti filter.
        if (currentRequest !== calendarRequestNumber) return;

        renderEconomicCalendar(result.data);

        document.getElementById('calendarLastUpdated').textContent =
            'Diperbarui: ' + new Date().toLocaleTimeString('id-ID');

    } catch (error) {
        if (currentRequest !== calendarRequestNumber) return;

        console.error('Kalender ekonomi:', error);

        if (!silent) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="9">
                        <div class="economic-calendar-status economic-calendar-error">
                            ${escapeCalendarHTML(error.message)}
                        </div>
                    </td>
                </tr>
            `;

            document.getElementById('calendarResultInfo').textContent =
                'Gagal memuat data kalender.';
        }
    }
}

function setCalendarQuickFilter(type) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function getMonday(date) {
        const monday = new Date(date);
        const day = monday.getDay();
        const difference = day === 0 ? -6 : 1 - day;

        monday.setDate(monday.getDate() + difference);
        monday.setHours(0, 0, 0, 0);

        return monday;
    }


    let startDate = new Date(today);
    let endDate = new Date(today);

    switch (type) {
        case 'yesterday':
            startDate.setDate(today.getDate() - 1);
            endDate = new Date(startDate);
            break;

        case 'today':
            break;

        case 'tomorrow':
            startDate.setDate(today.getDate() + 1);
            endDate = new Date(startDate);
            break;

        case 'lastWeek':
            startDate = getMonday(today);
            startDate.setDate(startDate.getDate() - 7);

            endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + 6);
            break;

        case 'thisWeek':
            startDate = getMonday(today);

            endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + 6);
            break;

        case 'nextWeek':
            startDate = getMonday(today);
            startDate.setDate(startDate.getDate() + 7);

            endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + 6);
            break;
    }

    const dateInput = document.getElementById('calendarDate');
    const startInput = document.getElementById('calendarStartDate');
    const endInput = document.getElementById('calendarEndDate');

    // Untuk filter harian
    if (
        type === 'yesterday' ||
        type === 'today' ||
        type === 'tomorrow'
    ) {
        dateInput.value = formatDate(startDate);

        startInput.value = '';
        endInput.value = '';
    } else {
        // Untuk filter mingguan
        dateInput.value = '';

        startInput.value = formatDate(startDate);
        endInput.value = formatDate(endDate);
    }

    // Tandai tombol aktif
    document.querySelectorAll(
        '.economic-calendar-quick-filter button'
    ).forEach(button => {
        button.classList.remove('active');
    });

    const clickedButton = document.querySelector(
        `.economic-calendar-quick-filter button[onclick="setCalendarQuickFilter('${type}')"]`
    );

    if (clickedButton) {
        clickedButton.classList.add('active');
    }

    loadEconomicCalendar();
}

function resetEconomicCalendarFilters() {
    document.getElementById('calendarDate').value = '';
    document.getElementById('calendarStartDate').value = '';
    document.getElementById('calendarEndDate').value = '';

    selectedCountries.clear();
    renderCountryPicker();
    document.getElementById('calendarCurrency').value = '';
    document.getElementById('calendarImpact').value = '';
    document.getElementById('calendarSearch').value = '';

    // Hapus status tombol filter cepat
    document.querySelectorAll(
        '.economic-calendar-quick-filter button'
    ).forEach(button => {
        button.classList.remove('active');
    });

    // Muat ulang data
    loadEconomicCalendar();
}

function showCalendarDetail(index) {
    const event = economicCalendarEvents[index];

    if (!event) return;

    const details = event.details || {};
    const history = Array.isArray(details.history) ? details.history : [];
    const impact = getImpactInfo(event.impact);

    const impactStars = '★'.repeat(Number(event.impact) || 1);

    document.getElementById('calendarDetailTitle').textContent =
        event.title || 'Detail Peristiwa Ekonomi';

    const historyHTML = history.length
        ? `
            <div class="calendar-history-wrap">
                <table class="calendar-history-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Sebelumnya</th>
                            <th>Perkiraan</th>
                            <th>Aktual</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${history.map(item => `
                            <tr>
                                <td>${formatCalendarDate(item.date)}</td>
                                <td>${escapeCalendarHTML(item.previous)}</td>
                                <td>${escapeCalendarHTML(item.forecast)}</td>
                                <td>${escapeCalendarHTML(item.actual)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `
        : '<p>Riwayat data belum tersedia.</p>';

    document.getElementById('calendarDetailContent').innerHTML = `
        <div class="calendar-detail-meta">
            <span>${formatCalendarDate(event.date)}</span>
            <span>Waktu: ${escapeCalendarHTML(event.time)}</span>
            <span>${escapeCalendarHTML(event.currency)}</span>
            <span>${escapeCalendarHTML(event.countryCode?.toUpperCase())}</span>
            <span>Dampak: ${impact.label}</span>
        </div>

        <div class="calendar-detail-values">
            <div class="calendar-detail-value">
                <small>Aktual</small>
                <strong>${escapeCalendarHTML(event.actual)}</strong>
            </div>

            <div class="calendar-detail-value">
                <small>Perkiraan</small>
                <strong>${escapeCalendarHTML(event.forecast)}</strong>
            </div>

            <div class="calendar-detail-value">
                <small>Sebelumnya</small>
                <strong>${escapeCalendarHTML(event.previous)}</strong>
            </div>
        </div>

        <div class="calendar-detail-section">
            <h3>Informasi Indikator</h3>
            <p><strong>Sumber data:</strong> ${escapeCalendarHTML(details.sources)}</p>
            <p><strong>Pengukuran:</strong> ${escapeCalendarHTML(details.measures)}</p>
            <p><strong>Pengaruh umum:</strong> ${escapeCalendarHTML(details.usualEffect)}</p>
            <p><strong>Frekuensi rilis:</strong> ${escapeCalendarHTML(details.frequency)}</p>
        </div>

        ${details.notes ? `
            <div class="calendar-detail-section">
                <h3>Catatan</h3>
                <p>${escapeCalendarHTML(details.notes)}</p>
            </div>
        ` : ''}

        <div class="calendar-detail-section">
            <h3>Riwayat Data Ekonomi</h3>
            ${historyHTML}
        </div>
    `;

    document.getElementById('calendarDetailModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeCalendarDetail() {
    document.getElementById('calendarDetailModal').classList.remove('show');
    document.body.style.overflow = '';
}

function closeCalendarDetailOutside(event) {
    if (event.target.id === 'calendarDetailModal') {
        closeCalendarDetail();
    }
}

function searchEconomicCalendar() {
    clearTimeout(calendarSearchTimer);
    loadEconomicCalendar();
}

function downloadEconomicCalendarPDF() {
    window.print();
}

function downloadEconomicCalendarCSV() {
    if (!economicCalendarEvents.length) {
        alert('Tidak ada data untuk diunduh.');
        return;
    }

    const header = [
        'Tanggal', 'Waktu', 'Mata Uang', 'Negara', 'Dampak',
        'Peristiwa Ekonomi', 'Aktual', 'Perkiraan', 'Sebelumnya'
    ];

    const rows = economicCalendarEvents.map(event => [
        event.date,
        event.time,
        event.currency,
        (event.countryCode || '').toUpperCase(),
        getImpactInfo(event.impact).label,
        event.title,
        event.actual,
        event.forecast,
        event.previous
    ]);

    const csv = [header, ...rows]
        .map(row => row
            .map(cell => `"${String(cell ?? '-').replace(/"/g, '""')}"`)
            .join(';'))
        .join('\r\n');

    // \uFEFF agar Excel membaca UTF-8 dengan benar
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const today = new Date().toISOString().slice(0, 10);

    link.href = URL.createObjectURL(blob);
    link.download = `kalender-ekonomi-${today}.csv`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(link.href);
}

// Event filter.
document.addEventListener('DOMContentLoaded', async function () {
    const filterIds = [
        'calendarDate',
        'calendarStartDate',
        'calendarEndDate',
        'calendarCurrency',
        'calendarImpact',
    ];

    setupCountryPicker();

    filterIds.forEach(id => {
    document.getElementById(id).addEventListener('change', () => {
        if (['calendarDate', 'calendarStartDate', 'calendarEndDate'].includes(id)) {
            document.querySelectorAll('.economic-calendar-quick-filter button')
                .forEach(b => b.classList.remove('active'));
        }
        loadEconomicCalendar();
    });
});

    document.getElementById('calendarSearch').addEventListener('input', () => {
        clearTimeout(calendarSearchTimer);

        calendarSearchTimer = setTimeout(() => {
            loadEconomicCalendar();
        }, 400);
    });

    document.getElementById('calendarSearch').addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            searchEconomicCalendar();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeCalendarDetail();
        }
    });

    try {
        await loadCalendarFilterOptions();
        await loadEconomicCalendar();

    } catch (error) {
        console.error(error);

        document.getElementById('calendarResultInfo').textContent =
            'Pilihan filter gagal dimuat. Periksa koneksi API.';

        document.getElementById('economicCalendarBody').innerHTML = `
            <tr>
                <td colspan="9">
                    <div class="economic-calendar-status economic-calendar-error">
                        ${escapeCalendarHTML(error.message)}
                    </div>
                </td>
            </tr>
        `;
    }

    // Refresh otomatis setiap 60 detik.
    setInterval(() => {
        loadEconomicCalendar(true);
    }, 60000);
});
</script>

@endsection
