<div id="modal-konfirmasi" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-konfirmasi-judul">
    <div id="modal-konfirmasi-latar" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl px-6 pt-8 pb-6 text-center">
        <div id="modal-konfirmasi-ikon" class="mx-auto w-16 h-16 rounded-full bg-orange-50 flex items-center justify-center">
            <div id="modal-konfirmasi-tanda" class="w-9 h-9 rounded-full border-2 border-brand-orange text-brand-orange flex items-center justify-center text-lg font-extrabold">?</div>
        </div>
        <h3 id="modal-konfirmasi-judul" class="mt-4 text-xl font-extrabold text-slate-900">Konfirmasi</h3>
        <p id="modal-konfirmasi-pesan" class="mt-2 text-sm text-slate-600 leading-relaxed"></p>
        <div class="mt-6 flex items-center justify-center gap-3">
            <button type="button" id="modal-konfirmasi-batal"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition">Batal</button>
            <button type="button" id="modal-konfirmasi-ya"
                    class="px-5 py-2.5 rounded-xl bg-brand-darkBlue hover:bg-brand-blue text-white text-sm font-bold transition">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('modal-konfirmasi');
    if (!modal) return;
    var btnYa = document.getElementById('modal-konfirmasi-ya');
    var tanda = document.getElementById('modal-konfirmasi-tanda');
    var ikon  = document.getElementById('modal-konfirmasi-ikon');
    var formAktif = null, tombolAsal = null;

    var KELAS_BIRU  = ['bg-brand-darkBlue', 'hover:bg-brand-blue'];
    var KELAS_MERAH = ['bg-red-600', 'hover:bg-red-700'];

    function atur(el, hapus, tambah) {
        hapus.forEach(function (k) { el.classList.remove(k); });
        tambah.forEach(function (k) { el.classList.add(k); });
    }

    function buka(form) {
        formAktif = form;
        tombolAsal = document.activeElement;

        var pesan = form.getAttribute('data-konfirmasi') || '';
        var field = form.getAttribute('data-field');
        if (field && form.elements[field] && form.elements[field].options) {
            var sel = form.elements[field];
            pesan = pesan.replace('{field}', sel.options[sel.selectedIndex].text);
        }

        document.getElementById('modal-konfirmasi-judul').textContent = form.getAttribute('data-judul') || 'Konfirmasi';
        document.getElementById('modal-konfirmasi-pesan').textContent = pesan;
        btnYa.textContent = form.getAttribute('data-ya') || 'Ya, Lanjutkan';
        btnYa.disabled = false;

        if (form.getAttribute('data-warna') === 'merah') {
            atur(btnYa, KELAS_BIRU, KELAS_MERAH);
            atur(ikon, ['bg-orange-50'], ['bg-red-50']);
            atur(tanda, ['border-brand-orange', 'text-brand-orange'], ['border-red-600', 'text-red-600']);
            tanda.textContent = '!';
        } else {
            atur(btnYa, KELAS_MERAH, KELAS_BIRU);
            atur(ikon, ['bg-red-50'], ['bg-orange-50']);
            atur(tanda, ['border-red-600', 'text-red-600'], ['border-brand-orange', 'text-brand-orange']);
            tanda.textContent = '?';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        btnYa.focus();
    }

    function tutup() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        formAktif = null;
        if (tombolAsal && tombolAsal.focus) tombolAsal.focus();
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.hasAttribute || !form.hasAttribute('data-konfirmasi')) return;
        e.preventDefault();
        e.stopPropagation();
        buka(form);
    }, true);

    document.getElementById('modal-konfirmasi-batal').addEventListener('click', tutup);
    document.getElementById('modal-konfirmasi-latar').addEventListener('click', tutup);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup();
    });

    btnYa.addEventListener('click', function () {
        if (!formAktif) return;
        this.disabled = true;
        this.textContent = 'Memproses...';
        formAktif.submit();
    });
})();
</script>