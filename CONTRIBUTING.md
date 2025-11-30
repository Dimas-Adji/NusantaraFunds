# 🤝 Berkontribusi ke NusantaraFunds

Terima kasih atas minat Anda untuk berkontribusi ke **NusantaraFunds**! Dokumen ini memberikan panduan dan informasi untuk para kontributor.

## 📋 Daftar Isi

- [🎯 Cara Berkontribusi](#-cara-berkontribusi)
- [🛠️ Setup Pengembangan](#️-setup-pengembangan)
- [📝 Standar Kode](#-standar-kode)
- [🧪 Panduan Testing](#-panduan-testing)
- [📦 Proses Pull Request](#-proses-pull-request)
- [🐛 Laporan Bug](#-laporan-bug)
- [💡 Permintaan Fitur](#-permintaan-fitur)
- [📖 Dokumentasi](#-dokumentasi)
- [🏷️ Proses Rilis](#️-proses-rilis)

---

## 🎯 Cara Berkontribusi

### 🚀 **Cara Berkontribusi**

1. **🐛 Laporkan Bug** - Bantu kami identifikasi dan perbaiki masalah
2. **💡 Sarankan Fitur** - Bagikan ide untuk peningkatan
3. **📝 Perbaiki Dokumentasi** - Buat proyek lebih mudah dipahami
4. **🧪 Tulis Tes** - Bantu tingkatkan kualitas dan keandalan kode
5. **💻 Kirim Kode** - Perbaiki bug atau implementasikan fitur baru
6. **🎨 Desain & UI** - Tingkatkan pengalaman pengguna dan antarmuka
7. **🌐 Terjemahan** - Bantu dengan lokalisasi
8. **📢 Promosikan** - Bagikan proyek ke orang lain

### 👥 **Siapa yang Bisa Berkontribusi**

- **Pengembang** - Frontend, backend, full-stack
- **Desainer** - UI/UX, grafik, branding
- **Tester** - Quality assurance dan bug hunting
- **Penulis** - Dokumentasi, tutorial, blog post
- **Penerjemah** - Lokalisasi dan internasionalisasi
- **Pengguna** - Feedback, saran, laporan bug

---

## 🛠️ Setup Pengembangan

### 📋 **Prasyarat**

- **PHP 8.3+** dengan ekstensi yang dibutuhkan
- **MySQL 8.0+** atau **MariaDB 10.3+**
- **Composer 2.0+**
- **Node.js 16+** dan **npm**
- **Git** untuk version control
- **VS Code** (direkomendasikan) dengan ekstensi Laravel

### 🚀 **Quick Setup**

```bash
# 1. Fork repository
# Klik "Fork" di GitHub, lalu clone fork Anda

# 2. Clone fork Anda
git clone https://github.com/YOUR_USERNAME/NusantaraFunds.git
cd NusantaraFunds

# 3. Tambahkan remote upstream
git remote add upstream https://github.com/Dimas-Adji/NusantaraFunds.git

# 4. Install dependencies
composer install
npm install

# 5. Setup environment
cp .env.example .env
php artisan key:generate

# 6. Konfigurasi database
# Edit .env dengan kredensial database Anda

# 7. Setup database
php artisan migrate
php artisan db:seed

# 8. Link storage dan compile assets
php artisan storage:link
npm run build

# 9. Start development server
php artisan serve
```

---

## 📝 Standar Kode

### 🐘 **Standar PHP**

Ikuti **PSR-12** coding standards:

```php
<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BahanBakuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $bahanList = BahanBaku::orderBy('nama_bahan')
                            ->paginate(30);

        return view('manajer.bahan-baku.index', compact('bahanList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|numeric|min:0',
        ]);

        BahanBaku::create($validated);

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan');
    }
}
```

### 📝 **Konvensi Penamaan**

| Tipe | Konvensi | Contoh |
|------|------------|---------|
| **Classes** | PascalCase | `BahanBakuController`, `StockValidator` |
| **Methods** | camelCase | `getStockByDate()`, `calculateProfit()` |
| **Variables** | camelCase | `$bahanList`, `totalRevenue` |
| **Constants** | UPPER_SNAKE_CASE | `MAX_STOCK_LIMIT`, `DEFAULT_PAGE_SIZE` |
| **Database Tables** | snake_case | `bahan_baku`, `stok_harian` |
| **Database Columns** | snake_case | `nama_bahan`, `tanggal_transaksi` |
| **Routes** | kebab-case | `/stok-harian`, `/profit-sharing` |
| **Views** | kebab-case | `stok-harian.index`, `profit-sharing.create` |

---

## 🧪 Panduan Testing

### 📋 **Struktur Tes**

```php
<?php

namespace Tests\Feature\Manajer\BahanBaku;

use App\Models\BahanBaku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BahanBakuTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->manager = User::factory()->create([
            'role' => 'manager'
        ]);
    }

    /** @test */
    public function manager_bisa_melihat_daftar_bahan_baku()
    {
        $bahan = BahanBaku::factory()->create();

        $response = $this
            ->actingAs($this->manager)
            ->get(route('manajer.bahan-baku.index'));

        $response->assertOk();
        $response->assertSee($bahan->nama_bahan);
    }

    /** @test */
    public function manager_bisa_membuat_bahan_baku_baru()
    {
        $data = [
            'nama_bahan' => 'Bawang Merah',
            'satuan' => 'kg',
            'stok' => 10.5,
        ];

        $response = $this
            ->actingAs($this->manager)
            ->post(route('manajer.bahan-baku.store'), $data);

        $response->assertRedirect(route('manajer.bahan-baku.index'));
        $this->assertDatabaseHas('bahan_baku', $data);
    }
}
```

### 🧪 **Menjalankan Tes**

```bash
# Jalankan semua tes
php artisan test

# Jalankan file tes spesifik
php artisan test tests/Feature/Manajer/BahanBaku/BahanBakuTest.php

# Jalankan dengan coverage
php artisan test --coverage

# Jalankan method tes spesifik
php artisan test --filter test_manager_bisa_melihat_daftar_bahan_baku
```

---

## 📦 Proses Pull Request

### 🔄 **Sebelum Submit**

1. **🌿 Buat Branch**
   ```bash
   git checkout -b feature/amazing-feature
   # atau
   git checkout -b fix/critical-bug
   ```

2. **🧪 Tulis Tes**
   - Tambahkan tes untuk fungsionalitas baru
   - Pastikan semua tes lulus
   - Pertahankan atau tingkatkan code coverage

3. **📝 Update Dokumentasi**
   - Update README.md jika diperlukan
   - Tambahkan komentar kode inline
   - Update CHANGELOG.md

4. **🔧 Kualitas Kode**
   - Jalankan `php artisan test`
   - Periksa gaya kode dengan `php-cs-fixer`
   - Pastikan tidak ada vulnerability keamanan

### 📤 **Submit PR**

1. **🔄 Sync dengan Upstream**
   ```bash
   git fetch upstream
   git rebase upstream/main
   ```

2. **📤 Push ke Fork**
   ```bash
   git push origin feature/amazing-feature
   ```

3. **📝 Buat Pull Request**
   - Gunakan judul yang deskriptif
   - Isi template PR lengkap
   - Link issue terkait
   - Tambahkan screenshot untuk perubahan UI

### 📋 **Template PR**

```markdown
## 📝 Deskripsi
Deskripsi singkat perubahan dan motivasi.

## 🎯 Tipe Perubahan
- [ ] 🐛 Perbaikan bug
- [ ] ✨ Fitur baru
- [ ] 💄 Peningkatan UI/UX
- [ ] 📝 Update dokumentasi
- [ ] 🔧 Refactoring
- [ ] ⚡ Peningkatan performa

## 🧪 Testing
- [ ] Semua tes lulus
- [ ] Tes baru ditambahkan
- [ ] Testing manual selesai

## 📸 Screenshots (jika applicable)
Tambahkan screenshot untuk perubahan UI.

## 📋 Checklist
- [ ] Kode mengikuti standar proyek
- [ ] Self-review selesai
- [ ] Dokumentasi diupdate
- [ ] Tidak ada breaking changes
- [ ] Tes ditambahkan/diupdate
- [ ] CHANGELOG.md diupdate
```

---

## 🐛 Laporan Bug

### 📝 **Template Laporan Bug**

```markdown
## 🐛 Deskripsi Bug
Deskripsi yang jelas dan ringkas tentang bug.

## 🔄 Langkah Reproduksi
1. Pergi ke '...'
2. Klik pada '....'
3. Scroll ke '....'
4. Lihat error

## 🎯 Perilaku yang Diharapkan
Apa yang Anda harapkan terjadi.

## 📱 Perilaku Aktual
Apa yang sebenarnya terjadi.

## 📸 Screenshots
Tambahkan screenshot untuk membantu menjelaskan masalah.

## 🌍 Environment
- **OS**: [e.g. Windows 10, macOS 12.0]
- **Browser**: [e.g. Chrome 96, Firefox 95]
- **PHP Version**: [e.g. 8.3.0]
- **Laravel Version**: [e.g. 9.x]
- **Database**: [e.g. MySQL 8.0]

## 📋 Konteks Tambahan
Tambahkan konteks lain tentang masalah ini.
```

---

## 💡 Permintaan Fitur

### 📝 **Template Permintaan Fitur**

```markdown
## 🎯 Deskripsi Fitur
Deskripsi yang jelas dan ringkas tentang fitur.

## 🤔 Motivasi
Mengapa fitur ini dibutuhkan? Masalah apa yang diselesaikan?

## 💡 Solusi yang Diusulkan
Deskripsi detail dari solusi yang diusulkan.

## 🎨 Mockups UI/UX
Tambahkan wireframes atau mockups jika applicable.

## 🔄 Alternatif yang Dipertimbangkan
Pendekatan lain apa yang Anda pertimbangkan?

## 📋 Konteks Tambahan
Tambahkan konteks lain tentang fitur ini.
```

---

## 📖 Dokumentasi

### 📝 **Jenis Dokumentasi**

1. **📋 README.md** - Overview proyek dan quick start
2. **📚 Dokumentasi API** - Deskripsi endpoint
3. **📖 Panduan Pengguna** - Instruksi cara penggunaan
4. **🔧 Panduan Pengembang** - Dokumentasi teknis
5. **📊 Dokumentasi Arsitektur** - Desain sistem
6. **🔄 Panduan Deployment** - Setup produksi

### 📝 **Pedoman Penulisan**

- **🎯 Jelas dan Ringkas** - Gunakan bahasa sederhana
- **📸 Bantuan Visual** - Tambahkan screenshot dan diagram
- **🔄 Tetap Update** - Update docs dengan perubahan kode
- **📋 Contoh** - Sediakan contoh kode
- **🔗 Link** - Cross-reference topik terkait

---

## 🏷️ Proses Rilis

### 📋 **Checklist Pra-Rilis**

1. **🧪 Testing**
   - [ ] Semua tes lulus
   - [ ] Testing manual selesai
   - [ ] Testing performa selesai

2. **📝 Dokumentasi**
   - [ ] README.md diupdate
   - [ ] CHANGELOG.md diupdate
   - [ ] Dokumentasi API diupdate

3. **🔧 Kualitas Kode**
   - [ ] Review kode selesai
   - [ ] Audit keamanan lulus
   - [ ] Performa dioptimasi

### 🚀 **Langkah Rilis**

```bash
# 1. Update versi
# Update composer.json dan file versi lainnya

# 2. Update changelog
# Tambahkan entri baru ke CHANGELOG.md

# 3. Commit perubahan
git add .
git commit -m "chore: prepare for v1.0.0 release"

# 4. Buat tag
git tag v1.0.0

# 5. Push ke main
git push origin main
git push origin v1.0.0

# 6. Buat GitHub release
# Pergi ke halaman GitHub releases dan buat release dengan notes
```

---

## 🤝 Pedoman Komunitas

### 🎯 **Kode Etik**

1. **🤝 Hormat** - Perlakukan semua orang dengan hormat
2. **🎯 Konstruktif** - Berikan feedback yang membantu
3. **📋 Inklusif** - Sambut semua kontribusi
4. **🔍 Sabar** - Bantu orang lain belajar dan tumbuh
5. **📝 Profesional** - Pertahankan komunikasi profesional

### 🎯 **Mendapatkan Bantuan**

- **📋 Issues**: Gunakan GitHub issues untuk bug dan fitur
- **💬 Discussions**: Gunakan GitHub Discussions untuk pertanyaan
- **📧 Email**: Hubungi maintainers langsung untuk issue sensitif

---

## 📞 Kontak

### 📧 **Maintainers**

- **Dimas Adji Pratama** - Lead Developer
  - Email: dimas.adji@example.com
  - GitHub: [@Dimas-Adji](https://github.com/Dimas-Adji)

### 📋 **Channel Komunitas**

- **🐛 Issues**: [Laporkan bug](https://github.com/Dimas-Adji/NusantaraFunds/issues)
- **💬 Discussions**: [Bergabung diskusi](https://github.com/Dimas-Adji/NusantaraFunds/discussions)
- **📖 Wiki**: [Dokumentasi](https://github.com/Dimas-Adji/NusantaraFunds/wiki)

---

## 🙏 Terima Kasih

Terima kasih telah berkontribusi ke **NusantaraFunds**! Kontribusi Anda membantu membuat proyek ini lebih baik untuk semua orang.

**⭐ Bintangi proyek ini** jika Anda merasa ini membantu!

---

*Dokumen ini dilisensikan di bawah MIT License - lihat file [LICENSE](LICENSE) untuk detail.*
