<?php
require_once __DIR__ . '/veri.php';

function yanit($veri, int $kod = 200): void {
    http_response_code($kod);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($veri, JSON_UNESCAPED_UNICODE);
    exit;
}

function metinAl(array $girdi, string $alan): string {
    if (!is_string($girdi[$alan] ?? null) || trim($girdi[$alan]) === '') {
        yanit(['mesaj' => "$alan alanı boş olmayan metin olmalı."], 422);
    }
    return trim($girdi[$alan]);
}

try {
    $yontem = $_SERVER['REQUEST_METHOD'];
    if (!in_array($yontem, ['GET', 'POST', 'PATCH', 'DELETE'], true)) {
        header('Allow: GET, POST, PATCH, DELETE');
        yanit(['mesaj' => 'Yöntem desteklenmiyor.'], 405);
    }
    if ($yontem === 'GET') {
        yanit(kitaplariOku());
    }
    try {
        $nesne = json_decode(file_get_contents('php://input'), false, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        yanit(['mesaj' => 'JSON biçimi hatalı.'], 400);
    }
    if (!is_object($nesne)) {
        yanit(['mesaj' => 'JSON nesnesi gerekli.'], 400);
    }
    $girdi = (array) $nesne;
    if ($yontem === 'POST') {
        $ad = metinAl($girdi, 'ad');
        $yazar = metinAl($girdi, 'yazar');
        $kitaplar = kitaplariOku();
        $yeni = ['id' => bin2hex(random_bytes(16)), 'ad' => $ad, 'yazar' => $yazar, 'durum' => 'Okunacak'];
        $kitaplar[] = $yeni;
        kitaplariKaydet($kitaplar);
        yanit($yeni, 201);
    }
    $id = metinAl($girdi, 'id');
    $kitaplar = kitaplariOku();
    if ($yontem === 'PATCH') {
        $durum = $girdi['durum'] ?? null;
        if (!in_array($durum, ['Okunacak', 'Okundu'], true)) {
            yanit(['mesaj' => 'Durum geçersiz.'], 422);
        }
        foreach ($kitaplar as $i => $kitap) {
            if ($kitap['id'] === $id) {
                $kitaplar[$i]['durum'] = $durum;
                kitaplariKaydet($kitaplar);
                yanit(['mesaj' => 'Kayıt güncellendi.']);
            }
        }
    }
    if ($yontem === 'DELETE') {
        foreach ($kitaplar as $i => $kitap) {
            if ($kitap['id'] === $id) {
                unset($kitaplar[$i]);
                kitaplariKaydet($kitaplar);
                yanit(['mesaj' => 'Kayıt silindi.']);
            }
        }
    }
    yanit(['mesaj' => 'Kayıt bulunamadı.'], 404);
} catch (Throwable $e) {
    error_log($e->getMessage());
    yanit(['mesaj' => 'İşlem tamamlanamadı.'], 500);
}
