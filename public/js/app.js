// Validasi utama tetap di server. File ini hanya membantu di browser.

// Kotak konfirmasi untuk tindakan yang tidak bisa dibatalkan.
var kotak = document.querySelector('dialog.tanya');
var formTunda = null;
if (kotak && kotak.showModal) {
    kotak.querySelector('[data-ya]').addEventListener('click', function () {
        kotak.close();
        formTunda.dataset.yakin = '1';
        formTunda.requestSubmit();
    });
    kotak.querySelector('[data-tidak]').addEventListener('click', function () { kotak.close(); });
}

document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (form.dataset.tanya && !form.dataset.yakin) {
            if (kotak && kotak.showModal) {
                e.preventDefault();
                formTunda = form;
                kotak.querySelector('p').textContent = form.dataset.tanya;
                kotak.showModal();
                return;
            }
            if (!window.confirm(form.dataset.tanya)) { e.preventDefault(); return; }
        }
        // Mencegah permohonan terkirim dua kali karena tombol ditekan berulang.
        if ('sekali' in form.dataset) {
            form.querySelectorAll('button').forEach(function (b) { b.disabled = true; });
        }
    });
});

// Tombol aktif lagi kalau halaman dibuka lewat tombol kembali.
window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-sekali] button').forEach(function (b) { b.disabled = false; });
});

// Isian tambahan mengikuti jenis surat yang dipilih.
document.querySelectorAll('[data-pilih-jenis]').forEach(function (pilih) {
    function sesuaikan() {
        document.querySelectorAll('[data-untuk]').forEach(function (bagian) {
            var cocok = bagian.dataset.untuk === pilih.value;
            bagian.hidden = !cocok;
            bagian.disabled = !cocok;
        });
    }
    pilih.addEventListener('change', sesuaikan);
    window.addEventListener('pageshow', sesuaikan);
});

// Penghitung angka NIK, supaya warga tahu kurang berapa.
document.querySelectorAll('[data-hitung]').forEach(function (kolom) {
    var ket = document.getElementById(kolom.id + '-ket');
    if (!ket) return;
    var asli = ket.textContent, perlu = Number(kolom.dataset.hitung);
    kolom.addEventListener('input', function () {
        var n = kolom.value.replace(/\D/g, '').length;
        ket.textContent = n ? n + ' dari ' + perlu + ' angka' : asli;
        ket.classList.toggle('pas', n === perlu);
    });
});

// Nomor referensi otomatis huruf besar dan diberi tanda hubung.
document.querySelectorAll('[data-referensi]').forEach(function (kolom) {
    kolom.addEventListener('change', function () {
        var s = kolom.value.toUpperCase().replace(/[^0-9A-Z]/g, '');
        if (/^TL[0-9A-Z]{12}$/.test(s)) kolom.value = 'TL-' + s.slice(2).match(/.{4}/g).join('-');
    });
});

document.querySelectorAll('[data-salin]').forEach(function (tombol) {
    if (!navigator.clipboard) return;
    tombol.hidden = false;
    tombol.addEventListener('click', function () {
        navigator.clipboard.writeText(document.getElementById(tombol.dataset.salin).textContent.trim())
            .then(function () { tombol.querySelector('span').textContent = 'Tersalin'; });
    });
});

// Bawa pengguna langsung ke isian pertama yang salah.
var salah = document.querySelector('[aria-invalid="true"]');
if (salah) salah.focus();

// SR-09: muat ulang setelah batas waktu, lalu server yang mengeluarkan petugas.
var batas = Number(document.body.dataset.timeout);
if (batas) setTimeout(function () { window.location.reload(); }, (batas + 5) * 1000);
