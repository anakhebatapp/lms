<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Literasi Keuangan Berkelanjutan{{ isset($isPreview) && $isPreview ? ' (Preview)' : '' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #d1d5db; }
        .font-serif { font-family: 'Playfair Display', serif; }

        @page { size: 297mm 210mm; margin: 0; }

        @media print {
            body { background: white; }
            .no-print { display: none !important; }
            .page { box-shadow: none; margin: 0; }
        }

        @media screen {
            .page { margin: 20px auto; box-shadow: 0 4px 20px rgba(0,0,0,.2); }
        }

        .page {
            width: 297mm;
            height: 210mm;
            background: white;
            position: relative;
            overflow: hidden;
            page-break-after: always;
            page-break-inside: avoid;
        }
        .page:last-of-type { page-break-after: auto; }

        /* ===== PAGE 1 ===== */
        .cert-inner {
            position: absolute;
            inset: 10mm;
            border: 3px double #e5e7eb;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 12mm 20mm;
        }
        .corner { position: absolute; width: 60px; height: 60px; opacity: .45; }
        .corner-tl { top: 0; left: 0; border-top: 14px solid #eab308; border-left: 14px solid #eab308; border-radius: 12px 0 0 0; }
        .corner-tr { top: 0; right: 0; border-top: 14px solid #eab308; border-right: 14px solid #eab308; border-radius: 0 12px 0 0; opacity: .25; }
        .corner-bl { bottom: 0; left: 0; border-bottom: 14px solid #eab308; border-left: 14px solid #eab308; border-radius: 0 0 0 12px; opacity: .25; }
        .corner-br { bottom: 0; right: 0; border-bottom: 14px solid #eab308; border-right: 14px solid #eab308; border-radius: 0 0 12px 0; }

        .cert-title { font-size: 56px; font-weight: 700; color: #1f2937; text-transform: uppercase; letter-spacing: 4px; }
        .cert-subtitle { font-size: 14px; color: #9ca3af; text-transform: uppercase; letter-spacing: 8px; margin-top: 4px; }
        .cert-divider { display: flex; align-items: center; gap: 12px; margin: 16px 0; }
        .cert-divider span { color: #eab308; font-size: 18px; }
        .cert-divider div { width: 50px; height: 1px; background: linear-gradient(to right, transparent, #eab308); }
        .cert-given { font-size: 18px; color: #6b7280; font-style: italic; }
        .cert-name { font-size: 46px; font-weight: 700; color: #111827; border-bottom: 2px solid #d1d5db; padding-bottom: 10px; margin-top: 8px; display: inline-block; padding-left: 40px; padding-right: 40px; }
        .cert-desc { font-size: 16px; color: #4b5563; margin-top: 16px; max-width: 600px; line-height: 1.6; }
        .cert-program { font-size: 26px; font-weight: 700; color: #1e3a5f; margin-top: 6px; }
        .cert-modules { font-size: 12px; color: #9ca3af; margin-top: 3px; }

        .cert-footer { display: flex; justify-content: space-between; align-items: flex-end; width: 100%; margin-top: auto; padding-top: 10px; }
        .cert-footer-left { text-align: center; }
        .cert-footer-left .label { font-size: 9px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 2px; }
        .cert-footer-left .number { font-size: 15px; font-family: monospace; color: #111827; border-bottom: 1px solid #d1d5db; padding-bottom: 2px; margin-top: 2px; }
        .cert-footer-left .date { font-size: 11px; color: #6b7280; margin-top: 3px; }
        .cert-footer-right { text-align: center; width: 180px; }
        .cert-footer-right img { height: 50px; margin: 0 auto 4px; object-fit: contain; filter: grayscale(1); display: block; }
        .cert-footer-right .sig-placeholder { height: 50px; display: flex; align-items: center; justify-content: center; color: #d1d5db; font-style: italic; font-size: 11px; }
        .cert-footer-right .sig-line { border-top: 1px solid #9ca3af; padding-top: 4px; }
        .cert-footer-right .sig-name { font-weight: 700; color: #1f2937; font-size: 14px; }
        .cert-footer-right .sig-role { font-size: 10px; color: #6b7280; text-transform: uppercase; }
        .cert-bottomtext { font-size: 8px; color: #bcbcbc; margin-top: 8px; }

        /* ===== PAGE 2 ===== */
        .trans-inner { padding: 10mm 14mm; display: flex; flex-direction: column; height: 100%; }
        .trans-header { text-align: center; margin-bottom: 10px; }
        .trans-title { font-size: 22px; font-weight: 700; color: #1f2937; text-transform: uppercase; letter-spacing: 3px; }
        .trans-subtitle { font-size: 9px; color: #9ca3af; text-transform: uppercase; letter-spacing: 5px; margin-top: 2px; }
        .trans-info { display: flex; justify-content: space-between; font-size: 11px; border-bottom: 1px solid #e5e7eb; padding-bottom: 8px; margin-bottom: 10px; }
        .trans-info .bold { font-weight: 700; color: #1f2937; }
        .trans-info span { color: #4b5563; }

        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #1e293b; color: white; }
        th { padding: 7px 10px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        th:first-child { border-radius: 6px 0 0 0; text-align: left; }
        th:last-child { border-radius: 0 6px 0 0; }
        th.center { text-align: center; }
        td { padding: 7px 10px; font-size: 11px; }
        td.center { text-align: center; }
        td.bold { font-weight: 700; }
        tbody tr { border-bottom: 1px solid #f1f5f9; }
        tbody tr:nth-child(odd) { background: #f8fafc; }
        .score-good { color: #15803d; font-weight: 700; }
        .score-warn { color: #d97706; font-weight: 700; }
        tfoot tr { background: #1e293b; color: white; font-weight: 700; }
        tfoot td:first-child { border-radius: 0 0 0 6px; }
        tfoot td:last-child { border-radius: 0 0 6px 0; }

        .trans-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: auto; padding-top: 12px; }
        .trans-footer-left { font-size: 8px; color: #bcbcbc; max-width: 280px; }
        .trans-footer-right { text-align: center; width: 160px; }
        .trans-footer-right img { height: 44px; margin: 0 auto 4px; object-fit: contain; filter: grayscale(1); display: block; }
        .trans-footer-right .sig-placeholder { height: 44px; display: flex; align-items: center; justify-content: center; color: #d1d5db; font-style: italic; font-size: 10px; }
        .trans-footer-right .sig-line { border-top: 1px solid #9ca3af; padding-top: 3px; }
        .trans-footer-right .sig-name { font-weight: 700; color: #1f2937; font-size: 11px; }
        .trans-footer-right .sig-role { font-size: 8px; color: #6b7280; }

        .btn-bar { position: fixed; top: 16px; right: 16px; z-index: 50; display: flex; gap: 10px; }
        .btn { padding: 8px 20px; border-radius: 999px; font-size: 13px; font-weight: 700; border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-blue { background: #2563eb; color: white; box-shadow: 0 4px 12px rgba(37,99,235,.3); }
        .btn-blue:hover { background: #1d4ed8; }
        .btn-gray { background: #475569; color: white; }
        .btn-gray:hover { background: #334155; }
        .preview-bar { margin: 20px auto; padding: 12px 16px; border-left: 4px solid #f59e0b; background: #fffbeb; border-radius: 6px; font-size: 13px; font-weight: 700; color: #92400e; }
    </style>
</head>
<body>

    <div class="btn-bar no-print">
        @if(isset($isPreview) && $isPreview)
        <a href="{{ route('dosen.certificate-settings.edit') }}" class="btn btn-gray">← Kembali</a>
        @endif
        <button onclick="window.print()" class="btn btn-blue">🖨️ Cetak / Simpan PDF</button>
    </div>

    @if(isset($isPreview) && $isPreview)
    <div class="preview-bar no-print" style="width:297mm;">
        ⚠️ Mode Preview — Data contoh. Sertifikat asli berisi data mahasiswa sebenarnya.
    </div>
    @endif

    @php
        if(isset($isPreview) && $isPreview && isset($previewData)) {
            $studentName = $previewData['student_name'];
            $certNumber = $previewData['certificate_number'];
            $issuedAt = $previewData['issued_at'];
            $dosenName = $previewData['dosen_name'];
            $signaturePath = $previewData['signature_path'];
            $modules = $previewData['modules'];
        } else {
            $data = json_decode($cert->transcript_data, true);
            $studentName = $cert->user->name;
            $certNumber = $cert->certificate_number;
            $issuedAt = $cert->issued_at;
            $dosenName = $data['dosen_name'] ?? 'Dosen Pengampu';
            $signaturePath = $data['signature_path'] ?? null;
            $modules = $data['modules'] ?? [];
        }
        $totalJP = collect($modules)->sum('learning_hours');
        $avgScore = count($modules) > 0 ? round(collect($modules)->avg('score'), 1) : 0;
    @endphp

    {{-- ══════ PAGE 1: SERTIFIKAT ══════ --}}
    <div class="page">
        <div class="corner corner-tl"></div>
        <div class="corner corner-tr"></div>
        <div class="corner corner-bl"></div>
        <div class="corner corner-br"></div>

        <div class="cert-inner">
            <div class="cert-title font-serif">Sertifikat</div>
            <div class="cert-subtitle">Certificate of Completion</div>

            <div class="cert-divider">
                <div style="background:linear-gradient(to right,transparent,#eab308)"></div>
                <span>✦</span>
                <div style="background:linear-gradient(to left,transparent,#eab308)"></div>
            </div>

            <div class="cert-given">Diberikan kepada:</div>
            <div class="cert-name font-serif">{{ $studentName }}</div>

            <div class="cert-desc">Telah menyelesaikan dengan baik seluruh materi dan evaluasi pada program:</div>
            <div class="cert-program">Program Literasi Keuangan Berkelanjutan</div>
            <div class="cert-modules">Terdiri dari 6 Modul Pembelajaran</div>

            <div class="cert-footer">
                <div class="cert-footer-left">
                    <div class="label">Nomor Sertifikat</div>
                    <div class="number">{{ $certNumber }}</div>
                    <div class="date">{{ \Carbon\Carbon::parse($issuedAt)->format('d F Y') }}</div>
                </div>
                <div class="cert-footer-right">
                    @if($signaturePath)
                        <img src="{{ Storage::url($signaturePath) }}" alt="TTD">
                    @else
                        <div class="sig-placeholder">Digital Signature</div>
                    @endif
                    <div class="sig-line">
                        <div class="sig-name">{{ $dosenName }}</div>
                        <div class="sig-role">Dosen Pengampu</div>
                    </div>
                </div>
            </div>
            <div class="cert-bottomtext">Diterbitkan oleh Sistem Learning Management System.</div>
        </div>
    </div>

    {{-- ══════ PAGE 2: TRANSKRIP ══════ --}}
    <div class="page">
        <div class="trans-inner">
            <div class="trans-header">
                <div class="trans-title font-serif">Transkrip Nilai</div>
                <div class="trans-subtitle">Academic Transcript</div>
            </div>

            <div class="trans-info">
                <div>
                    <div><span class="bold">Nama:</span> <span>{{ $studentName }}</span></div>
                    <div><span class="bold">Program:</span> <span>Literasi Keuangan Berkelanjutan</span></div>
                </div>
                <div style="text-align:right;">
                    <div><span class="bold">No. Sertifikat:</span> <span>{{ $certNumber }}</span></div>
                    <div><span class="bold">Tanggal:</span> <span>{{ \Carbon\Carbon::parse($issuedAt)->format('d F Y') }}</span></div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="text-align:left;">Nama Modul</th>
                        <th class="center" style="width:140px;">Jam Pembelajaran (JP)</th>
                        <th class="center" style="width:100px;">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($modules as $idx => $mod)
                    <tr>
                        <td class="bold" style="color:#6b7280;">{{ $idx + 1 }}</td>
                        <td>{{ $mod['name'] }}</td>
                        <td class="center" style="font-family:monospace;color:#6b7280;">{{ $mod['learning_hours'] }}</td>
                        <td class="center {{ ($mod['score'] ?? 0) >= 75 ? 'score-good' : 'score-warn' }}">{{ number_format($mod['score'] ?? 0, 1) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-transform:uppercase;font-size:10px;letter-spacing:1px;">Total / Rata-rata</td>
                        <td class="center" style="font-family:monospace;">{{ $totalJP }} JP</td>
                        <td class="center">{{ number_format($avgScore, 1) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="trans-footer">
                <div class="trans-footer-left">
                    Transkrip ini merupakan bagian tidak terpisahkan dari sertifikat No. {{ $certNumber }}.
                </div>
                <div class="trans-footer-right">
                    @if($signaturePath)
                        <img src="{{ Storage::url($signaturePath) }}" alt="TTD">
                    @else
                        <div class="sig-placeholder">Digital Signature</div>
                    @endif
                    <div class="sig-line">
                        <div class="sig-name">{{ $dosenName }}</div>
                        <div class="sig-role">Dosen Pengampu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
