// Mengambil dan menampilkan daftar artikel
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/api/artikel.php');
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');
            const tombolUbah = document.createElement('button');
            const tombolHapus = document.createElement('button');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            tombolUbah.textContent = 'Ubah';
            tombolHapus.textContent = 'Hapus';

            tombolUbah.addEventListener('click', async () => {
                const judulBaru = prompt('Masukkan judul baru:', artikel.judul);
                if (judulBaru === null) return;

                const isiBaru = prompt('Masukkan isi baru:', artikel.isi);
                if (isiBaru === null) return;

                try {
                    const response = await fetch(
                        `/api/artikel.php?id=${artikel.id}`,
                        {
                            method: 'PUT',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({
                                judul: judulBaru,
                                isi: isiBaru
                            })
                        }
                    );

                    const result = await response.json();

                    if (!response.ok) throw new Error(result.message);

                    alert(result.message);
                    await loadArtikel();

                } catch (error) {
                    alert('Gagal mengubah artikel: ' + error.message);
                }
            });

            tombolHapus.addEventListener('click', async () => {
                if (!confirm('Yakin ingin menghapus artikel ini?')) return;

                try {
                    const response = await fetch(
                        `/api/artikel.php?id=${artikel.id}`,
                        {method: 'DELETE'}
                    );

                    const result = await response.json();

                    if (!response.ok) throw new Error(result.message);

                    alert(result.message);
                    await loadArtikel();

                } catch (error) {
                    alert('Gagal menghapus artikel: ' + error.message);
                }
            });

            item.append(judul, isi, tombolUbah, tombolHapus);
            item.appendChild(document.createElement('hr'));
            container.appendChild(item);
        });

    } catch (error) {
        container.textContent =
            'Gagal memuat data. Periksa koneksi atau server: ' + error.message;
    }
}

// POST: Mengirim artikel baru
const form = document.getElementById('form-artikel');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        isi: document.getElementById('isi').value.trim()
    };

    const pesan = document.getElementById('pesan-artikel');
    pesan.textContent = 'Mengirim data...';

    try {
        const response = await fetch('/api/artikel.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!response.ok) throw new Error(result.message);

        pesan.textContent = result.message;
        form.reset();
        await loadArtikel();

    } catch (error) {
        pesan.textContent =
            'Gagal mengirim data. Periksa koneksi atau server: ' + error.message;
    }
});

// Menjalankan GET ketika halaman selesai dimuat
document.addEventListener('DOMContentLoaded', loadArtikel);