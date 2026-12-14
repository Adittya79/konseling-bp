<?php

namespace Tests\Feature;

use App\Models\DaftarSiswaWalas;
use App\Models\RoleAccount;
use App\Models\Walas;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use ZipArchive;

class WalasRosterImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_can_import_an_excel_roster_for_its_class(): void
    {
        $walas = $this->createWali('XI-1');
        $waliId = $walas->getKey();
        $path = tempnam(sys_get_temp_dir(), 'siswa-');

        try {
            file_put_contents($path, $this->makeXlsx([
                ['nama_siswa', 'kelas', 'no_hp_siswa', 'no_hp_orang_tua', 'nis'],
                ['Excel Student', 'XI-1', '08123456789', '08234567890', 'XI1001'],
            ]));

            $file = new UploadedFile(
                $path,
                'siswa.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            $this->actingAs($walas)
                ->post(route('walas.import_siswa'), ['file' => $file])
                ->assertSessionHasNoErrors();
        } finally {
            @unlink($path);
        }

        $this->assertDatabaseHas('table_kontak_walas', [
            'id_walas' => $waliId,
            'nama_siswa' => 'Excel Student',
            'kelas' => 'XI-1',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567890',
            'nis' => 'XI1001',
        ]);
    }

    public function test_wali_can_import_when_class_column_uses_legacy_snake_case(): void
    {
        Schema::table((new Walas)->getTable(), function (Blueprint $table): void {
            $table->renameColumn('Kelas Yang Di Walikelasi', 'kelas_yang_diwalikelasi');
        });

        $walas = $this->createWali('XII RPL 2');
        $waliId = $walas->getKey();
        $file = UploadedFile::fake()->createWithContent(
            'siswa.csv',
            "nama_siswa,kelas,no_hp,no_hp_orang_tua,nis\nLegacy Column Student,XII RPL 2,08123456789,08234567891,XII1001\n"
        );

        $this->actingAs($walas)
            ->post(route('walas.import_siswa'), ['file' => $file])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('table_kontak_walas', [
            'id_walas' => $waliId,
            'nama_siswa' => 'Legacy Column Student',
            'kelas' => 'XII RPL 2',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567891',
            'nis' => 'XII1001',
        ]);
    }

    public function test_wali_can_import_a_text_pdf_roster(): void
    {
        $walas = $this->createWali('XI-1');
        $waliId = $walas->getKey();
        $path = tempnam(sys_get_temp_dir(), 'siswa-');

        try {
            file_put_contents($path, $this->makePdf([
                'nama_siswa|kelas|no_hp_siswa|no_hp_orang_tua|nis',
                'PDF Student|XI-1|08123456780|08234567892|XI1002',
            ]));

            $file = new UploadedFile($path, 'siswa.pdf', 'application/pdf', null, true);

            $this->actingAs($walas)
                ->post(route('walas.import_siswa'), ['file' => $file])
                ->assertSessionHasNoErrors();
        } finally {
            @unlink($path);
        }

        $this->assertDatabaseHas('table_kontak_walas', [
            'id_walas' => $waliId,
            'nama_siswa' => 'PDF Student',
            'kelas' => 'XI-1',
            'no_hp_siswa' => '08123456780',
            'no_hp_orang_tua' => '08234567892',
            'nis' => 'XI1002',
        ]);
    }

    public function test_import_rejects_roster_rows_outside_the_walis_class(): void
    {
        $walas = $this->createWali('XI-1');
        $path = tempnam(sys_get_temp_dir(), 'siswa-');

        try {
            file_put_contents($path, "nama_siswa,kelas,no_hp_siswa,no_hp_orang_tua\nOther Class Student,XI-2,08123456781,08234567893\n");
            $file = new UploadedFile($path, 'siswa.csv', 'text/csv', null, true);

            $this->actingAs($walas)
                ->post(route('walas.import_siswa'), ['file' => $file])
                ->assertSessionHasErrors('file');
        } finally {
            @unlink($path);
        }

        $this->assertDatabaseMissing('table_kontak_walas', [
            'nama_siswa' => 'Other Class Student',
        ]);
    }

    public function test_import_rejects_nis_used_by_another_wali(): void
    {
        $firstWali = $this->createWali('XI-1');
        $secondWali = $this->createWali('XI-2');
        $this->createStudent($firstWali, 'First Student', 'XI-1', 'X1001');

        $file = UploadedFile::fake()->createWithContent(
            'siswa.csv',
            "nama_siswa,kelas,no_hp_siswa,no_hp_orang_tua,nis\nSecond Student,XI-2,08123456781,08234567893,X1001\n"
        );

        $this->actingAs($secondWali)
            ->post(route('walas.import_siswa'), ['file' => $file])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseMissing('table_kontak_walas', [
            'id_walas' => $secondWali->getKey(),
            'nis' => 'X1001',
        ]);
    }

    public function test_import_updates_existing_student_with_the_same_nis(): void
    {
        $walas = $this->createWali('XI-1');
        $student = $this->createStudent($walas, 'Old Name', 'XI-1', 'X1001');
        $file = UploadedFile::fake()->createWithContent(
            'siswa.csv',
            "nama_siswa,kelas,no_hp_siswa,no_hp_orang_tua,nis\nUpdated Name,XI-1,08123456782,08234567894,X1001\n"
        );

        $this->actingAs($walas)
            ->post(route('walas.import_siswa'), ['file' => $file])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('table_kontak_walas', 1);
        $this->assertDatabaseHas('table_kontak_walas', [
            'id' => $student->getKey(),
            'nama_siswa' => 'Updated Name',
            'nis' => 'X1001',
        ]);
    }

    public function test_database_rejects_duplicate_nis_across_walis(): void
    {
        $firstWali = $this->createWali('XI-1');
        $secondWali = $this->createWali('XI-2');
        $this->createStudent($firstWali, 'First Student', 'XI-1', 'X1001');

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('table_kontak_walas')->insert([
            'id_walas' => $secondWali->getKey(),
            'nama_siswa' => 'Second Student',
            'kelas' => 'XI-2',
            'no_hp_siswa' => '08123456781',
            'no_hp_orang_tua' => '08234567893',
            'nis' => 'X1001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createWali(string $class): RoleAccount
    {
        $walas = Walas::create([
            'nama_lengkap' => 'Test Wali',
            'email' => uniqid('wali-').'@example.test',
            'password' => bcrypt('password'),
            'kelas_yang_diwalikelasi' => $class,
        ]);

        return RoleAccount::fromRole('wali_kelas', (object) $walas->getAttributes());
    }

    private function createStudent(
        RoleAccount $walas,
        string $name,
        string $class,
        string $nis
    ): DaftarSiswaWalas {
        return DaftarSiswaWalas::create([
            'id_walas' => $walas->getKey(),
            'nama_siswa' => $name,
            'kelas' => $class,
            'no_hp_siswa' => '08123456780',
            'no_hp_orang_tua' => '08234567890',
            'nis' => $nis,
        ]);
    }

    /**
     * @param  list<string>  $lines
     */
    private function makePdf(array $lines): string
    {
        $stream = "BT /F1 10 Tf 50 750 Td\n";
        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $stream .= "0 -18 Td\n";
            }

            $stream .= '('.$line.") Tj\n";
        }
        $stream .= "ET\n";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($stream).">>\nstream\n".$stream.'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".count($offsets)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size ".count($offsets)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF";
    }

    /**
     * @param  list<list<string>>  $rows
     */
    private function makeXlsx(array $rows): string
    {
        $zip = new ZipArchive;
        $path = tempnam(sys_get_temp_dir(), 'xlsx-');
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create XLSX fixture.');
        }

        $sheetRows = '';
        foreach ($rows as $rowIndex => $row) {
            $sheetRows .= '<row r="'.($rowIndex + 1).'">';
            foreach ($row as $columnIndex => $value) {
                $column = chr(65 + $columnIndex);
                $value = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetRows .= '<c r="'.$column.($rowIndex + 1).'" t="inlineStr"><is><t>'.$value.'</t></is></c>';
            }
            $sheetRows .= '</row>';
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'</Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Roster" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'</Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'
            .$sheetRows.'</sheetData></worksheet>');
        $zip->close();

        $contents = file_get_contents($path);
        @unlink($path);

        return $contents === false ? '' : $contents;
    }
}
