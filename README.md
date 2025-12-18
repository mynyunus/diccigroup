# Dicci Group Sdn Bhd - Corporate Website

Website korporat untuk Dicci Group Sdn Bhd, syarikat Malaysia yang mengkhususkan dalam produk kesihatan berasaskan Timur Tengah.

## 📋 Tentang Projek

Dicci Group merupakan syarikat Malaysia yang telah diasaskan oleh Zaid Ameer pada tahun 2019. Website ini dibina untuk mempromosikan produk kesihatan berasaskan Timur Tengah seperti Jus Arabic Gold, Arabic Gold Massage, Kurma Mariami dan banyak lagi.

## ✨ Ciri-Ciri Utama

### Frontend
- ✅ **Responsive Design** - Mobile, tablet & desktop friendly
- ✅ **Modern UI/UX** - Design yang menarik dengan Tailwind CSS
- ✅ **Loading Screen** - Animated loading screen dengan progress bar
- ✅ **Smooth Animations** - Scroll animations dan hover effects
- ✅ **SEO Optimized** - Meta tags, structured data ready

### Pages
- 🏠 **Homepage** - Hero section, stats, featured content
- 📖 **About Us** - Tentang syarikat dan sejarah
- 🛍️ **Services** - Produk & perkhidmatan anak syarikat
- 👥 **Team** - Pasukan dan ahli kumpulan
- 💼 **Career** - Peluang kerjaya
- 📰 **News/Blog** - Berita dan kemas kini
- 📞 **Contact** - Contact form dengan file upload & reCAPTCHA
- 🏢 **Subsidiary Pages** - Detail pages untuk setiap anak syarikat
- 🛒 **Product Pages** - Sales pages untuk setiap produk

### Admin Panel (Filament)
- 🔐 **Admin Login** - Secure admin authentication
- 📧 **Contact Messages** - Manage customer messages dengan attachment support
- 📰 **News Management** - Create, edit, delete news articles
- 🛍️ **Product Management** - Manage products dengan images
- 🏢 **Subsidiary Management** - Manage subsidiary services
- 👥 **Team Management** - Manage team members

### Security & Features
- 🛡️ **reCAPTCHA v2** - Anti-spam protection untuk contact form
- 📎 **File Upload** - Support untuk attachments (images, PDFs)
- ⏰ **Malaysia Timezone** - Semua dates menggunakan Asia/Kuala_Lumpur
- ✅ **Auto-read Messages** - Messages auto-mark sebagai read bila admin buka

## 🛠️ Tech Stack

### Backend
- **Laravel 12** - PHP Framework
- **Filament 3** - Admin Panel
- **SQLite** - Database (boleh tukar ke MySQL/PostgreSQL)

### Frontend
- **Tailwind CSS 4** - Utility-first CSS framework
- **Vite** - Build tool
- **Vanilla JavaScript** - No framework dependencies
- **Blade Templates** - Laravel templating engine

### Key Packages
- `filament/filament` - Admin panel
- `laravel/framework` - Core framework

## 🚀 Installation

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & npm
- SQLite (atau MySQL/PostgreSQL)

### Setup Steps

1. **Clone repository**
   ```bash
   git clone <repository-url>
   cd diccigroup
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database** (dalam `.env`)
   ```env
   DB_CONNECTION=sqlite
   # atau
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=diccigroup
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed database** (optional)
   ```bash
   php artisan db:seed
   ```

7. **Install Node dependencies**
   ```bash
   npm install
   ```

8. **Build assets**
   ```bash
   npm run build
   ```

9. **Create storage link**
   ```bash
   php artisan storage:link
   ```

10. **Run development server**
    ```bash
    php artisan serve
    ```

11. **Access website**
    - Website: `http://127.0.0.1:8000`
    - Admin Panel: `http://127.0.0.1:8000/admin`

## 🔐 Admin Panel Access

**URL**: `http://127.0.0.1:8000/admin`

**Default Credentials**:
- Email: `admin@diccigroup.local`
- Password: `password`

> ⚠️ **Penting**: Tukar password selepas first login untuk production!

## ⚙️ Configuration

### reCAPTCHA Setup

Untuk mengaktifkan reCAPTCHA pada contact form:

1. Dapatkan API keys dari [Google reCAPTCHA](https://www.google.com/recaptcha/admin/create)
2. Tambah dalam `.env`:
   ```env
   RECAPTCHA_SITE_KEY=your_site_key_here
   RECAPTCHA_SECRET_KEY=your_secret_key_here
   ```
3. Clear cache:
   ```bash
   php artisan config:clear
   ```

> 📝 **Note**: Jika keys tidak ditetapkan, reCAPTCHA tidak akan muncul (untuk development)

### Timezone

Timezone telah ditetapkan kepada **Asia/Kuala_Lumpur** dalam `config/app.php`.

## 📁 Project Structure

```
diccigroup/
├── app/
│   ├── Filament/Resources/    # Admin panel resources
│   ├── Http/Controllers/      # Controllers
│   └── Models/                 # Eloquent models
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── public/
│   ├── img/                    # Images
│   └── storage/                # Uploaded files
├── resources/
│   ├── css/                    # Styles
│   ├── js/                     # JavaScript
│   └── views/                  # Blade templates
└── routes/
    └── web.php                 # Web routes
```

## 📄 Pages & Routes

| Route | URL | Description |
|-------|-----|-------------|
| Home | `/` | Laman utama |
| About | `/about` | Tentang kami |
| Services | `/services` | Produk & perkhidmatan |
| Team | `/team` | Pasukan kami |
| Career | `/career` | Peluang kerjaya |
| News | `/news` | Senarai berita |
| News Detail | `/news/{slug}` | Detail berita |
| Contact | `/contact` | Hubungi kami |
| Subsidiaries | `/subsidiari/{name}` | Detail anak syarikat |
| Products | `/produk/{name}` | Detail produk |

## 🔗 Social Media Links

- **Facebook**: [https://www.facebook.com/diccihqofficial](https://www.facebook.com/diccihqofficial)
- **Instagram**: [https://www.instagram.com/diccihq/](https://www.instagram.com/diccihq/)
- **TikTok**: [https://www.tiktok.com/@arabicgoldhq](https://www.tiktok.com/@arabicgoldhq)

## 📚 Documentation

Untuk dokumentasi lengkap tentang admin panel, sila rujuk [ADMIN_DOCS.md](./ADMIN_DOCS.md)

## 🎨 Design System

### Colors
- **Primary**: `#0A3D45` (Dark Teal)
- **Primary Dark**: `#072a30`
- **Accent**: `#D6B467` (Gold)
- **Text**: `#1e293b` (Slate)

### Typography
- **Font**: Inter (Google Fonts)
- **Arabic Fonts**: Cairo, Amiri (untuk loading screen)

## 🛠️ Development

### Build Assets
```bash
npm run build
```

### Watch Assets (Development)
```bash
npm run dev
```

### Run Tests
```bash
php artisan test
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📝 License

Proprietary - Dicci Group Sdn Bhd

## 👨‍💻 Developer

Developed by [Yunus Najahuddin](https://www.facebook.com/yunusnajahuddin)

---

**Dicci Group Sdn Bhd**  
201901040762 (1350092-M)  
No.15, Tingkat Atas, Jalan Keladan Indah 1/2,  
Taman Keladan Indah, 28000 Temerloh, Malaysia

© 2024 Dicci Group Sdn Bhd. Hak cipta terpelihara.
