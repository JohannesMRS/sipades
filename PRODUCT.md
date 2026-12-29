# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
Warga desa, termasuk warga lanjut usia, yang membuka situs (umumnya lewat HP) untuk mengetahui keadaan desanya: anggaran dan realisasinya, pembangunan yang sedang berjalan, pengumuman, berita, dan kontak kantor desa.

## Product Purpose
SIPADES (Sistem Informasi Transparansi dan Anggaran Desa) adalah situs resmi desa yang membuka informasi anggaran kepada warga. Situs ini berhasil jika warga bisa melihat dan memahami dari mana dana desa berasal dan untuk apa dana itu dipakai, tanpa harus datang ke kantor desa.

## Positioning
Transparansi anggaran adalah inti situs, bukan pelengkap profil desa. APBDes, realisasi per bidang dan per kegiatan, informasi pembangunan, dan dokumen publik ditampilkan langsung dari data yang diisi pemerintah desa.

## Operating Context
- Pemerintah desa mengisi semua data lewat panel admin Filament (`/admin`): pengaturan dan profil desa, perangkat desa, berita, APBDes, pembangunan, dokumen, potensi, dan galeri.
- Warga membaca halaman publik: beranda, APBDes, realisasi anggaran, informasi pembangunan, dokumen publik, berita, dan profil desa.
- Laporan realisasi dapat diunduh dalam bentuk Excel/CSV dan PDF.

## Capabilities and Constraints
- Desa "Berkah Bahagia" adalah desa fiktif. Situs ini adalah proyek mata kuliah, dan catatan bahwa kesamaan nama dan alamat tidak disengaja harus tetap tampil di footer.
- Stack yang sudah ada: Laravel, Blade, Tailwind CSS v4, Vite, dan Filament untuk admin. Grafik anggaran berupa batang HTML dan CSS, tanpa library grafik.
- Teks situs tidak boleh diganti tanpa persetujuan pemilik proyek. Teks baru selalu diusulkan dulu.

## Brand Commitments
- Nama: SIPADES; nama desa diambil dari Pengaturan Desa (saat ini "Berkah Bahagia").
- Bahasa: Bahasa Indonesia, nada resmi dan tenang seperti layanan publik.
- Logo: `public/images/logo.png` atau logo dari Pengaturan Desa.

## Evidence on Hand
- Data contoh di database: profil desa, visi/misi, lima perangkat desa beserta foto, berita dan pengumuman, lima potensi desa, galeri, serta APBDes tahun 2025 dan 2026 lengkap dengan kegiatan per bidang.
- Foto yang tersedia: `public/images/desa.jpg` dan unggahan admin di `storage/`.
- Tidak ada testimoni, logo mitra, atau metrik penggunaan. Jangan dibuat-buat.
- Isi kolom visi dan misi di database tampaknya tertukar dan perlu dirapikan dari panel admin.

## Product Principles
1. Anggaran lebih dulu: angka dan penggunaan dana desa harus mudah ditemukan dan dipahami.
2. Data asli dari admin: semua isi publik berasal dari database, tanpa angka atau kutipan karangan.
3. Jujur tentang status: situs selalu menyatakan dirinya proyek kuliah dengan desa fiktif.
4. Bahasa warga: istilah anggaran dijelaskan dengan kata sehari-hari.

## Accessibility & Inclusion
Pengguna mencakup warga lanjut usia di HP: teks yang cukup besar, kontras tinggi, target sentuh minimal 44px, dan semua animasi menghormati `prefers-reduced-motion`.
