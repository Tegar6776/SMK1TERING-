# Use Case Diagram for School Profile Website

```mermaid
graph TD
    %% Define actors
    classDef actor fill:#f9f,stroke:#333,stroke-width:2px;
    
    Admin["Admin Sekolah"]:::actor
    Visitor["Pengunjung Website"]:::actor
    
    %% Define use cases
    classDef usecase fill:#bbf,stroke:#333,stroke-width:1px,rx:5px,ry:5px;
    
    %% Admin use cases
    UC1["Mengelola Konten Halaman Utama"]:::usecase
    UC2["Mengelola Berita & Pengumuman"]:::usecase
    UC3["Mengelola Galeri Foto & Video"]:::usecase
    UC4["Mengelola Informasi PPDB"]:::usecase
    UC5["Mengelola FAQ"]:::usecase
    UC6["Mengelola Profil Sekolah"]:::usecase
    UC7["Mengelola Pesan Kontak"]:::usecase
    UC8["Mengelola Program Keahlian"]:::usecase
    UC9["Mengelola Pengguna"]:::usecase
    
    %% Visitor use cases
    UC10["Melihat Halaman Utama"]:::usecase
    UC11["Melihat Berita & Pengumuman"]:::usecase
    UC12["Melihat Galeri"]:::usecase
    UC13["Melihat Informasi PPDB"]:::usecase
    UC14["Melihat FAQ"]:::usecase
    UC15["Melihat Profil Sekolah"]:::usecase
    UC16["Mengirim Pesan Kontak"]:::usecase
    UC17["Melihat Program Keahlian"]:::usecase
    
    %% Connect actors to use cases
    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
    
    Visitor --> UC10
    Visitor --> UC11
    Visitor --> UC12
    Visitor --> UC13
    Visitor --> UC14
    Visitor --> UC15
    Visitor --> UC16
    Visitor --> UC17
    
    %% Define relationships/extensions
    UC1 -.-> |includes| UC1_1["Mengatur Hero Section"]
    UC1 -.-> |includes| UC1_2["Mengatur Featured Programs"]
    UC1 -.-> |includes| UC1_3["Mengatur Testimonials"]
    UC1 -.-> |includes| UC1_4["Mengatur Statistics"]
    
    UC2 -.-> |includes| UC2_1["Mengelola Kategori Berita"]
    UC2 -.-> |includes| UC2_2["Membuat/Edit Berita"]
    UC2 -.-> |includes| UC2_3["Mengatur Status Publikasi"]
    
    UC3 -.-> |includes| UC3_1["Mengelola Album"]
    UC3 -.-> |includes| UC3_2["Upload Media"]
    
    UC4 -.-> |includes| UC4_1["Mengatur Status PPDB"]
    UC4 -.-> |includes| UC4_2["Mengatur Tanggal Penting"]
    UC4 -.-> |includes| UC4_3["Upload Brosur"]
    
    UC5 -.-> |includes| UC5_1["Mengelola Kategori FAQ"]
    UC5 -.-> |includes| UC5_2["Mengurutkan FAQ"]
    
    UC6 -.-> |includes| UC6_1["Mengatur Informasi Kepala Sekolah"]
    UC6 -.-> |includes| UC6_2["Mengatur Visi & Misi"]
    UC6 -.-> |includes| UC6_3["Mengatur Sejarah Sekolah"]
    
    UC7 -.-> |includes| UC7_1["Melihat Pesan Masuk"]
    UC7 -.-> |includes| UC7_2["Menandai Status Pesan"]
    
    UC11 -.-> |extends| UC11_1["Filter Berita per Kategori"]
    UC11 -.-> |extends| UC11_2["Mencari Berita"]
    
    UC12 -.-> |extends| UC12_1["Melihat Detail Album"]
    
    UC13 -.-> |extends| UC13_1["Download Brosur"]
    UC13 -.-> |extends| UC13_2["Mengakses Link Pendaftaran"]
    
    UC14 -.-> |extends| UC14_1["Filter FAQ per Kategori"]
    
    UC16 -.-> |includes| UC16_1["Mengisi Form Kontak"]
    UC16 -.-> |includes| UC16_2["Validasi Form"]
```

## Penjelasan Use Case Diagram

### Aktor
1. **Admin Sekolah** - Staf yang bertanggung jawab mengelola dan memperbarui konten website
2. **Pengunjung Website** - Pengguna yang mengakses website (calon siswa, orang tua, siswa aktif, alumni, dan masyarakat umum)

### Use Case Admin Sekolah
1. **Mengelola Konten Halaman Utama**
   - Mengatur Hero Section
   - Mengatur Featured Programs
   - Mengatur Testimonials
   - Mengatur Statistics

2. **Mengelola Berita & Pengumuman**
   - Mengelola Kategori Berita
   - Membuat/Edit Berita
   - Mengatur Status Publikasi

3. **Mengelola Galeri Foto & Video**
   - Mengelola Album
   - Upload Media

4. **Mengelola Informasi PPDB**
   - Mengatur Status PPDB
   - Mengatur Tanggal Penting
   - Upload Brosur

5. **Mengelola FAQ**
   - Mengelola Kategori FAQ
   - Mengurutkan FAQ

6. **Mengelola Profil Sekolah**
   - Mengatur Informasi Kepala Sekolah
   - Mengatur Visi & Misi
   - Mengatur Sejarah Sekolah

7. **Mengelola Pesan Kontak**
   - Melihat Pesan Masuk
   - Menandai Status Pesan

8. **Mengelola Program Keahlian**

9. **Mengelola Pengguna**

### Use Case Pengunjung Website
1. **Melihat Halaman Utama**
2. **Melihat Berita & Pengumuman**
   - Filter Berita per Kategori
   - Mencari Berita
3. **Melihat Galeri**
   - Melihat Detail Album
4. **Melihat Informasi PPDB**
   - Download Brosur
   - Mengakses Link Pendaftaran
5. **Melihat FAQ**
   - Filter FAQ per Kategori
6. **Melihat Profil Sekolah**
7. **Mengirim Pesan Kontak**
   - Mengisi Form Kontak
   - Validasi Form
8. **Melihat Program Keahlian**
