const form = document.querySelector('#kitapFormu');
const liste = document.querySelector('#liste');
const mesaj = document.querySelector('#mesaj');
const dugme = form.querySelector('button');

async function listeyiAl() {
    const cevap = await fetch('api/kitaplar.php', {cache: 'no-store'});
    const veri = await cevap.json();
    if (!cevap.ok) throw new Error(veri.mesaj || 'Liste alınamadı.');
    return veri;
}

async function istek(method, veri) {
    const r = await fetch('api/kitaplar.php', {
        method,
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(veri)
    });
    const sonuc = await r.json();
    if (!r.ok) throw new Error(sonuc.mesaj || 'İşlem başarısız.');
    return sonuc;
}

function listeyiGoster(kitaplar) {
    liste.replaceChildren();
    if (kitaplar.length === 0) {
        const bos = document.createElement('li');
        bos.textContent = 'Henüz kitap eklenmedi.';
        liste.append(bos);
        return;
    }
    for (const kitap of kitaplar) {
        const satir = document.createElement('li');
        const bilgi = document.createElement('span');
        bilgi.textContent = `${kitap.ad} — ${kitap.yazar} / ${kitap.durum}`;
        const durum = document.createElement('button');
        durum.textContent = kitap.durum === 'Okundu' ? 'Okunacak yap' : 'Okundu yap';
        const sil = document.createElement('button');
        sil.textContent = 'Sil';
        sil.className = 'sil';
        durum.addEventListener('click', async () => {
            durum.disabled = sil.disabled = true;
            try {
                const sonuc = await istek('PATCH', {id: kitap.id, durum: kitap.durum === 'Okundu' ? 'Okunacak' : 'Okundu'});
                listeyiGoster(await listeyiAl());
                mesaj.textContent = sonuc.mesaj;
            } catch (hata) { mesaj.textContent = hata.message; }
            finally { durum.disabled = sil.disabled = false; }
        });
        sil.addEventListener('click', async () => {
            if (!confirm(`${kitap.ad} silinsin mi?`)) return;
            durum.disabled = sil.disabled = true;
            try {
                const sonuc = await istek('DELETE', {id: kitap.id});
                listeyiGoster(await listeyiAl());
                mesaj.textContent = sonuc.mesaj;
            } catch (hata) { mesaj.textContent = hata.message; }
            finally { durum.disabled = sil.disabled = false; }
        });
        satir.append(bilgi, durum, sil);
        liste.append(satir);
    }
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const alanlar = new FormData(form);
    dugme.disabled = true;
    try {
        await istek('POST', {ad: alanlar.get('ad'), yazar: alanlar.get('yazar')});
        form.reset();
        listeyiGoster(await listeyiAl());
        mesaj.textContent = 'Kitap eklendi.';
    } catch (hata) { mesaj.textContent = hata.message; }
    finally { dugme.disabled = false; }
});

listeyiAl().then(listeyiGoster).catch(hata => {
    mesaj.textContent = hata.message;
});
