<?php
require 'vendor/autoload.php'; // Composer autoload PHPWord

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Html;

include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM formulir WHERE id = $id");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $phpWord = new PhpWord();

        // Set default font
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        $sectionStyle = [
            'marginTop' => 600,
            'marginBottom' => 600,
            'marginLeft' => 800,
            'marginRight' => 800,
        ];
        $section = $phpWord->addSection($sectionStyle);

        // Header Judul
        $section->addText(
            'FORMULIR PENDAFTARAN PENELITIAN .....',
            ['bold' => true, 'size' => 14],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(2); // Jarak vertikal

        // Tabel data pendaftar
        $styleTable = [
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 80,
        ];
        $styleFirstRow = [
            'bgColor' => 'DDDDDD',
            'bold' => true
        ];

        $phpWord->addTableStyle('FormTable', $styleTable);
        $table = $section->addTable('FormTable');

        // Fungsi bantu untuk baris tabel
        function addRow($table, $label, $value) {
            $table->addRow();
            $table->addCell(3000)->addText($label, ['bold' => true]);
            $table->addCell(9000)->addText($value);
        }

        addRow($table, "Nama", $data['nama']);
        addRow($table, "NIM", $data['nim']);
        addRow($table, "Email", $data['email']);
        addRow($table, "Asal Universitas", $data['asaluniv']);
        addRow($table, "Alamat", $data['alamat']);
        addRow($table, "Tujuan Penelitian", $data['tujuanpenelitian']);

        $section->addTextBreak(2);

        // Tanda tangan
        $section->addText('Tanda Tangan:', ['bold' => true]);
        $section->addTextBreak(4);
        $section->addText($data['nama']);

        // Nama file
        $filename = 'formulir_pendaftaran_' . preg_replace('/\s+/', '_', strtolower($data['nama'])) . '.docx';

        // Header untuk download
        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header("Content-Disposition: attachment; filename=\"$filename\"");

        // Simpan ke output
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save("php://output");
        exit;
    } else {
        echo "Data tidak ditemukan!";
    }
} else {
    echo "ID tidak valid!";
}
