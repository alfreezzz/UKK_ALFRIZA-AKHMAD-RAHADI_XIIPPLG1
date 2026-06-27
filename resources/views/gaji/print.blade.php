<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $gaji->karyawan->nama }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet"/>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 32px 16px;
        }

        /* Print button area */
        .no-print {
            text-align: center;
            margin-bottom: 24px;
        }

        .print-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            transition: background 0.15s;
        }

        .print-button:hover { background: #1d4ed8; }

        /* Slip card */
        .slip-container {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        }

        /* Top accent bar */
        .slip-header-bar {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 60%, #3b82f6 100%);
            padding: 32px 40px 28px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .slip-header-bar::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }

        .slip-header-bar::after {
            content: '';
            position: absolute;
            bottom: -50px; right: 60px;
            width: 100px; height: 100px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .slip-title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .slip-subtitle {
            font-size: 12px;
            opacity: 0.75;
            letter-spacing: 0.02em;
        }

        .slip-badge {
            display: inline-block;
            margin-top: 14px;
            padding: 4px 12px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 99px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        /* Body */
        .slip-body {
            padding: 32px 40px;
        }

        /* Section */
        .section { margin-bottom: 28px; }

        .section-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #2563eb;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        /* Info grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 24px;
        }

        .info-item { }

        .info-label {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        /* Amount rows */
        .amount-table { width: 100%; border-collapse: collapse; }

        .amount-table tr td {
            padding: 9px 0;
            font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
        }

        .amount-table tr:last-child td { border-bottom: none; }

        .amount-table .label { color: #475569; font-weight: 500; }

        .amount-table .value {
            text-align: right;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            color: #1e293b;
        }

        /* Deduction */
        .amount-table .deduct .value { color: #dc2626; }

        /* Divider */
        .section-divider {
            border: none;
            border-top: 1px dashed #cbd5e1;
            margin: 4px 0 12px;
        }

        /* Total box */
        .total-box {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1.5px solid #86efac;
            border-radius: 10px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
        }

        .total-label {
            font-size: 13px;
            font-weight: 700;
            color: #166534;
            letter-spacing: 0.03em;
        }

        .total-amount {
            font-size: 20px;
            font-weight: 700;
            color: #15803d;
            font-variant-numeric: tabular-nums;
        }

        /* Footer */
        .slip-footer {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .slip-footer-left {
            font-size: 11px;
            color: #94a3b8;
            line-height: 1.7;
        }

        .slip-footer-right {
            text-align: right;
            font-size: 11px;
            color: #94a3b8;
        }

        .stamp-line {
            margin-top: 40px;
            width: 130px;
            border-top: 1px solid #94a3b8;
            padding-top: 6px;
            font-size: 11px;
            color: #64748b;
            text-align: center;
        }

        /* ── Print ── */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .no-print { display: none; }

            .slip-container {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }

            .slip-header-bar {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .total-box {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            @page {
                margin: 12mm;
                size: A4;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="print-button" onclick="window.print()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-6 0h.008v.008H12V10.5Z"/>
            </svg>
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="slip-container">

        {{-- Header --}}
        <div class="slip-header-bar">
            <div class="slip-title">SLIP GAJI KARYAWAN</div>
            <div class="slip-subtitle">SIPdPGK — Sistem Informasi Pengelolaan dan Pencatatan Gaji Karyawan</div>
            <div class="slip-badge">
                {{ \Carbon\Carbon::parse($gaji->periode->periode_awal)->format('M Y') }}
                &nbsp;–&nbsp;
                {{ \Carbon\Carbon::parse($gaji->periode->periode_akhir)->format('M Y') }}
            </div>
        </div>

        <div class="slip-body">

            {{-- Data Karyawan --}}
            <div class="section">
                <div class="section-title">Data Karyawan</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $gaji->karyawan->nama }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">NIK</div>
                        <div class="info-value">{{ $gaji->karyawan->nik }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jabatan</div>
                        <div class="info-value">{{ $gaji->karyawan->jabatan->jabatan ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Periode</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($gaji->periode->periode_awal)->format('d M Y') }}
                            –
                            {{ \Carbon\Carbon::parse($gaji->periode->periode_akhir)->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rincian Gaji --}}
            <div class="section">
                <div class="section-title">Rincian Penghasilan</div>
                <table class="amount-table">
                    <tr>
                        <td class="label">Gaji Pokok</td>
                        <td class="value">Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tunjangan Lembur</td>
                        <td class="value">Rp {{ number_format($gaji->lembur, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"><hr class="section-divider"></td>
                    </tr>
                    <tr>
                        <td class="label" style="font-weight:700; color:#1e293b;">Total Penghasilan</td>
                        <td class="value" style="color:#1e293b;">Rp {{ number_format($gaji->total_penghasilan, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            {{-- Potongan --}}
            <div class="section">
                <div class="section-title">Potongan</div>
                <table class="amount-table">
                    <tr class="deduct">
                        <td class="label">Pinjaman Karyawan</td>
                        <td class="value">
                            @if ($gaji->pinjaman_karyawan > 0)
                                – Rp {{ number_format($gaji->pinjaman_karyawan, 0, ',', '.') }}
                            @else
                                <span style="color:#94a3b8; font-weight:400;">Tidak ada</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Total bersih --}}
            <div class="total-box">
                <div class="total-label">GAJI BERSIH DITERIMA</div>
                <div class="total-amount">Rp {{ number_format($gaji->gaji_bersih, 0, ',', '.') }}</div>
            </div>

            {{-- Footer slip --}}
            <div class="slip-footer">
                <div class="slip-footer-left">
                    <div>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</div>
                    <div style="margin-top:4px; font-size:10px;">Dokumen ini merupakan bukti sah penggajian karyawan.</div>
                </div>
                <div class="slip-footer-right">
                    <div>Mengetahui,</div>
                    <div class="stamp-line">HRD / Pimpinan</div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>