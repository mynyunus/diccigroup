# Panduan Admin Panel - Dicci Group CMS

## Cara Log Masuk

1. Buka browser dan pergi ke: `http://127.0.0.1:8000/admin`
2. Masukkan kredensial:
   - **Email**: `admin@diccigroup.local`
   - **Password**: `password`
3. Klik "Log in"

---

## Menu-Menu dalam Admin Panel

### 1. Contact Messages (Mesej Pelanggan)

**Lokasi**: Menu "Contact Messages" di sidebar kiri

**Fungsi**:
- Lihat semua mesej yang dihantar oleh pelanggan melalui form "Hubungi Kami"
- Baca butiran setiap mesej (nama, email, subjek, mesej)
- Tandakan mesej sebagai "Dibaca" (`is_read`) dengan mengklik edit dan toggle "Is Read"
- Padam mesej yang tidak diperlukan

**Cara Guna**:
1. Klik menu "Contact Messages"
2. Senarai semua mesej akan dipaparkan
3. Klik pada mesej untuk lihat butiran penuh
4. Untuk tandakan sebagai dibaca, klik "Edit" dan toggle "Is Read" kepada "Yes"
5. Klik "Save" untuk simpan perubahan

---

### 2. Berita (News)

**Lokasi**: Menu "Berita" di sidebar kiri

**Fungsi**:
- Tambah berita baharu
- Edit berita sedia ada
- Padam berita
- Upload gambar untuk berita
- Tetapkan tarikh terbit dan status (Draf/Diterbitkan/Diarkib)

**Cara Tambah Berita Baharu**:
1. Klik menu "Berita"
2. Klik butang "New" di bahagian atas
3. Isi maklumat:
   - **Tajuk**: Tajuk berita (slug akan auto-generate)
   - **Slug**: URL-friendly version (auto-generate dari tajuk)
   - **Ringkasan**: Ringkasan pendek untuk paparan di halaman senarai
   - **Kandungan**: Kandungan penuh berita (boleh guna rich text editor)
   - **Gambar**: Upload gambar untuk berita
   - **Tarikh Terbit**: Pilih tarikh dan masa untuk terbitkan
   - **Status**: Pilih "Diterbitkan" untuk paparkan di website
4. Klik "Create" untuk simpan

**Cara Edit Berita**:
1. Klik menu "Berita"
2. Klik "Edit" pada berita yang ingin diubah
3. Ubah maklumat yang diperlukan
4. Klik "Save" untuk simpan perubahan

---

### 3. Produk (Products)

**Lokasi**: Menu "Produk" di sidebar kiri

**Fungsi**:
- Tambah produk baharu
- Edit produk sedia ada (nama, penerangan, ciri-ciri, gambar)
- Susun susunan paparan produk
- Aktifkan/nonaktifkan produk

**Cara Tambah Produk Baharu**:
1. Klik menu "Produk"
2. Klik butang "New"
3. Isi maklumat:
   - **Nama Produk**: Nama produk (slug auto-generate)
   - **Penerangan**: Penerangan lengkap produk
   - **Pengenalan Ringkas**: Intro pendek
   - **Senarai Ciri-ciri**: Klik "Add item" untuk tambah ciri-ciri (contoh: "Ramuan asli dari Timur Tengah")
   - **Gambar Produk**: Upload gambar produk
   - **Nama Route**: Route untuk halaman produk (contoh: `products.jus-arabic-gold`)
   - **Susunan**: Nombor untuk susunan paparan (lebih kecil = papar dahulu)
   - **Aktif**: Toggle untuk paparkan di website
4. Klik "Create" untuk simpan

**Nota**: Jika produk tidak aktif, ia tidak akan dipaparkan di halaman `/services`

---

### 4. Anak Syarikat (Subsidiary Services)

**Lokasi**: Menu "Anak Syarikat" di sidebar kiri

**Fungsi**:
- Tambah/edit maklumat anak syarikat (Dicci Flux, Impact, Hub, Empyre)
- Ubah penerangan perkhidmatan
- Pilih ikon dan warna untuk paparan
- Susun susunan paparan

**Cara Edit Anak Syarikat**:
1. Klik menu "Anak Syarikat"
2. Klik "Edit" pada anak syarikat yang ingin diubah
3. Ubah maklumat:
   - **Nama Anak Syarikat**: Nama syarikat
   - **Penerangan**: Penerangan perkhidmatan
   - **Ikon**: Pilih ikon (flux, impact, hub, empyre)
   - **Warna Ikon**: Warna untuk ikon (contoh: `#0A3D45`, `emerald`)
   - **Nama Route**: Route untuk halaman (contoh: `subsidiaries.flux`)
   - **Susunan**: Nombor untuk susunan
   - **Aktif**: Toggle untuk paparkan
4. Klik "Save" untuk simpan

---

### 5. Pasukan (Team Members)

**Lokasi**: Menu "Pasukan" di sidebar kiri

**Fungsi**:
- Tambah ahli pasukan baharu
- Edit maklumat ahli pasukan (nama, jawatan, penerangan)
- Upload gambar ahli pasukan
- Susun susunan paparan

**Cara Tambah Ahli Pasukan Baharu**:
1. Klik menu "Pasukan"
2. Klik butang "New"
3. Isi maklumat:
   - **Nama**: Nama penuh
   - **Jawatan**: Jawatan dalam syarikat
   - **Penerangan**: Penerangan ringkas
   - **Gambar**: Upload gambar (jika ada)
   - **Initials**: Initials untuk paparan jika tiada gambar (contoh: "ZA", "AM")
   - **Warna Gradient**: Warna background jika tiada gambar (contoh: `from-[#0A3D45] to-[#072a30]`)
   - **Susunan**: Nombor untuk susunan
   - **Aktif**: Toggle untuk paparkan
4. Klik "Create" untuk simpan

**Nota**: 
- Jika ada gambar, gambar akan dipaparkan
- Jika tiada gambar, sistem akan paparkan initials dengan gradient background
- Gradient color menggunakan format Tailwind CSS (contoh: `from-emerald-500 to-emerald-700`)

---

## Tips Penting

1. **Slug Auto-Generate**: Slug akan auto-generate dari nama/tajuk. Anda boleh edit secara manual jika perlu.

2. **Susunan (Order)**: Nombor lebih kecil akan dipaparkan dahulu. Contoh: Order 1 akan muncul sebelum Order 2.

3. **Status Aktif**: Hanya item yang "Aktif" akan dipaparkan di website. Item yang tidak aktif akan tersembunyi dari paparan awam.

4. **Upload Gambar**: 
   - Gambar akan disimpan di `storage/app/public/`
   - Pastikan storage link sudah dibuat: `php artisan storage:link`
   - Format gambar yang disokong: JPG, PNG, WebP

5. **Route Names**: Pastikan route name yang dimasukkan sudah wujud dalam `routes/web.php`. Jika tidak, link "Ketahui Lebih Lanjut" tidak akan berfungsi.

---

## Masalah Biasa & Penyelesaian

**Masalah**: Gambar tidak muncul di website
- **Penyelesaian**: Pastikan `php artisan storage:link` sudah dijalankan untuk create symbolic link

**Masalah**: Perubahan tidak muncul di website
- **Penyelesaian**: Clear cache dengan `php artisan cache:clear` dan `php artisan view:clear`

**Masalah**: Tidak boleh log masuk
- **Penyelesaian**: Pastikan email dan password betul. Jika lupa, reset password melalui database atau buat user baharu.

---

---

## Setup reCAPTCHA (Anti-Spam Protection)

Contact form telah dilengkapi dengan Google reCAPTCHA v2 untuk mencegah spam. Untuk mengaktifkan:

### Langkah 1: Dapatkan API Keys dari Google

1. Pergi ke: https://www.google.com/recaptcha/admin/create
2. Daftar/Log masuk dengan Google account
3. Isi maklumat:
   - **Label**: Dicci Group Contact Form
   - **reCAPTCHA type**: Pilih "reCAPTCHA v2" > "I'm not a robot" Checkbox
   - **Domains**: Tambah domain anda (cth: `127.0.0.1`, `localhost`, `diccigroup.com`)
4. Klik "Submit"
5. Anda akan dapat:
   - **Site Key** (untuk frontend)
   - **Secret Key** (untuk backend)

### Langkah 2: Tambah Keys ke .env File

Buka file `.env` dan tambah:

```env
RECAPTCHA_SITE_KEY=your_site_key_here
RECAPTCHA_SECRET_KEY=your_secret_key_here
```

### Langkah 3: Clear Cache

Jalankan command berikut:

```bash
php artisan config:clear
php artisan cache:clear
```

### Nota Penting

- Jika keys tidak ditetapkan, reCAPTCHA akan **tidak muncul** dan form masih boleh digunakan (untuk development)
- Untuk production, **WAJIB** setup reCAPTCHA untuk mencegah spam
- Pastikan domain dalam Google reCAPTCHA settings match dengan domain website anda

---

## Bantuan Tambahan

Jika ada masalah atau soalan, sila hubungi developer atau rujuk dokumentasi Laravel/Filament.

---

**Dikemaskini**: Disember 2024

