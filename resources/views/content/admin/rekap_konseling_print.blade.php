<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportTitle }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            color: #111827;
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
        }

        h1 {
            font-size: 20px;
            margin: 0 0 4px;
        }

        p {
            margin: 3px 0;
        }

        .header {
            align-items: flex-start;
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .actions button {
            background: #111827;
            border: 0;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 12px;
            padding: 8px 12px;
        }

        .notice {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            margin-bottom: 12px;
            padding: 8px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #9ca3af;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e5e7eb;
        }

        tr {
            break-inside: avoid;
        }

        .notes {
            white-space: pre-wrap;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            th {
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div>
            <h1>{{ $reportTitle }}</h1>
            <p>Periode:
                {{ ['all' => 'Semua periode', 'week' => 'Mingguan', 'month' => 'Bulanan', 'year' => 'Tahunan'][$reportPeriod] }}
                (tanggal acuan {{ $reportDate }})
            </p>
            <p>Total sesi: {{ $completedSessions->count() }}</p>
        </div>
        <div class="actions no-print">
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </header>

    <p class="notice no-print">
        Pada dialog cetak, pilih “Simpan sebagai PDF” atau “Microsoft Cetak ke PDF” untuk menyimpan berkas PDF.
    </p>

    <table>
        <thead>
            <tr>
                <th>Waktu selesai</th>
                <th>Guru BP</th>
                <th>Siswa, kelas, dan kontak</th>
                <th>Sumber dan alasan</th>
                <th>Tingkat masalah dan catatan</th>
                <th>Tindak lanjut</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($completedSessions as $session)
                @php
                    $student = $session->booking?->siswa;
                    $rosterStudent = $session->rujukanWalas?->daftarSiswaWalas;
                    $referral = $session->rujukanWalas;
                    $note = $session->catatanKonseling;
                @endphp
                <tr>
                    <td>{{ $session->selesai_pada ? \Illuminate\Support\Carbon::parse($session->selesai_pada)->format('d-m-Y H:i') : '-' }}</td>
                    <td>
                        {{ $session->guruBp?->nama_lengkap ?? '-' }}
                        <br>Tingkat {{ $session->guruBp?->tingkat ?? '-' }}
                    </td>
                    <td>
                        {{ $student?->nama_lengkap ?? $rosterStudent?->nama_siswa ?? 'Siswa tidak ditemukan' }}
                        <br>Kelas: {{ $student?->{'Asal Kelas'} ?? $rosterStudent?->kelas ?? '-' }}
                        <br>HP siswa: {{ $referral?->no_hp_siswa ?? $rosterStudent?->no_hp_siswa ?? $student?->no_wa ?? '-' }}
                        <br>HP orang tua: {{ $referral?->no_hp_orang_tua ?? $rosterStudent?->no_hp_orang_tua ?? '-' }}
                    </td>
                    <td>
                        {{ $session->booking ? 'Pengajuan siswa' : 'Rujukan wali kelas' }}
                        <br>{{ $session->booking?->alasan ?? $referral?->alasan ?? '-' }}
                    </td>
                    <td class="notes">
                        {{ ucfirst($note?->tingkat_masalah ?? '-') }}
                        <br>{{ $note?->catatan ?? 'Belum ada catatan' }}
                    </td>
                    <td class="notes">{{ $note?->tindak_lanjut ?: 'Belum ada tindak lanjut' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada sesi konseling pada penyaringan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>

</html>
