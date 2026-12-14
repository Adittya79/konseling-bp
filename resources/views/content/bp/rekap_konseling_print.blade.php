<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportTitle ?? 'Rekap Hasil Konseling' }} - {{ $guruBp->nama_lengkap }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            color: #111827;
            font-family: Arial, sans-serif;
            font-size: 11px;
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

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions button,
        .actions a {
            background: #111827;
            border: 0;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 12px;
            padding: 8px 12px;
            text-decoration: none;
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
            <h1>{{ $reportTitle ?? 'Rekap Hasil Konseling' }}</h1>
            <p>Guru BP: {{ $guruBp->nama_lengkap }} — Tingkat {{ $guruBp->tingkat ?? '-' }}</p>
            <p>Periode: {{ ['all' => 'Semua periode', 'week' => 'Mingguan', 'month' => 'Bulanan', 'year' => 'Tahunan'][$period] }}
                (tanggal acuan {{ $periodDate }})</p>
            @if ($search !== '')
                <p>Pencarian: {{ $search }}</p>
            @endif
            <p>Total catatan: {{ $rekaplist->count() }}</p>
        </div>
        <div class="actions no-print">
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
            <a href="{{ route('rekap_konseling', ['search' => $search, 'period' => $period, 'date' => $periodDate]) }}">
                Kembali ke rekap
            </a>
        </div>
    </header>

    <p class="notice no-print">
        Pada dialog cetak, pilih “Simpan sebagai PDF” untuk menyimpan berkas PDF.
    </p>

    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Tingkat masalah</th>
                <th>Alasan pengajuan / rujukan</th>
                <th>Catatan konseling</th>
                <th>Tindak lanjut</th>
                <th>Tanggal sesi/catatan</th>
                <th>No. HP siswa</th>
                <th>No. HP orang tua</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekaplist as $rekap)
                @php
                    $rosterStudent = $rekap->daftarSiswaWalas;
                    $date = $rekap->jadwal?->selesai_pada
                        ?? $rekap->jadwal?->jadwal_konseling
                        ?? $rekap->created_at;
                @endphp
                <tr>
                    <td>{{ $rekap->siswa?->nama_lengkap ?? $rosterStudent?->nama_siswa ?? 'Siswa tidak ditemukan' }}</td>
                    <td>{{ $rekap->siswa?->{'Asal Kelas'} ?? $rosterStudent?->kelas ?? '-' }}</td>
                    <td>{{ ucfirst($rekap->tingkat_masalah ?? '-') }}</td>
                    <td class="notes">{{ $rekap->jadwal?->booking?->alasan ?? $rekap->jadwal?->rujukanWalas?->alasan ?? '-' }}</td>
                    <td class="notes">{{ $rekap->catatan }}</td>
                    <td class="notes">{{ $rekap->tindak_lanjut ?: 'Belum ada tindak lanjut' }}</td>
                    <td>{{ $date ? \Illuminate\Support\Carbon::parse($date)->format('d-m-Y H:i') : '-' }}</td>
                    <td>{{ $rekap->siswa?->no_wa ?? $rosterStudent?->no_hp_siswa ?? '-' }}</td>
                    <td>{{ $rosterStudent?->no_hp_orang_tua ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Tidak ada data rekap konseling pada penyaringan ini.</td>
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
