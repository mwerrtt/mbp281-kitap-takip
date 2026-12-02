<?php
function kitaplariOku(): array {
    $yol = __DIR__ . '/../data/kitaplar.json';
    $metin = file_get_contents($yol);
    if ($metin === false) {
        throw new RuntimeException('Veri okunamadı.');
    }
    $kitaplar = json_decode($metin, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($kitaplar) || !array_is_list($kitaplar) || !is_array(json_decode($metin, false, 512, JSON_THROW_ON_ERROR))) {
        throw new RuntimeException('Veri liste biçiminde olmalı.');
    }
    return $kitaplar;
}

function kitaplariKaydet(array $kitaplar): void {
    $yol = __DIR__ . '/../data/kitaplar.json';
    $json = json_encode(array_values($kitaplar), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    if (file_put_contents($yol, $json, LOCK_EX) === false) {
        throw new RuntimeException('Veri yazılamadı.');
    }
}
