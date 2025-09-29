# Product Requirements Document (PRD): Website Profil Sekolah

**Nama Produk:** Website Dinamis Profil Sekolah  
**Versi Dokumen:** 1.1  
**Tanggal:** 29 Juni 2025  
**Stack Teknologi:** Laravel 12, Filament Admin Panel, Blade Template Engine, Tailwind CSS, MySQL/PostgreSQL

## 1. Pendahuluan

### 1.1. Latar Belakang & Tujuan
Proyek ini bertujuan membangun website profil sekolah yang modern, informatif, dan dinamis menggunakan teknologi terkini. Website akan menjadi gerbang informasi utama bagi calon siswa, orang tua, dan masyarakat umum. Pengelolaan konten dilakukan melalui Content Management System berbasis Filament yang memungkinkan staf sekolah non-teknis memperbarui informasi dengan mudah tanpa intervensi developer.

### 1.2. Target Pengguna
1. **Admin Sekolah:** Staf yang bertanggung jawab mengelola dan memperbarui konten website
2. **Calon Siswa & Orang Tua:** Audiens utama yang mencari informasi detail mengenai sekolah
3. **Siswa Aktif & Alumni:** Pengguna yang mencari berita terbaru dan informasi kegiatan
4. **Masyarakat Umum:** Pihak eksternal yang ingin mengetahui profil dan prestasi sekolah

### 1.3. Metrik Keberhasilan
- Kemudahan penggunaan CMS bagi admin sekolah
- Peningkatan jumlah pertanyaan melalui formulir kontak
- Peningkatan traffic ke halaman PPDB
- Waktu pembaruan konten yang lebih efisien

## 2. Spesifikasi Teknis

### 2.1. Stack Teknologi
- **Backend Framework:** Laravel 12
- **Admin Panel:** Filament v3.x
- **Frontend:** Blade Template Engine dengan Tailwind CSS
- **Database:** MySQL 8.0+ atau PostgreSQL 13+
- **Package Manager:** Composer untuk PHP, NPM untuk JavaScript

### 2.2. Arsitektur Aplikasi
- **Repository Pattern:** Implementasi untuk semua operasi database
- **Service Layer:** Logic bisnis terpisah dari controller
- **Resource Generation:** Menggunakan Artisan commands dan Filament commands
- **Code Organization:** Struktur folder yang mengikuti standar Laravel dan clean architecture

### 2.3. Command Terminal yang Digunakan

#### Laravel Commands:
```bash
php artisan make:model {ModelName} -mfsc
php artisan make:repository {RepositoryName}
php artisan make:service {ServiceName}
php artisan make:controller {ControllerName}
php artisan make:request {RequestName}
php artisan make:resource {ResourceName}
```

## 3. Design System & Konsistensi

### 3.1. Panduan Warna
- **Warna Utama:** 
  - Primary: `#1a56db` (Biru)
  - Secondary: `#1f2937` (Abu-abu gelap)
  - Accent: `#e53e3e` (Merah)
  - Success: `#10b981` (Hijau)
  - Warning: `#f59e0b` (Kuning)
  - Danger: `#ef4444` (Merah muda)
  - Light: `#f9fafb` (Abu-abu sangat muda)
  - Dark: `#111827` (Hitam)

### 3.2. Tipografi
- **Font Utama:** `Inter` (Sans-serif)
- **Font Sekunder:** `Poppins` (Untuk heading)
- **Ukuran Font:**
  - Judul H1: `2.5rem` (40px)
  - Judul H2: `2rem` (32px)
  - Judul H3: `1.75rem` (28px)
  - Teks: `1.25rem` (20px)
  - Teks Biasa: `1rem` (16px)
  - Teks Kecil: `0.875rem` (14px)

### 3.3. Spacing & Layout
- **Section Padding:** `py-12 md:py-20`
- **Container Padding:** `px-4 sm:px-6 lg:px-8`
- **Grid Gap:** `gap-6 md:gap-8`
- **Card Padding:** `p-6`
- **Button Padding:** `px-6 py-3`
- **Border Radius:** 
  - Default: `rounded-lg`
  - Large: `rounded-xl`
  - Full: `rounded-full`
- **Shadow:** `shadow-md` (default), `shadow-lg` (hover states)

### 3.4. Komponen UI
1. **Tombol**
   - Primary: `bg-blue-600 hover:bg-blue-700 text-white`
   - Secondary: `bg-gray-700 hover:bg-gray-800 text-white`
   - Outline: `border-2 border-blue-600 text-blue-600 hover:bg-blue-50`
   - Size:
     - Small: `px-4 py-2 text-sm`
     - Medium: `px-6 py-3`
     - Large: `px-8 py-4 text-lg`

2. **Kartu (Cards)**
   - Background: `bg-white`
   - Border: `border border-gray-200`
   - Shadow: `shadow-md hover:shadow-lg transition-shadow`
   - Padding: `p-6`
   - Radius: `rounded-xl`

3. **Form Input**
   - Base: `w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent`
   - Error State: `border-red-500 text-red-900 placeholder-red-300 focus:ring-red-500`
   - Label: `block text-sm font-medium text-gray-700 mb-1`

### 3.5. Responsivitas
- Gunakan pendekatan mobile-first
- Gunakan breakpoint Tailwind yang konsisten:
  - `sm`: 640px
  - `md`: 768px
  - `lg`: 1024px
  - `xl`: 1280px
  - `2xl`: 1536px

### 3.6. Transisi & Animasi
- Durasi Default: `300ms`
- Easing: `ease-in-out`
- Gunakan class Tailwind: `transition-all duration-300 ease-in-out`
- Hover effects untuk interaktifitas

### 3.7. Konsistensi Halaman
- Setiap halaman harus memiliki:
  - Padding yang konsisten di bagian atas dan bawah
  - Jarak yang konsisten antar section
  - Gaya heading yang konsisten
  - Warna dan gaya tombol yang konsisten
  - Tampilan kartu yang konsisten
  - Gaya form yang konsisten di seluruh aplikasi

#### Filament Commands:
```bash
php artisan make:filament-resource {ResourceName}
php artisan make:filament-page {PageName}
php artisan make:filament-widget {WidgetName}
php artisan make:filament-relation-manager {RelationManagerName}
```

## 3. User Stories

**Sebagai Admin Sekolah:**
- Dapat mengubah konten halaman utama melalui interface yang intuitif
- Dapat mengelola berita dan pengumuman dengan editor WYSIWYG
- Dapat mengelola galeri foto dan video dengan upload multiple files
- Dapat mengatur informasi PPDB secara dinamis
- Dapat mengelola FAQ dengan sistem drag-and-drop untuk pengurutan

**Sebagai Pengunjung Website:**
- Dapat mengakses informasi sekolah dengan loading yang cepat
- Dapat melihat tampilan yang responsif di berbagai perangkat
- Dapat mencari informasi dengan mudah melalui navigasi yang jelas
- Dapat menghubungi sekolah melalui formulir kontak yang terintegrasi

## 4. Rincian Fitur & Implementasi Teknis

### 4.1. Sistem Manajemen Konten (Filament)

**Implementasi:**
```bash
php artisan make:filament-user User
php artisan make:filament-resource Admin/UserResource
```

**Features:**
- Multi-level authentication dengan role-based access
- Dashboard dengan widget statistik real-time
- Audit log untuk tracking perubahan konten
- Bulk actions untuk operasi massal

### 4.2. Landing Page Management

**Models & Repository:**
```bash
php artisan make:model LandingPageSetting -mfsc
php artisan make:repository LandingPageRepository
php artisan make:service LandingPageService
```

**Filament Resource:**
```bash
php artisan make:filament-page Admin/LandingPageSettings
```

**Database Fields:**
- `hero_background` (string, nullable) - Path untuk gambar/video background
- `hero_title` (string) - Judul utama hero section
- `hero_subtitle` (text, nullable) - Subjudul hero section
- `hero_cta_text` (string, nullable) - Text untuk call-to-action button
- `hero_cta_link` (string, nullable) - Link untuk call-to-action button
- `announcement_section` (json) - Data announcements dalam format JSON
- `featured_programs` (json) - Array ID program yang ditampilkan
- `testimonials_section` (json) - Data testimonial dalam format JSON
- `statistics_section` (json) - Data statistik sekolah dalam format JSON

**Filament Form Fields:**
- `FileUpload::make('hero_background')` - Upload gambar/video background
- `TextInput::make('hero_title')->required()` - Input judul hero
- `Textarea::make('hero_subtitle')` - Input subjudul hero
- `TextInput::make('hero_cta_text')` - Input text CTA button
- `TextInput::make('hero_cta_link')->url()` - Input link CTA button
- `Repeater::make('announcement_section')` dengan fields:
  - `TextInput::make('title')->required()`
  - `RichEditor::make('content')`
  - `TextInput::make('link')->url()`
- `Select::make('featured_programs')->multiple()->relationship('programs', 'name')`
- `Repeater::make('testimonials_section')` dengan fields:
  - `FileUpload::make('photo')->image()`
  - `TextInput::make('name')->required()`
  - `TextInput::make('title')`
  - `Textarea::make('quote')->required()`
- `Repeater::make('statistics_section')` dengan fields:
  - `TextInput::make('number')->numeric()->required()`
  - `TextInput::make('label')->required()`

### 4.3. News Management System

**Models & Services:**
```bash
php artisan make:model News -mfsc
php artisan make:model NewsCategory -mfsc
php artisan make:repository NewsRepository
php artisan make:service NewsService
```

**Filament Resources:**
```bash
php artisan make:filament-resource Admin/NewsResource
php artisan make:filament-resource Admin/NewsCategoryResource
```

**News Model Fields:**
- `title` (string) - Judul berita
- `slug` (string, unique) - URL-friendly version dari title
- `featured_image` (string, nullable) - Path gambar utama berita
- `content` (longtext) - Konten berita lengkap
- `excerpt` (text, nullable) - Ringkasan berita
- `status` (enum: draft, published, archived) - Status publikasi
- `published_at` (datetime, nullable) - Tanggal publikasi
- `meta_title` (string, nullable) - SEO meta title
- `meta_description` (text, nullable) - SEO meta description
- `category_id` (foreignId) - Relasi ke kategori berita

**NewsCategory Model Fields:**
- `name` (string) - Nama kategori
- `slug` (string, unique) - URL-friendly version
- `description` (text, nullable) - Deskripsi kategori
- `color` (string, nullable) - Warna kategori untuk display

**Filament News Resource Fields:**
- `TextInput::make('title')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state)))`
- `TextInput::make('slug')->required()->unique(ignoreRecord: true)`
- `FileUpload::make('featured_image')->image()->directory('news')`
- `RichEditor::make('content')->required()->columnSpanFull()`
- `Textarea::make('excerpt')->rows(3)`
- `Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])->default('draft')`
- `DateTimePicker::make('published_at')`
- `Select::make('category_id')->relationship('category', 'name')->required()`
- `TextInput::make('meta_title')->maxLength(60)`
- `Textarea::make('meta_description')->maxLength(160)->rows(3)`

**Filament NewsCategory Resource Fields:**
- `TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state)))`
- `TextInput::make('slug')->required()->unique(ignoreRecord: true)`
- `Textarea::make('description')->rows(3)`
- `ColorPicker::make('color')`

### 4.4. School Profile Management

**Implementation:**
```bash
php artisan make:model SchoolProfile -mfsc
php artisan make:repository SchoolProfileRepository
php artisan make:service SchoolProfileService
php artisan make:filament-page Admin/SchoolProfileSettings
```

**Database Fields:**
- `headmaster_photo` (string, nullable) - Path foto kepala sekolah
- `headmaster_name` (string) - Nama kepala sekolah
- `headmaster_welcome_message` (longtext) - Sambutan kepala sekolah
- `school_history` (longtext) - Sejarah sekolah
- `vision` (text) - Visi sekolah
- `mission` (longtext) - Misi sekolah
- `organization_structure_image` (string, nullable) - Path gambar struktur organisasi
- `school_address` (text) - Alamat lengkap sekolah
- `school_phone` (string, nullable) - Nomor telepon sekolah
- `school_email` (string, nullable) - Email sekolah
- `established_year` (year, nullable) - Tahun berdiri sekolah
- `accreditation` (string, nullable) - Status akreditasi

**Filament Form Fields:**
- `FileUpload::make('headmaster_photo')->image()->directory('profile')`
- `TextInput::make('headmaster_name')->required()`
- `RichEditor::make('headmaster_welcome_message')->required()->columnSpanFull()`
- `RichEditor::make('school_history')->required()->columnSpanFull()`
- `Textarea::make('vision')->required()->rows(4)`
- `RichEditor::make('mission')->required()->columnSpanFull()`
- `FileUpload::make('organization_structure_image')->image()->directory('profile')`
- `Textarea::make('school_address')->required()->rows(3)`
- `TextInput::make('school_phone')->tel()`
- `TextInput::make('school_email')->email()`
- `TextInput::make('established_year')->numeric()->minValue(1900)->maxValue(date('Y'))`
- `Select::make('accreditation')->options(['A' => 'A', 'B' => 'B', 'C' => 'C'])`

### 4.5. FAQ Management

**Implementation:**
```bash
php artisan make:model Faq -mfsc
php artisan make:repository FaqRepository
php artisan make:service FaqService
php artisan make:filament-resource Admin/FaqResource
```

**Database Fields:**
- `question` (text) - Pertanyaan FAQ
- `answer` (longtext) - Jawaban FAQ
- `category` (string, nullable) - Kategori FAQ (Umum, PPDB, Akademik, dll)
- `sort_order` (integer, default: 0) - Urutan tampilan FAQ
- `is_active` (boolean, default: true) - Status aktif FAQ

**Filament Resource Fields:**
- `TextInput::make('question')->required()->columnSpanFull()`
- `RichEditor::make('answer')->required()->columnSpanFull()`
- `Select::make('category')->options(['umum' => 'Umum', 'ppdb' => 'PPDB', 'akademik' => 'Akademik', 'fasilitas' => 'Fasilitas', 'ekstrakurikuler' => 'Ekstrakurikuler'])`
- `TextInput::make('sort_order')->numeric()->default(0)`
- `Toggle::make('is_active')->default(true)`

**Filament Resource Features:**
- `Sortable` untuk drag-and-drop ordering
- `BulkAction` untuk enable/disable multiple FAQs
- `Filter` berdasarkan kategori dan status

### 4.6. Contact & Message Management

**Models & Services:**
```bash
php artisan make:model ContactSetting -mfsc
php artisan make:model ContactMessage -mfsc
php artisan make:repository ContactRepository
php artisan make:service ContactService
```

**Filament Implementation:**
```bash
php artisan make:filament-page Admin/ContactSettings
php artisan make:filament-resource Admin/ContactMessageResource
```

**ContactSetting Model Fields:**
- `address` (text) - Alamat lengkap sekolah
- `phone_numbers` (json) - Array nomor telepon
- `emails` (json) - Array alamat email
- `maps_embed` (text, nullable) - Kode embed Google Maps
- `office_hours` (json, nullable) - Jam operasional kantor
- `social_media` (json, nullable) - Link media sosial

**ContactMessage Model Fields:**
- `name` (string) - Nama pengirim
- `email` (string) - Email pengirim
- `phone` (string, nullable) - Nomor telepon pengirim
- `subject` (string) - Subjek pesan
- `message` (longtext) - Isi pesan
- `status` (enum: new, read, replied, archived) - Status pesan
- `ip_address` (string, nullable) - IP address pengirim
- `user_agent` (text, nullable) - User agent browser
- `replied_at` (datetime, nullable) - Tanggal balasan
- `replied_by` (foreignId, nullable) - ID admin yang membalas

**Filament ContactSetting Fields:**
- `Textarea::make('address')->required()->rows(3)`
- `Repeater::make('phone_numbers')->schema([TextInput::make('number')->tel()->required(), TextInput::make('label')])`
- `Repeater::make('emails')->schema([TextInput::make('email')->email()->required(), TextInput::make('label')])`
- `Textarea::make('maps_embed')->rows(5)->hint('Paste Google Maps embed code')`
- `Repeater::make('office_hours')->schema([Select::make('day')->options(['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu']), TextInput::make('open_time')->time(), TextInput::make('close_time')->time()])`
- `Repeater::make('social_media')->schema([TextInput::make('platform'), TextInput::make('url')->url(), TextInput::make('icon')])`

**Filament ContactMessage Resource Fields:**
- `TextInput::make('name')->disabled()`
- `TextInput::make('email')->disabled()`
- `TextInput::make('phone')->disabled()`
- `TextInput::make('subject')->disabled()`
- `Textarea::make('message')->disabled()->rows(5)`
- `Select::make('status')->options(['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'])`
- `DateTimePicker::make('created_at')->disabled()`

### 4.7. PPDB Management

**Implementation:**
```bash
php artisan make:model PpdbSetting -mfsc
php artisan make:repository PpdbRepository
php artisan make:service PpdbService
php artisan make:filament-page Admin/PpdbSettings
```

**Database Fields:**
- `ppdb_title` (string) - Judul PPDB (contoh: "PPDB 2026")
- `status` (enum: coming_soon, open, closed) - Status PPDB
- `important_dates` (json) - Data tanggal penting dalam format JSON
- `registration_flow` (longtext) - Alur pendaftaran
- `terms_and_conditions` (longtext) - Syarat dan ketentuan
- `fee_details` (json) - Detail biaya pendaftaran
- `brochure_file` (string, nullable) - Path file brosur
- `registration_link` (string, nullable) - Link eksternal untuk pendaftaran
- `contact_person` (json, nullable) - Data kontak narahubung
- `required_documents` (json, nullable) - Daftar dokumen yang diperlukan
- `announcement` (longtext, nullable) - Pengumuman khusus PPDB

**Filament Form Fields:**
- `TextInput::make('ppdb_title')->required()->placeholder('PPDB 2026')`
- `Select::make('status')->options(['coming_soon' => 'Segera Dibuka', 'open' => 'Dibuka', 'closed' => 'Ditutup'])->required()`
- `Repeater::make('important_dates')->schema([TextInput::make('activity_name')->required(), DatePicker::make('start_date')->required(), DatePicker::make('end_date'), TextInput::make('description')])->columnSpanFull()`
- `RichEditor::make('registration_flow')->required()->columnSpanFull()`
- `RichEditor::make('terms_and_conditions')->required()->columnSpanFull()`
- `Repeater::make('fee_details')->schema([TextInput::make('description')->required(), TextInput::make('amount')->numeric()->prefix('Rp ')])`
- `FileUpload::make('brochure_file')->acceptedFileTypes(['application/pdf'])->directory('ppdb')`
- `TextInput::make('registration_link')->url()`
- `Repeater::make('contact_person')->schema([TextInput::make('name')->required(), TextInput::make('phone')->tel(), TextInput::make('email')->email(), TextInput::make('position')])`
- `Repeater::make('required_documents')->schema([TextInput::make('document_name')->required(), Textarea::make('description'), Toggle::make('is_required')->default(true)])`
- `RichEditor::make('announcement')->columnSpanFull()`

### 4.8. Program Management

**Models & Services:**
```bash
php artisan make:model Program -mfsc
php artisan make:repository ProgramRepository
php artisan make:service ProgramService
php artisan make:filament-resource Admin/ProgramResource
```

**Database Fields:**
- `name` (string) - Nama program keahlian
- `slug` (string, unique) - URL-friendly version
- `main_image` (string, nullable) - Path gambar utama program
- `description` (longtext) - Deskripsi program
- `career_prospects` (longtext) - Prospek karir lulusan
- `duration` (string, nullable) - Durasi program (contoh: "3 Tahun")
- `competencies` (json, nullable) - Kompetensi yang diajarkan
- `facilities` (json, nullable) - Fasilitas yang tersedia
- `gallery` (json, nullable) - Galeri foto program
- `curriculum_file` (string, nullable) - File kurikulum PDF
- `is_featured` (boolean, default: false) - Program unggulan
- `is_active` (boolean, default: true) - Status aktif program
- `sort_order` (integer, default: 0) - Urutan tampilan
- `meta_title` (string, nullable) - SEO meta title
- `meta_description` (text, nullable) - SEO meta description

**Filament Resource Fields:**
- `TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state)))`
- `TextInput::make('slug')->required()->unique(ignoreRecord: true)`
- `FileUpload::make('main_image')->image()->directory('programs')`
- `RichEditor::make('description')->required()->columnSpanFull()`
- `RichEditor::make('career_prospects')->required()->columnSpanFull()`
- `TextInput::make('duration')`
- `Repeater::make('competencies')->schema([TextInput::make('competency')->required()])`
- `Repeater::make('facilities')->schema([TextInput::make('facility')->required(), Textarea::make('description')])`
- `FileUpload::make('gallery')->multiple()->image()->directory('programs/gallery')`
- `FileUpload::make('curriculum_file')->acceptedFileTypes(['application/pdf'])->directory('programs/curriculum')`
- `Toggle::make('is_featured')`
- `Toggle::make('is_active')->default(true)`
- `TextInput::make('sort_order')->numeric()->default(0)`
- `TextInput::make('meta_title')->maxLength(60)`
- `Textarea::make('meta_description')->maxLength(160)->rows(3)`

### 4.9. Gallery Management

**Implementation:**
```bash
php artisan make:model Album -mfsc
php artisan make:model AlbumMedia -mfsc
php artisan make:repository GalleryRepository
php artisan make:service GalleryService
```

**Filament Resources:**
```bash
php artisan make:filament-resource Admin/AlbumResource
php artisan make:filament-relation-manager AlbumMediaRelationManager
```

**Album Model Fields:**
- `name` (string) - Nama album
- `slug` (string, unique) - URL-friendly version
- `description` (text, nullable) - Deskripsi album
- `cover_image` (string, nullable) - Path gambar cover album
- `event_date` (date, nullable) - Tanggal event/kegiatan
- `location` (string, nullable) - Lokasi kegiatan
- `is_featured` (boolean, default: false) - Album unggulan
- `is_active` (boolean, default: true) - Status aktif album
- `sort_order` (integer, default: 0) - Urutan tampilan

**AlbumMedia Model Fields:**
- `album_id` (foreignId) - Relasi ke album
- `file_path` (string) - Path file media
- `file_type` (enum: image, video) - Jenis file
- `file_size` (integer, nullable) - Ukuran file dalam bytes
- `caption` (text, nullable) - Caption untuk media
- `alt_text` (string, nullable) - Alt text untuk SEO
- `sort_order` (integer, default: 0) - Urutan dalam album
- `is_active` (boolean, default: true) - Status aktif media

**Filament Album Resource Fields:**
- `TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state)))`
- `TextInput::make('slug')->required()->unique(ignoreRecord: true)`
- `Textarea::make('description')->rows(3)`
- `FileUpload::make('cover_image')->image()->directory('albums/covers')`
- `DatePicker::make('event_date')`
- `TextInput::make('location')`
- `Toggle::make('is_featured')`
- `Toggle::make('is_active')->default(true)`
- `TextInput::make('sort_order')->numeric()->default(0)`

**Filament AlbumMedia Relation Manager Fields:**
- `FileUpload::make('file_path')->acceptedFileTypes(['image/*', 'video/*'])->directory('albums/media')`
- `Select::make('file_type')->options(['image' => 'Image', 'video' => 'Video'])->required()`
- `Textarea::make('caption')->rows(2)`
- `TextInput::make('alt_text')`
- `TextInput::make('sort_order')->numeric()->default(0)`
- `Toggle::make('is_active')->default(true)`

**Media Management Features:**
- Integration dengan Spatie Media Library untuk advanced media handling
- Automatic thumbnail generation untuk video
- Image compression dan optimization
- Bulk upload dengan drag-and-drop interface

## 5. Frontend Implementation (Blade + Tailwind)

### 5.1. Layout Structure
```
resources/views/
├── layouts/
│   ├── app.blade.php
│   ├── guest.blade.php
│   └── components/
├── pages/
│   ├── home.blade.php
│   ├── about.blade.php
│   ├── programs/
│   ├── news/
│   ├── gallery/
│   ├── ppdb.blade.php
│   ├── faq.blade.php
│   └── contact.blade.php
└── components/
    ├── navigation.blade.php
    ├── hero-section.blade.php
    ├── news-card.blade.php
    └── footer.blade.php
```

### 5.2. Tailwind CSS Configuration
- Custom color palette sesuai branding sekolah
- Responsive breakpoints optimization
- Custom components untuk reusable elements
- Dark mode support (optional)

### 5.3. Performance Optimization
- Lazy loading untuk images dan videos
- Critical CSS inline untuk above-the-fold content
- Asset bundling dengan Vite
- Image optimization dengan WebP format

## 6. Repository Pattern Implementation

### 6.1. Base Repository
```php
// app/Repositories/BaseRepository.php
interface BaseRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
```

### 6.2. Service Layer Structure
```php
// app/Services/BaseService.php
abstract class BaseService
{
    protected $repository;
    
    public function __construct($repository)
    {
        $this->repository = $repository;
    }
}
```

## 7. Persyaratan Non-Fungsional

### 7.1. Performance
- Page load time < 3 detik
- Image optimization otomatis saat upload
- Database query optimization dengan eager loading
- Caching strategy untuk static content

### 7.2. Security
- CSRF protection pada semua forms
- XSS protection dengan proper escaping
- SQL Injection prevention dengan Eloquent ORM
- Rate limiting untuk API endpoints
- Secure file upload dengan validation

### 7.3. SEO Optimization
- Meta tags management untuk setiap halaman
- Structured data implementation
- XML sitemap generation
- Open Graph tags untuk social media sharing

### 7.4. Responsive Design
- Mobile-first approach dengan Tailwind CSS
- Touch-friendly interface untuk mobile users
- Cross-browser compatibility testing
- Progressive Web App features (optional)

## 8. Development Workflow

### 8.1. Environment Setup
```bash
composer create-project laravel/laravel school-website
cd school-website
composer require filament/filament
php artisan filament:install --panels
```

### 8.2. Database Setup
```bash
php artisan make:migration create_all_tables
php artisan migrate
php artisan db:seed
```

### 8.3. Asset Compilation
```bash
npm install
npm run dev    # for development
npm run build  # for production
```

## 9. Testing Strategy

### 9.1. Automated Testing
```bash
php artisan make:test NewsTest
php artisan make:test --unit NewsServiceTest
```

### 9.2. Testing Coverage
- Unit tests untuk service layer
- Feature tests untuk controller endpoints
- Browser tests untuk user interactions
- API tests untuk form submissions

## 10. Deployment Requirements

### 10.1. Server Requirements
- PHP 8.2+
- MySQL 8.0+ atau PostgreSQL 13+
- Nginx atau Apache dengan mod_rewrite
- SSL certificate untuk HTTPS
- Backup strategy untuk database dan files

### 10.2. Performance Monitoring
- Application performance monitoring
- Error tracking dan logging
- Database query analysis
- User analytics integration

## 11. Maintenance & Updates

### 11.1. Content Management Training
- User manual untuk admin panel
- Video tutorial untuk common tasks
- Regular training sessions untuk staff

### 11.2. Technical Maintenance
- Regular security updates
- Database optimization
- Performance monitoring
- Backup verification

## 12. Hal-hal di Luar Cakupan

- Implementasi Chat Bot
- Portal login siswa/guru
- Sistem pembayaran online
- Sistem e-learning/LMS
- Integration dengan sistem akademik existing
- Mobile application development

## References
-https://alizzah-batu.sch.id/
-https://www.smandakebumen.sch.id/
-https://www.smkn1-cmi.sch.id/
-https://www.man2samarinda.sch.id/
-https://smam1gresik.sch.id/
-https://www.smanegeri1lebakwangi.sch.id/
-https://smknegeri1ambon.sch.id/
-https://smkn4smd.sch.id/