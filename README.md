<div align="center">

<img src="assets/banner.svg" alt="Book Tracker — PHP, JavaScript and JSON" width="100%">

<br>

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JSON](https://img.shields.io/badge/Storage-JSON-243140?style=flat-square&logo=json&logoColor=white)

**A lightweight personal reading list with a PHP JSON API.**

[Overview](#overview) · [API](#api) · [Getting started](#getting-started) · [Türkçe](#türkçe)

</div>

## Overview

Book Tracker is a small web application developed for **MBP 281 — Internet Programming II, Week 11 (JSON CRUD)**. It demonstrates how a browser interface communicates with a PHP API using HTTP methods and persists data in a JSON file instead of a database server.

The application interface is in Turkish. Users can add a title and author, view their reading list, switch between *Okunacak* (To read) and *Okundu* (Read), and delete books after confirmation.

## Features

<img src="assets/features.svg" alt="Create with POST, Read with GET, Update status with PATCH, Delete with DELETE" width="100%">

- Asynchronous requests with JavaScript Fetch API; the list refreshes without a full page reload.
- Server-side validation of non-empty text fields, JSON objects, and allowed reading states.
- Random identifiers for new books using PHP `random_bytes`.
- JSON file persistence with exclusive locking during writes.
- User-facing error messages and disabled controls while requests are in progress.
- Responsive layout, accessible status messages and text-safe DOM rendering with `textContent`.
- No database server, framework or package manager required.

## Architecture

```mermaid
flowchart LR
    A[HTML / CSS interface] --> B[JavaScript Fetch API]
    B --> C[PHP API]
    C --> D[Validation and HTTP responses]
    D --> E[JSON storage helper]
    E <--> F[(kitaplar.json)]
    C --> B
    B --> A
```

## API

All operations use `api/kitaplar.php`. Write requests take a JSON object with `Content-Type: application/json`.

| Method | Operation | Request body | Success |
| --- | --- | --- | --- |
| `GET` | List books | None | `200` |
| `POST` | Create a book | `ad`, `yazar` | `201` |
| `PATCH` | Change reading status | `id`, `durum` | `200` |
| `DELETE` | Delete a book | `id` | `200` |

Supported reading states: `Okunacak` and `Okundu`. New books default to `Okunacak`. PATCH changes the reading status only; editing titles or authors is outside the current scope.

### Example: create a book

```bash
curl -X POST http://localhost:8000/api/kitaplar.php \
  -H 'Content-Type: application/json' \
  -d '{"ad":"Küçük Prens","yazar":"Antoine de Saint-Exupéry"}'
```

### Example record

```json
{
  "id": "a12f",
  "ad": "Küçük Prens",
  "yazar": "Antoine de Saint-Exupéry",
  "durum": "Okunacak"
}
```

The sample identifier above comes from the included seed data. Newly created records receive randomly generated 32-character hexadecimal identifiers.

Error responses include `400` for malformed JSON, `404` for missing records, `405` for unsupported methods, `422` for invalid fields, and `500` for unexpected server errors.

## Getting started

**Requirements:** PHP 8.1 or newer, Git, and a web browser.

```bash
git clone https://github.com/mwerrtt/mbp281-kitap-takip.git
cd mbp281-kitap-takip
php -S localhost:8000
```

Open **[http://localhost:8000](http://localhost:8000)** in your browser. The PHP process must be able to read and write `data/kitaplar.json`. MAMP or XAMPP can also be used.

> [!NOTE]
> GitHub Pages does not execute PHP. This application needs a PHP server. It is a local educational example, not a production-ready multi-user service.

## Project structure

```text
mbp281-kitap-takip/
├── api/
│   ├── kitaplar.php     # HTTP methods and validation
│   └── veri.php         # JSON read/write helpers
├── data/
│   └── kitaplar.json    # Sample records and storage
├── assets/
│   ├── banner.svg       # README banner
│   └── features.svg     # CRUD visual guide
├── index.html          # Interface
├── style.css           # Styling and responsive layout
├── app.js              # Fetch requests and DOM updates
└── README.md
```

## Scope and limitations

The project focuses on HTTP methods, JSON and client–server communication. Authentication, per-user storage, title/author editing and automated tests are not included in the inspected repository. Exclusive write locking alone does not make the complete read-modify-write cycle safe for concurrent users. Avoid storing private information or exposing the project directly to the public internet without additional security and storage controls.

---

## Türkçe

**Kitap Takip Uygulaması**, MBP 281 İnternet Programcılığı II dersinin 11. hafta JSON ile CRUD uygulamasıdır. PHP ve JavaScript kullanılarak kitap ekleme, listeleme, okuma durumunu değiştirme ve silme işlemleri gerçekleştirilir. Veriler `data/kitaplar.json` dosyasında tutulur.

PHP 8.1 veya üzeri kurulu bilgisayarda proje klasörüne girip `php -S localhost:8000` komutunu çalıştır. Tarayıcıdan `http://localhost:8000` adresini aç. JSON dosyasının PHP tarafından yazılabilir olması gerekir. Bu çalışma yerel ders uygulamasıdır; GitHub Pages üzerinde PHP çalışmaz.

---

<div align="center">

Developed by [mwerrtt](https://github.com/mwerrtt) · MBP 281

**Small project. Solid fundamentals.**

</div>
