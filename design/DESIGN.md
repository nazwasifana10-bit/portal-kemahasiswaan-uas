---
name: "Poliban Kemahasiswaan"
description: "Sistem desain resmi, modern, dan bersih untuk Portal Kemahasiswaan Politeknik Negeri Banjarmasin dengan warna utama biru tua dan aksen kuning emas."
source_project: "Portal Kemahasiswaan Poliban (Stitch ID: 4713737892475107560)"
---

# DESIGN.md — Portal Kemahasiswaan Politeknik Negeri Banjarmasin

Dokumen ini menjadi acuan tunggal untuk warna, tipografi, jarak, bentuk, elevasi, transisi, dan komponen UI seluruh halaman Portal Kemahasiswaan Politeknik Negeri Banjarmasin (publik maupun admin). Konfigurasi Tailwind terkait tersimpan di [`tailwind.config.js`](./tailwind.config.js) dan lembar komponen kanonik tersimpan di [`components/`](./components/).

## 1. Gambaran Umum

- **Karakter visual:** Resmi, modern, bersih (*Corporate / Modern* dengan *Minimalism* terukur).
- **Hierarki merek:** Biru tua institusional (`#00163C` / `#0F2B5B`) sebagai jangkar otoritas untuk navbar, sidebar admin, tombol primer, dan tajuk utama; kuning emas (`#FEBF27` / `#7A5900`) sebagai aksen untuk penanda aktif, lencana sorotan, dan CTA sekunder di atas latar biru tua.
- **Latar & keterbacaan:** Permukaan putih (`#FFFFFF`) dan abu-abu sejuk (`#FAF8FD` / `#F4F3F8`) agar berita, pengumuman, direktori UKM, dan tabel admin mudah dipindai.
- **Bahasa & nada:** Bahasa Indonesia resmi, informatif, ramah mahasiswa, dan lugas. Gunakan *sentence case* untuk judul bagian, label tombol, dan isi paragraf; *Title Case* hanya untuk nama resmi institusi, jabatan, program studi, dan nama UKM.
- **Ikonografi:** Google **Material Symbols Outlined**.
- **Format angka & tanggal:** Format tanggal Indonesia (`26 Desember 2026` / `26 Des 2026`) dengan `tabular-nums` pada angka statistik, waktu kegiatan, dan kolom tabel.

---

## 2. Warna (Color Tokens)

Semua token tersedia sebagai utilitas Tailwind (contoh: `bg-primary-container`, `text-on-surface-variant`, `border-outline-variant`).

### Palet Utama & Aksen

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `primary` | `#00163C` | Hover tombol primer, judul penting, teks kontras tinggi di atas terang |
| `on-primary` | `#FFFFFF` | Teks/ikon di atas `primary` dan `primary-container` |
| `primary-container` | `#0F2B5B` | Navbar utama, sidebar admin, tombol aksi primer, footer |
| `on-primary-container` | `#E0E8FF` | Teks/ikon sekunder di atas `primary-container` |
| `secondary` | `#7A5900` | Teks/tautan aksen emas yang aman kontras di atas permukaan terang |
| `on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| `secondary-container` | `#FEBF27` | Badge sorotan, indikator aktif, tombol sekunder/CTA di atas biru tua |
| `on-secondary-container` | `#3B2800` | Teks/ikon di atas `secondary-container` |
| `tertiary` | `#2C1000` | Aksen tersier gelap |
| `on-tertiary` | `#FFFFFF` | Teks di atas `tertiary` |
| `tertiary-container` | `#4C2000` | Wadah aksen tersier |
| `on-tertiary-container` | `#F5D0B8` | Teks di atas `tertiary-container` |

### Palet Semantik (Status)

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `success` / `on-success` | `#166534` / `#FFFFFF` | Status berhasil/aktif/terbit |
| `success-container` / `on-success-container` | `#DCFCE7` / `#14532D` | Latar badge & alert sukses |
| `warning` / `on-warning` | `#92400E` / `#FFFFFF` | Status peringatan/draf/menunggu |
| `warning-container` / `on-warning-container` | `#FEF3C7` / `#78350F` | Latar badge & alert peringatan |
| `error` / `on-error` | `#BA1A1A` / `#FFFFFF` | Tombol destruktif, pesan error, validasi gagal |
| `error-container` / `on-error-container` | `#FFDAD6` / `#93000A` | Latar badge & alert error |

### Permukaan, Teks & Garis Batas

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `background` / `surface` | `#FAF8FD` | Latar halaman publik |
| `on-background` / `on-surface` | `#1A1B1F` | Teks utama |
| `surface-bright` / `surface-container-lowest` | `#FFFFFF` | Kartu, tabel, input, modal, kartu login |
| `surface-container-low` | `#F4F3F8` | Latar area konten admin, hover baris tabel |
| `surface-container` | `#EFEDF2` | Header tabel, panel sekunder |
| `surface-container-high` | `#E9E7EC` | Elemen netral terangkat |
| `surface-container-highest` | `#E3E2E7` | Elemen netral tertinggi |
| `surface-dim` | `#DBD9DE` | Permukaan redup / pemisah kuat |
| `surface-variant` | `#E1E2ED` | Latar badge status netral |
| `on-surface-variant` | `#44474F` | Teks sekunder, label ikon, teks bantuan |
| `outline` | `#747780` | Garis fokus / batas kuat |
| `outline-variant` | `#C4C6D0` | Border halus `1px solid` kartu, tabel, input |
| `inverse-surface` / `inverse-on-surface` | `#2F3034` / `#F2F0F5` | Tooltip / toast gelap |
| `inverse-primary` | `#AFC6FF` | Tautan/aksen terang di atas `inverse-surface` |
| `shadow` / `scrim` | `#000000` | Bayangan lembut dan overlay modal |

---

## 3. Tipografi (Font & Skala Teks)

| Peran | Font Family | Fallback | Utility Tailwind |
| :--- | :--- | :--- | :--- |
| Display & Headline | **Mulish** | `sans-serif` | `font-display`, `font-headline` |
| Title, Body & Label | **Instrument Sans** | `sans-serif` | `font-title`, `font-body`, `font-label` |
| Kode, Tanggal & Angka | **Spline Sans Mono** | `monospace` | `font-mono` |

### Skala Tipografi

| Token | Font | Size | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Mulish | `44px` | `800` | `52px` | `-0.5px` |
| `display-lg-mobile` | Mulish | `32px` | `800` | `40px` | `-0.25px` |
| `headline-lg` | Mulish | `32px` | `700` | `40px` | `-0.25px` |
| `headline-md` | Mulish | `24px` | `700` | `32px` | `-0.15px` |
| `headline-sm` | Mulish | `20px` | `700` | `28px` | `0px` |
| `title-lg` | Mulish | `18px` | `700` | `26px` | `0px` |
| `title-md` | Instrument Sans | `16px` | `600` | `24px` | `0px` |
| `title-sm` | Instrument Sans | `14px` | `600` | `20px` | `0.1px` |
| `body-lg` | Instrument Sans | `16px` | `400` | `26px` | `0px` |
| `body-md` | Instrument Sans | `14px` | `400` | `22px` | `0px` |
| `body-sm` | Instrument Sans | `12px` | `400` | `18px` | `0.1px` |
| `label-lg` | Instrument Sans | `14px` | `600` | `20px` | `0.1px` |
| `label-md` | Instrument Sans | `12px` | `600` | `16px` | `0.2px` |
| `label-sm` | Instrument Sans | `12px` | `600` | `16px` | `0.3px` |
| `mono-md` | Spline Sans Mono | `13px` | `500` | `20px` | `0px` |

---

## 4. Jarak, Tata Letak, Bentuk & Elevasi

### Token Jarak (Spacing)

| Token | Nilai | Kegunaan |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak label ke input, ikon rapat |
| `gutter-sm` | `8px` | Jarak ikon ke teks tombol, item daftar rapat |
| `gutter-md` | `16px` | Margin halaman sempit/mobile, padding kompak |
| `gutter-lg` | `24px` | Celah kolom grid (gutter), padding standar kartu |
| `gutter-xl` | `32px` | Jarak antar blok besar |
| `section` | `64px` | Padding vertikal antar bagian halaman publik |
| `page-margin` | `32px` | Margin horizontal halaman desktop |

### Tata Letak (Layout)

- **Halaman publik:** Kontainer terpusat maksimal `1280px`, grid 12 kolom, gutter `24px`, margin halaman `32px` di desktop dan `16px` di layar sempit (responsif `360px` – `1366px`).
- **Panel admin:** Tata letak dua kolom — sidebar tetap selebar `260px` di kiri (`bg-primary-container`, `#0F2B5B`) dan area konten utama fleksibel di kanan (`bg-surface-container-low`, `#F4F3F8`).

### Radius Sudut (Border Radius)

| Token | Nilai | Kegunaan |
| :--- | :--- | :--- |
| `rounded-sm` | `4px` | Tag kecil, kotak centang |
| `rounded` (`DEFAULT`) | `8px` | Tombol, input, select |
| `rounded-md` | `12px` | Kartu konten, panel tabel |
| `rounded-lg` | `16px` | Kontainer hero, kartu login |
| `rounded-xl` | `24px` | Modal / wadah besar khusus |
| `rounded-full` | `9999px` | Badge/chip status, avatar, titik indikator |

### Elevasi & Transisi (Depth & Motion)

- **Elevasi:** Mengutamakan *tonal layers* + border halus `1px solid #C4C6D0` (`border-outline-variant`). Bayangan lembut (`shadow-sm` / `shadow-md`) hanya dipakai untuk navbar mengambang, dropdown, kartu hero, atau kartu login.
- **Motion:**
  - `state-change`: `120ms ease-out` (delay `0ms`) — hover, fokus, perubahan warna tombol/input.
  - `surface-enter`: `250ms cubic-bezier(0.2, 0, 0, 1)` (delay `0ms`) — kemunculan panel, tab, atau slide hero.
  - `surface-exit`: `150ms cubic-bezier(0.3, 0, 1, 1)` (delay `0ms`) — penutupan panel/modal.

---

## 5. Komponen Utama

Implementasi HTML kanonik tersedia di folder [`components/`](./components/):

### Badge ([`badge.html`](./components/badge.html))
- `badge-numeric`: `inline-flex items-center justify-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-mono text-label-sm tabular-nums`
- `badge-status`: `rounded-full px-3 py-1 bg-surface-variant text-primary font-label text-label-sm`
- `badge-success`: `rounded-full px-3 py-1 bg-success-container text-on-success-container font-label text-label-sm`
- `badge-warning`: `rounded-full px-3 py-1 bg-warning-container text-on-warning-container font-label text-label-sm`
- `badge-error`: `rounded-full px-3 py-1 bg-error-container text-on-error-container font-label text-label-sm`
- `badge-dot`: Indikator titik status aktivitas baru (`role="status"`, `aria-label`).

### Button ([`button.html`](./components/button.html))
Semua tombol menggunakan `rounded` (`8px`), `px-5 py-2.5`, `font-label text-label-lg`, dan `transition-colors duration-state-change ease-state-change`.
- `button-primary`: `bg-primary-container text-on-primary hover:bg-primary focus-visible:ring-2 focus-visible:ring-secondary-container`
- `button-secondary`: `bg-secondary-container text-on-secondary-container hover:opacity-90 focus-visible:ring-2 focus-visible:ring-primary`
- `button-tertiary`: `border border-outline-variant bg-surface-container-lowest text-primary hover:bg-surface-container-low focus-visible:ring-2 focus-visible:ring-primary`
- `button-destructive`: `bg-error text-on-error hover:opacity-90 focus-visible:ring-2 focus-visible:ring-error`
- `button-primary-disabled`: State `disabled` dengan kontras teredam.
- `button-icon`: Tombol aksi ikon saja (edit/hapus/dll.) dengan `aria-label`.
- `button-with-icon`: Tombol primer dengan ikon Material Symbols + `gap-gutter-sm`.

### Card ([`card.html`](./components/card.html))
Semua kartu menggunakan `rounded-md` (`12px`), `bg-surface-container-lowest`, dan `border border-outline-variant`.
- `card-elevated`: Kartu konten/berita dengan `overflow-hidden shadow-sm`.
- `card-action`: Kartu dengan padding `p-gutter-lg gap-gutter-md` dan tombol aksi di bagian bawah (`justify-between`).
- `card-interactive`: Tautan kartu `<a>` dengan hover `hover:border-primary` dan fokus `focus-visible:ring-2 focus-visible:ring-primary`.
- `card-interactive-2`: Elemen kartu klik (`role="button" tabindex="0"`).

### Input Field ([`input-field.html`](./components/input-field.html))
- `input-field-text`: Wrapper `<label class="flex flex-col gap-gutter-xs w-full">` dengan teks label `font-label text-label-md text-on-surface` dan teks bantuan (`aria-describedby`).
- `input-field-icon`: Input dengan ikon Material Symbols di posisi `left-3` (`pointer-events-none text-on-surface-variant`).

### Table ([`table.html`](./components/table.html))
Semua tabel dibungkus wadah `w-full rounded-md border border-outline-variant bg-surface-container-lowest overflow-hidden`.
- `table-standard`: Tabel data standar dengan angka `tabular-nums`.
- `table-interactive`: Baris interaktif dengan aksi edit/hapus.
- `table-selectable`: Tabel dengan kolom checkbox seleksi baris.

---

## 6. Inventaris Halaman & Tangkapan Layar

| No | Halaman | File HTML | Tangkapan Layar (1280px) | Ukuran |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Beranda Portal Kemahasiswaan | [`Beranda.html`](./screens/beranda/Beranda.html) | [`01-beranda.png`](./screenshots/01-beranda.png) | `1280 × 3391` |
| 2 | Daftar & Detail Berita | [`DaftarDanDetailBerita.html`](./screens/daftar-detail-berita/DaftarDanDetailBerita.html) | [`02-daftar-detail-berita.png`](./screenshots/02-daftar-detail-berita.png) | `1280 × 1470` |
| 3 | Login Admin | [`LoginAdmin.html`](./screens/login-admin/LoginAdmin.html) | [`03-login-admin.png`](./screenshots/03-login-admin.png) | `1280 × 1024` |
| 4 | Dashboard Admin | [`DashboardAdmin.html`](./screens/dashboard-admin/DashboardAdmin.html) | [`04-dashboard-admin.png`](./screenshots/04-dashboard-admin.png) | `1280 × 1024` |
| 5 | Kelola Berita | [`KelolaBerita.html`](./screens/kelola-berita/KelolaBerita.html) | [`05-kelola-berita.png`](./screenshots/05-kelola-berita.png) | `1280 × 1024` |
| 6 | Direktori & Detail UKM | [`DirektoriUkm.html`](./screens/direktori-ukm/DirektoriUkm.html) | [`06-direktori-ukm.png`](./screenshots/06-direktori-ukm.png) | `1280 × 1578` |
| 7 | Agenda Kegiatan UKM | [`AgendaKegiatanUkm.html`](./screens/agenda-ukm/AgendaKegiatanUkm.html) | [`07-agenda-kegiatan-ukm.png`](./screenshots/07-agenda-kegiatan-ukm.png) | `1280 × 1233` |
| 8 | Kelola UKM & Kegiatan | [`KelolaUkmDanKegiatan.html`](./screens/kelola-ukm/KelolaUkmDanKegiatan.html) | [`08-kelola-ukm-dan-kegiatan.png`](./screenshots/08-kelola-ukm-dan-kegiatan.png) | `1280 × 1024` |
