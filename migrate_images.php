#!/usr/bin/env php
<?php

/**
 * Script untuk memindahkan gambar dari folder lama ke folder baru
 * Jalankan: php migrate_images.php
 */

$oldPath = __DIR__ . '/public/image';
$newPath = __DIR__ . '/public/images/pertanyaan';

if (!is_dir($oldPath)) {
    echo "❌ Folder 'public/image' tidak ditemukan.\n";
    echo "✅ Tidak ada gambar yang perlu dipindahkan.\n";
    exit(0);
}

if (!is_dir($newPath)) {
    mkdir($newPath, 0755, true);
    echo "✅ Folder 'public/images/pertanyaan' berhasil dibuat.\n";
}

$files = glob($oldPath . '/*.*');

if (empty($files)) {
    echo "✅ Tidak ada file di folder 'public/image'.\n";
    exit(0);
}

echo "📂 Ditemukan " . count($files) . " file di folder lama.\n";
echo "🔄 Memulai proses migrasi...\n\n";

$success = 0;
$failed = 0;

foreach ($files as $file) {
    $filename = basename($file);
    $destination = $newPath . '/' . $filename;
    
    if (copy($file, $destination)) {
        echo "✅ {$filename} berhasil dipindahkan\n";
        $success++;
    } else {
        echo "❌ {$filename} gagal dipindahkan\n";
        $failed++;
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ Berhasil: {$success} file\n";
echo "❌ Gagal: {$failed} file\n";
echo str_repeat("=", 50) . "\n";

if ($success > 0 && $failed === 0) {
    echo "\n⚠️  PERHATIAN: Gambar lama masih ada di 'public/image'.\n";
    echo "   Silakan hapus manual jika sudah tidak diperlukan:\n";
    echo "   rm -rf public/image\n";
}
