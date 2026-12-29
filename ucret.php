<?php
// Ekrandaki ücreti canlı günceller: formu alır, hesabı JSON olarak döndürür.
require 'fiyat.php';

header('Content-Type: application/json; charset=utf-8');
$girdi = girdiOku($_GET);
if (!$girdi) {
    http_response_code(422);
    exit(json_encode(['hata' => 'Geçersiz giriş']));
}
echo json_encode(ucretHesapla(...$girdi));
