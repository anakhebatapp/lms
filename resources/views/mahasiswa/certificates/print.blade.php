<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Kelulusan - {{ $cert->certificate_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }

        .font-cursive {
            font-family: 'Great Vibes', cursive;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="no-print fixed top-4 right-4 z-50">
        <button onclick="window.print()"
            class="bg-blue-600 text-white px-6 py-2 rounded-full shadow-lg font-bold hover:bg-blue-700 transition flex items-center space-x-2">
            <span>🖨️</span> <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <!-- Certificate Container (Landscape A4ish) -->
    <div
        class="bg-white p-10 md:p-16 rounded-lg shadow-2xl w-full max-w-[1100px] border-[20px] border-double border-gray-100 text-center relative overflow-hidden">

        <!-- Ornaments -->
        <div
            class="absolute top-0 left-0 w-32 h-32 border-l-[20px] border-t-[20px] border-yellow-500 rounded-tl-3xl opacity-50">
        </div>
        <div
            class="absolute bottom-0 right-0 w-32 h-32 border-r-[20px] border-b-[20px] border-yellow-500 rounded-br-3xl opacity-50">
        </div>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-6xl text-gray-800 font-serif font-bold tracking-wide mb-2 uppercase">Sertifikat Kelulusan
            </h1>
            <p class="text-gray-500 text-lg uppercase tracking-[0.3em]">Certificate of Completion</p>
        </div>

        <div class="my-12">
            <p class="text-xl text-gray-500 italic mb-4">Diberikan kepada:</p>
            <h2
                class="text-5xl font-bold text-gray-900 border-b-2 border-gray-300 inline-block pb-4 px-12 mb-4 font-serif">
                {{ $cert->user->name }}
            </h2>
            <p class="text-lg text-gray-600 mt-6 max-w-2xl mx-auto leading-relaxed">
                Telah menyelesaikan dengan baik seluruh materi dan evaluasi pada kelas:
            </p>
            <h3 class="text-3xl font-bold text-blue-900 mt-2">{{ $cert->kelas->name }}</h3>
        </div>

        <div class="flex justify-between items-end mt-20 px-10">
            <div class="text-center">
                <p class="font-bold text-gray-400 text-sm mb-1 uppercase tracking-wider">Nomor Sertifikat</p>
                <p class="text-gray-900 font-mono text-xl border-b border-gray-300 pb-1">{{ $cert->certificate_number }}
                </p>
                <p class="text-gray-500 text-sm mt-1">Tanggal: {{ $cert->issued_at->format('d F Y') }}</p>
            </div>

            <div class="text-center w-64">
                @if($cert->kelas->cert_signature)
                    <img src="{{ Storage::url($cert->kelas->cert_signature) }}"
                        class="h-20 mx-auto mb-2 object-contain filter grayscale" alt="Signature">
                @else
                    <div class="h-20 flex items-center justify-center text-gray-300 italic">Digital Signature</div>
                @endif
                <div class="border-t border-gray-400 pt-2">
                    <p class="font-bold text-gray-800">{{ $cert->kelas->dosen->name }}</p>
                    <p class="text-sm text-gray-500 uppercase">Dosen Pengampu</p>
                </div>
            </div>
        </div>

        <div class="mt-12 text-xs text-gray-400">
            Sertifikat ini diterbitkan secara otomatis oleh Sistem Learning Management System.
        </div>
    </div>

</body>

</html>