# Desain UI — Si Bungas

## Tujuan
Membuat antarmuka Si Bungas terlihat seperti aplikasi operasional profesional yang dibuat oleh tim produk, bukan template atau tampilan generatif. Fokus utama: cepat dipindai, tenang, konsisten, dan mengutamakan data.

## Prinsip Visual
- **Clean & restrained:** gunakan ruang putih, border tipis, dan sedikit efek.
- **Data first:** angka penting harus paling mudah ditemukan.
- **Professional:** hindari gradient besar, glassmorphism, neon, emoji sebagai ikon UI, dan animasi dekoratif.
- **Consistent:** radius, spacing, tipografi, warna, dan state harus seragam di semua modul.
- **Operational:** status kritis harus jelas tetapi tidak memenuhi layar.

## Arah Visual
- Background utama: `#F6F7F9`
- Surface/card: `#FFFFFF`
- Border: `#E5E7EB`
- Text utama: `#111827`
- Text sekunder: `#64748B`
- Text muted: `#9CA3AF`
- Primary: `#111827`
- Danger: `#DC2626`
- Success: `#059669`

Warna merah digunakan hanya untuk kondisi kritis atau tindakan penting. Jangan menjadikan merah sebagai warna dominan seluruh interface.

## Tipografi
Gunakan **Inter**.
- Page title: 24px / 700
- Section title: 14–16px / 700
- Body: 14px / 400–500
- Metadata: 11–12px / 500–600
- KPI: 30–32px / 700
- Label uppercase: 11px / 700 dengan letter spacing ringan

## Layout
- Sidebar desktop: ±248px, putih, border kanan tipis.
- Header: ±72px, putih, border bawah tipis.
- Content: padding 28–32px.
- Gunakan grid dengan gap 16–24px.
- Maksimalkan lebar konten untuk tabel dan data; jangan membuat card terlalu sempit.

## Navigation
Sidebar harus sederhana:
1. Operasional
   - Dashboard
   - Master Inventori
   - Mutasi Stok
2. Analitik
   - Analisis K-Means

Active state memakai background `#111827` dan teks putih. Inactive state memakai teks slate. Tidak perlu shadow besar atau warna mencolok.

## Card
Card standar:
- Background putih
- Border `#E5E7EB`
- Radius 14px
- Shadow sangat ringan atau tanpa shadow
- Padding 20–24px

Hindari card dengan gradient, glass effect, outline berlebihan, atau ikon dekoratif besar.

## Dashboard
Urutan informasi:
1. Judul halaman + deskripsi singkat
2. Tiga KPI utama
3. Distribusi K-Means
4. Tabel stok yang membutuhkan perhatian

Dashboard tidak boleh terasa seperti landing page. Gunakan bahasa operasional yang singkat dan langsung.

## Data Table
- Header kecil, uppercase, muted.
- Garis pemisah tipis.
- Row height nyaman.
- Angka rata kanan.
- Part number dapat menggunakan font monospace.
- Status kritis memakai merah secukupnya.
- Empty state harus informatif, bukan ilustrasi dekoratif.

## Button & Link
- Primary: dark neutral (`#111827`)
- Secondary: white + border
- Danger: merah hanya untuk aksi destruktif
- Link action: text-only dengan hover yang jelas

Hindari tombol besar dengan gradient atau efek glow.

## Iconography
Gunakan ikon outline yang konsisten. Jangan menggunakan emoji sebagai bagian dari navigasi atau data visualization. Ukuran ikon umumnya 18–20px.

## Motion
Animasi harus fungsional dan singkat:
- Hover transition: 150–200ms
- Tidak ada animasi slide-up pada seluruh halaman.
- Jangan gunakan pulse untuk elemen normal.
- Animasi hanya untuk feedback status atau perubahan data yang penting.

## Responsive
- Desktop: sidebar tetap terlihat.
- Tablet: content grid turun menjadi 1–2 kolom.
- Mobile: sidebar harus dapat disembunyikan melalui menu.
- Tabel harus horizontal-scroll tanpa merusak layout.

## Anti-AI / Anti-Template Rules
Jangan gunakan:
- Gradient sebagai background utama.
- Glassmorphism.
- Excessive rounded corners.
- Excessive shadows.
- Emoji sebagai UI icon.
- Copywriting generik seperti “Selamat datang di era transformasi digital”.
- Kartu statistik dengan terlalu banyak ornamen.
- Animasi masuk pada setiap komponen.
- Warna neon atau kombinasi warna yang terlalu ramai.

Gunakan prinsip **quiet confidence**: aplikasi terlihat matang karena struktur, spacing, hierarchy, dan konsistensi — bukan karena dekorasi.

## Status
Implementasi awal pada branch `ui-clean-professional` mencakup shell/layout utama dan dashboard. Modul lain harus mengikuti token dan prinsip yang sama saat diperbarui.