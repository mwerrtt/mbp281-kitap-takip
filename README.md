# Kitap Takip Uygulaması

İnternet Programcılığı II — 11. hafta JSON ile CRUD uygulaması.

PHP ve JavaScript kullanılarak kitap ekleme, listeleme, okuma durumunu değiştirme ve silme işlemleri yapılır. Veriler JSON dosyasında saklanır.

## Çalıştırma

PHP 8.1 veya daha yeni sürüm gerekir. Terminalde proje klasörüne girip:

```sh
php -S localhost:8000
```

Tarayıcıdan http://localhost:8000 adresini açın. MAMP veya XAMPP ile de çalıştırılabilir. JSON dosyasının PHP tarafından yazılabilir olması gerekir. GitHub Pages PHP çalıştırmaz.

## Dosyalar

- `index.html`: arayüz
- `style.css`: arayüz biçimi
- `app.js`: form, HTTP istekleri ve liste
- `api/kitaplar.php`: GET, POST, PATCH, DELETE ve doğrulama
- `api/veri.php`: JSON okuma ve yazma
- `data/kitaplar.json`: örnek kitaplar

PATCH işlemi okuma durumunu değiştirir; kitap adı ve yazar değiştirme bu örneğin kapsamı dışındadır. Uygulama yerel ders çalışması için hazırlanmıştır.
