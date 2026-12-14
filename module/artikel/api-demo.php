<h2>Integrasi API REST dan JSON</h2>

<h3>Tambah Artikel</h3>

<form id="form-artikel">
    <div>
        <label for="judul">Judul Artikel</label><br>
        <input
            type="text"
            id="judul"
            name="judul"
            required
        >
    </div>

    <br>

    <div>
        <label for="isi">Isi Artikel</label><br>
        <textarea
            id="isi"
            name="isi"
            rows="5"
            required
        ></textarea>
    </div>

    <br>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-artikel" aria-live="polite"></p>

<hr>

<h3>Daftar Artikel dari API</h3>

<div id="daftar-artikel" aria-live="polite">
    Memuat data...
</div>

<script src="/assets/js/artikel-api.js" defer></script>