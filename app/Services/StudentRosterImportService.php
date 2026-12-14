<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Exception\ProcessStartFailedException;
use Symfony\Component\Process\Process;
use ZipArchive;

class StudentRosterImportService
{
    private const SPREADSHEET_NAMESPACE = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const HEADER_ALIASES = [
        'nama_siswa' => ['nama_siswa', 'nama', 'nama_lengkap'],
        'kelas' => ['kelas', 'kelas_siswa'],
        'no_hp_siswa' => [
            'no_hp_siswa',
            'no_hp_murid',
            'nomor_hp_siswa',
            'hp_siswa',
            'no_hp',
        ],
        'no_hp_orang_tua' => [
            'no_hp_orang_tua',
            'no_hp_ortu',
            'nomor_hp_orang_tua',
            'nomor_hp_ortu',
            'nomor_hp',
            'no_telepon_orang_tua',
            'telepon_orang_tua',
        ],
        'nis' => ['nis', 'nomor_induk_siswa'],
    ];

    /**
     * @return list<array{row_number: int, nama_siswa: string, kelas: string, no_hp_siswa: string, no_hp_orang_tua: string, nis: string}>
     */
    public function read(UploadedFile $file): array
    {
        $rows = match (strtolower($file->getClientOriginalExtension())) {
            'xlsx' => $this->xlsxRows($file),
            'csv' => $this->csvRows($file),
            'pdf' => $this->pdfRows($file),
            default => throw ValidationException::withMessages([
                'file' => 'Format berkas tidak didukung. Gunakan berkas XLSX, CSV, atau PDF.',
            ]),
        };

        return $this->mapRows($rows);
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function xlsxRows(UploadedFile $file): array
    {
        $zip = new ZipArchive;
        if ($zip->open($file->getRealPath()) !== true) {
            throw ValidationException::withMessages(['file' => 'Berkas XLSX tidak valid atau rusak.']);
        }

        try {
            $workbook = $this->xml($zip->getFromName('xl/workbook.xml'));
            $workbookPath = new DOMXPath($workbook);
            $workbookPath->registerNamespace('x', self::SPREADSHEET_NAMESPACE);

            $sheet = $workbookPath->query('/x:workbook/x:sheets/x:sheet')->item(0);
            if (! $sheet instanceof DOMElement) {
                throw ValidationException::withMessages(['file' => 'Buku kerja tidak memiliki lembar kerja.']);
            }

            $relationshipId = $sheet->getAttributeNS(
                'http://schemas.openxmlformats.org/officeDocument/2006/relationships',
                'id'
            );
            $relationships = $this->xml($zip->getFromName('xl/_rels/workbook.xml.rels'));
            $relationshipPath = new DOMXPath($relationships);
            $relationshipPath->registerNamespace(
                'r',
                'http://schemas.openxmlformats.org/package/2006/relationships'
            );

            $sheetTarget = null;
            foreach ($relationshipPath->query('/r:Relationships/r:Relationship') as $relationship) {
                if ($relationship instanceof DOMElement && $relationship->getAttribute('Id') === $relationshipId) {
                    $sheetTarget = $relationship->getAttribute('Target');
                    break;
                }
            }

            if (! is_string($sheetTarget) || $sheetTarget === '') {
                throw ValidationException::withMessages(['file' => 'Lembar kerja XLSX tidak dapat ditemukan.']);
            }

            $sheetPath = str_starts_with($sheetTarget, 'xl/')
                ? $sheetTarget
                : 'xl/'.ltrim($sheetTarget, '/');
            $worksheet = $this->xml($zip->getFromName($sheetPath));
            $worksheetPath = new DOMXPath($worksheet);
            $worksheetPath->registerNamespace('x', self::SPREADSHEET_NAMESPACE);

            $sharedStrings = [];
            $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedXml !== false) {
                $sharedDocument = $this->xml($sharedXml);
                $sharedPath = new DOMXPath($sharedDocument);
                $sharedPath->registerNamespace('x', self::SPREADSHEET_NAMESPACE);
                foreach ($sharedPath->query('/x:sst/x:si') as $sharedString) {
                    $sharedStrings[] = $sharedString->textContent;
                }
            }

            $rows = [];
            foreach ($worksheetPath->query('/x:worksheet/x:sheetData/x:row') as $row) {
                if (! $row instanceof DOMElement) {
                    continue;
                }

                $cells = [];
                foreach ($worksheetPath->query('./x:c', $row) as $cell) {
                    if (! $cell instanceof DOMElement) {
                        continue;
                    }

                    $column = $this->columnIndex($cell->getAttribute('r'));
                    if ($column === null) {
                        continue;
                    }

                    $value = $worksheetPath->query('./x:v', $cell)->item(0)?->textContent ?? '';
                    if ($cell->getAttribute('t') === 's') {
                        $value = $sharedStrings[(int) $value] ?? '';
                    } elseif ($cell->getAttribute('t') === 'inlineStr') {
                        $value = $worksheetPath->query('./x:is', $cell)->item(0)?->textContent ?? '';
                    }

                    $cells[$column] = $value;
                }

                if ($cells !== []) {
                    $rowValues = array_fill(0, max(array_keys($cells)) + 1, '');
                    foreach ($cells as $column => $value) {
                        $rowValues[$column] = $value;
                    }
                    $rows[] = $rowValues;
                } else {
                    $rows[] = [];
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function csvRows(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');
        if ($handle === false) {
            throw ValidationException::withMessages(['file' => 'Berkas CSV tidak dapat dibaca.']);
        }

        try {
            $firstLine = fgets($handle);
            if ($firstLine === false) {
                return [];
            }

            $delimiter = $this->detectDelimiter($firstLine);
            rewind($handle);
            $rows = [];
            while (($row = fgetcsv($handle, null, $delimiter)) !== false) {
                $rows[] = $row;
            }

            return $rows;
        } finally {
            fclose($handle);
        }
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function pdfRows(UploadedFile $file): array
    {
        $process = new Process([
            env('PDFTOTEXT_BINARY', 'pdftotext'),
            '-layout',
            '-nopgbrk',
            $file->getRealPath(),
            '-',
        ]);
        $process->setTimeout(15);

        try {
            $process->run();
        } catch (ProcessStartFailedException $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'file' => 'Utilitas pdftotext tidak tersedia. Pasang Poppler atau atur variabel PDFTOTEXT_BINARY.',
            ]);
        }

        if (! $process->isSuccessful()) {
            throw ValidationException::withMessages([
                'file' => 'PDF tidak dapat dibaca. Pastikan PDF berisi teks, bukan hasil pindai.',
            ]);
        }

        $rows = [];
        foreach (preg_split('/\R/u', $process->getOutput()) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (str_contains($line, '|')) {
                $rows[] = array_map('trim', explode('|', trim($line, "| \t")));

                continue;
            }

            if (str_contains($line, "\t")) {
                $rows[] = array_map('trim', explode("\t", $line));

                continue;
            }

            $columns = preg_split('/\s{2,}/u', $line) ?: [];
            if (count($columns) > 1) {
                $rows[] = array_map('trim', $columns);
            }
        }

        return $rows;
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @return list<array{row_number: int, nama_siswa: string, kelas: string, no_hp_siswa: string, no_hp_orang_tua: string, nis: string}>
     */
    private function mapRows(array $rows): array
    {
        if ($rows === []) {
            throw ValidationException::withMessages([
                'file' => 'Tidak dapat membaca tabel. Pastikan berkas memiliki teks dan baris judul kolom.',
            ]);
        }

        $headers = array_map(fn ($header) => $this->normalizeHeader((string) $header), array_shift($rows));
        $columns = [];

        foreach (self::HEADER_ALIASES as $field => $aliases) {
            foreach ($headers as $index => $header) {
                if (in_array($header, $aliases, true)) {
                    $columns[$field] = $index;
                    break;
                }
            }
        }

        $missing = array_diff(
            ['nama_siswa', 'kelas', 'no_hp_siswa', 'no_hp_orang_tua'],
            array_keys($columns)
        );
        if ($missing !== []) {
            throw ValidationException::withMessages([
                'file' => 'Kolom wajib: nama siswa, kelas, nomor HP siswa, dan nomor HP orang tua. Kolom NIS bersifat opsional.',
            ]);
        }

        $mappedRows = [];
        foreach ($rows as $index => $row) {
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $mappedRows[] = [
                'row_number' => $index + 2,
                'nama_siswa' => $this->cell($row, $columns['nama_siswa']),
                'kelas' => $this->cell($row, $columns['kelas']),
                'no_hp_siswa' => $this->cell($row, $columns['no_hp_siswa']),
                'no_hp_orang_tua' => $this->cell($row, $columns['no_hp_orang_tua']),
                'nis' => isset($columns['nis']) ? $this->cell($row, $columns['nis']) : '',
            ];
        }

        return $mappedRows;
    }

    private function xml(string|false $content): DOMDocument
    {
        if ($content === false) {
            throw ValidationException::withMessages(['file' => 'Struktur berkas XLSX tidak lengkap.']);
        }

        $document = new DOMDocument;
        $previousErrorMode = libxml_use_internal_errors(true);

        try {
            if (! $document->loadXML($content, LIBXML_NONET)) {
                throw ValidationException::withMessages(['file' => 'Struktur XML berkas XLSX tidak valid.']);
            }
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }

        return $document;
    }

    private function columnIndex(string $cellReference): ?int
    {
        if (! preg_match('/^([A-Z]+)/i', $cellReference, $matches)) {
            return null;
        }

        $index = 0;
        foreach (str_split(strtoupper($matches[1])) as $letter) {
            $index = ($index * 26) + ord($letter) - 64;
        }

        return $index - 1;
    }

    private function detectDelimiter(string $line): string
    {
        $delimiters = [',', ';', "\t"];
        usort($delimiters, fn ($first, $second) => substr_count($line, $second) <=> substr_count($line, $first));

        return $delimiters[0];
    }

    private function normalizeHeader(string $header): string
    {
        return Str::slug(ltrim(trim($header), "\xEF\xBB\xBF"), '_');
    }

    /**
     * @param  array<int, mixed>  $row
     */
    private function cell(array $row, int $index): string
    {
        return trim((string) ($row[$index] ?? ''));
    }
}
