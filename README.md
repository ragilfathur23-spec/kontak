## Overview

Aplikasi kontak sederhana ini dibuat untuk penggunaan pribadi, sehingga aspek keamanannya belum menjadi perhatian. Saya menyadari bahwa hal ini bukan praktik yang baik, terutama untuk aplikasi komersial atau yang dipublikasikan. Karena itu, aplikasi ini sebaiknya hanya dijalankan di komputer lokal.

Tujuan repositori ini adalah menunjukkan bahwa saya dapat menyelesaikan seluruh gagasan saya, mulai dari wireframe, mockup, hingga aplikasi yang bisa menambah, mengubah, dan menghapus data.

**Teknologi yang digunakan:** HTML, CSS, JavaScript, PHP, MySQL, dan XAMPP 8.6.1

## Disclaimer

Seluruh kode di repositori ini merupakan hasil kerja AI. Cara ini saya pilih karena keterbatasan waktu dan pemahaman saya tentang template koding, sehingga proses belajar menjadi lebih cepat dan mudah. Dokumentasi kodenya juga saya simpan untuk dipelajari perlahan jika diperlukan di kemudian hari.

Di luar koding, mulai dari gagasan, pengembangan gagasan, hingga cara kerja untuk mencapai tujuan adalah hasil saya sendiri, dan itulah nilai yang ingin saya tonjolkan dalam karya ini.

---

[\> Wireframe](#wireframe)<br>
[\> Mockup](#mockup)<br>
[\> FrontEnd — HTML](#frontend--html)<br>
[\> FrontEnd — CSS](#frontend--css)<br>
[\> BackEnd — PHP](#backend--php)<br>
[\> FrontEnd — JavaScript](#frontend--javascript)

---

<details>
<summary><a name="wireframe"></a><strong>Wireframe</strong></summary>

- Kerangka pengembangan gagasan aplikasi
- Gambaran tata letak dan hierarki
- 3 bagian dipisah garis (direpresentasikan sebagai satu layar penuh)

![Wireframe](gambar/wireframe.jpg)

</details>

---

<details>
<summary><a name="mockup"></a><strong>Mockup</strong></summary>

- Pewarnaan
  - primer untuk aksi (biru: tambah, merah: hapus)
  - sekunder untuk penutup aksi (simpan: hijau)
  - netral untuk latar, garis, dan teks
- Memperjelas tampilan fitur (tombol, input teks, hierarki)
- Layar fokus form tambah (layar beranda disamarkan)

![Mockup](gambar/mockup.jpg)

**Kelemahan mockup**

- Tidak ada konfirmasi hapus
- Tidak ada validasi kolom kosong, nomor berisi huruf, nomor sudah terdaftar
- Tidak ada kondisi untuk tampilan belum ada kontak
- Detail edit (tombol **+** disembunyikan dan baris lain tidak bisa diklik) tidak diperjelas

</details>

---

<details>
<summary><a name="frontend--html"></a><strong>FrontEnd — HTML</strong></summary>

- Tag HTML murni (dokumentasi kode: [`kontrol versi/1. tag murni html_index.html`](kontrol%20versi/1.%20tag%20murni%20html_index.html))

![HTML murni](gambar/1.PNG)

</details>

---

<details>
<summary><a name="frontend--css"></a><strong>FrontEnd — CSS</strong></summary>

- Atribusi FrontEnd — HTML untuk CSS (dokumentasi kode: [`kontrol versi/2. atribusi css_index.html`](kontrol%20versi/2.%20atribusi%20css_index.html))
- `style.css`

![Tampilan CSS](gambar/2.PNG)

</details>

---

<details>
<summary><a name="backend--php"></a><strong>BackEnd — PHP</strong></summary>

- Atribusi FrontEnd — HTML untuk PHP (dokumentasi kode: [`kontrol versi/3. atribusi php_index.php`](kontrol%20versi/3.%20atribusi%20php_index.php))
- `database.sql` (basis data aplikasi)
- `koneksi.php` (dokumentasi kode: [`kontrol versi/4. basis data_index.php`](kontrol%20versi/4.%20basis%20data_index.php))

![Koneksi basis data](gambar/4.PNG)

- Fitur tambah (dokumentasi kode: [`kontrol versi/5.dengan tambah_index.php`](kontrol%20versi/5.dengan%20tambah_index.php))

![Fitur tambah](gambar/5.PNG)

- Fitur ubah (dokumentasi kode: [`kontrol versi/6. dengan ubah_index.php`](kontrol%20versi/6.%20dengan%20ubah_index.php))

![Fitur ubah](gambar/6.PNG)

- Fitur hapus (dokumentasi kode: [`kontrol versi/7. dengan hapus_index.php`](kontrol%20versi/7.%20dengan%20hapus_index.php))

![Fitur hapus](gambar/7.PNG)

</details>

---

<details open>
<summary><a name="frontend--javascript"></a><strong>FrontEnd — JavaScript</strong></summary>

- Atribusi FrontEnd — HTML untuk JavaScript (dokumentasi kode: [`kontrol versi/8. dengan js_index.php`](kontrol%20versi/8.%20dengan%20js_index.php))

- Tangkapan layar beranda

![Tangkapan layar beranda](gambar/8.1.PNG)

- Tangkapan layar modal form tambah

![Tangkapan layar modal form tambah](gambar/8.2.PNG)

- Tangkapan layar berhasil tambah

![Tangkapan layar berhasil tambah](gambar/8.3.PNG)

- Tangkapan layar berhasil ubah

![Tangkapan layar berhasil ubah](gambar/8.4.PNG)

- Tangkapan konfirmasi hapus

![Tangkapan konfirmasi hapus](gambar/8.5.PNG)

- Tangkapan layar berhasil hapus

![Tangkapan layar berhasil hapus](gambar/8.6.PNG)

</details>