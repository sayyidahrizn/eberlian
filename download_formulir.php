<?php
// Pastikan tidak ada spasi atau karakter lain sebelum tag PHP ini.

require 'vendor/autoload.php'; // Composer autoload PHPWord

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;

// Tampilkan semua error untuk debugging. Hapus baris ini di lingkungan produksi.
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sertakan file koneksi database.
include 'db.php';

// Pastikan koneksi database menggunakan encoding UTF-8 untuk menghindari masalah karakter.
mysqli_set_charset($conn, "utf8mb4");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Gunakan prepared statement untuk keamanan SQL Injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM formulir WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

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
            ['alignment' => Jc::CENTER]
        );

        $section->addTextBreak(2); // Jarak vertikal

        // Tabel data pendaftar
        $styleTable = [
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 80,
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
        addRow($table, "Alamat", $data['alamat']);
        addRow($table, "Tujuan Penelitian", $data['tujuanpenelitian']);

        $section->addTextBreak(2);

        // Tanda tangan
        $section->addText('Tanda Tangan:', ['bold' => true]);
        $section->addTextBreak(4);
        $section->addText($data['nama']);

        // Sanitasi nama file untuk menghindari karakter yang tidak valid
        $sanitized_name = preg_replace('/[^a-zA-Z0-9\s]/', '', $data['nama']);
        $filename = 'formulir_pendaftaran_' . preg_replace('/\s+/', '_', strtolower($sanitized_name)) . '.docx';

        // --- Bagian Penting untuk Mengatasi File Rusak ---

        // Bersihkan buffer output yang mungkin ada sebelumnya
        // Ini adalah langkah kunci untuk menghindari korupsi file.
        if (ob_get_length()) {
            ob_end_clean();
        }

        // Header untuk download
        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header("Content-Disposition: attachment; filename=\"" . basename($filename) . "\"");
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');

        // Simpan file ke output (stdout)
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save("php://output");
        
        // Hentikan eksekusi skrip setelah pengiriman file
        exit;
    } else {
        // Jika data tidak ditemukan, berikan pesan error yang jelas.
        http_response_code(404);
        echo "Data dengan ID tidak ditemukan.";
        exit;
    }
} else {
    // Jika ID tidak valid atau tidak ada, berikan pesan error.
    http_response_code(400);
    echo "ID formulir tidak valid.";
    exit;
}