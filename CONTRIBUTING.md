# 🤝 Contributing to NusantaraFunds

Thank you for your interest in contributing to **NusantaraFunds**! This document provides guidelines and information for contributors.

## 📋 Table of Contents

- [🎯 How to Contribute](#-how-to-contribute)
- [🛠️ Development Setup](#️-development-setup)
- [📝 Coding Standards](#-coding-standards)
- [🧪 Testing Guidelines](#-testing-guidelines)
- [📦 Pull Request Process](#-pull-request-process)
- [🐛 Bug Reports](#-bug-reports)
- [💡 Feature Requests](#-feature-requests)
- [📖 Documentation](#-documentation)
- [🏷️ Release Process](#️-release-process)

---

## 🎯 How to Contribute

### 🚀 **Ways to Contribute**

1. **🐛 Report Bugs** - Help us identify and fix issues
2. **💡 Suggest Features** - Share ideas for improvements
3. **📝 Improve Documentation** - Make the project easier to understand
4. **🧪 Write Tests** - Help improve code quality and reliability
5. **💻 Submit Code** - Fix bugs or implement new features
6. **🎨 Design & UI** - Improve user experience and interface
7. **🌐 Translation** - Help with localization
8. **📢 Promote** - Share the project with others

### 👥 **Who Can Contribute**

- **Developers** - Frontend, backend, full-stack
- **Designers** - UI/UX, graphics, branding
- **Testers** - Quality assurance and bug hunting
- **Writers** - Documentation, tutorials, blog posts
- **Translators** - Localization and internationalization
- **Users** - Feedback, suggestions, bug reports

---

## 🛠️ Development Setup

### 📋 **Prerequisites**

- **PHP 8.3+** with required extensions
- **MySQL 8.0+** or **MariaDB 10.3+**
- **Composer 2.0+**
- **Node.js 16+** and **npm**
- **Git** for version control
- **VS Code** (recommended) with Laravel extensions

### 🚀 **Quick Setup**

```bash
# 1. Fork the repository
# Click "Fork" on GitHub, then clone your fork

# 2. Clone your fork
git clone https://github.com/YOUR_USERNAME/NusantaraFunds.git
cd NusantaraFunds

# 3. Add upstream remote
git remote add upstream https://github.com/Dimas-Adji/NusantaraFunds.git

# 4. Install dependencies
composer install
npm install

# 5. Environment setup
cp .env.example .env
php artisan key:generate

# 6. Configure database
# Edit .env with your database credentials

# 7. Setup database
php artisan migrate
php artisan db:seed

# 8. Link storage and compile assets
php artisan storage:link
npm run build

# 9. Start development server
php artisan serve
```

### 🔧 **IDE Configuration**

#### **VS Code Extensions (Recommended)**
```json
{
  "recommendations": [
    "onecentlin.laravel5-snippets",
    "ambar.laravel-extension-pack",
    "bmewburn.vscode-intelephense-client",
    "formulahendry.auto-rename-tag",
    "bradlc.vscode-tailwindcss",
    "esbenp.prettier-vscode"
  ]
}
```

#### **VS Code Settings**
```json
{
  "php.suggest.basic": false,
  "intelephense.environment.phpVersion": "8.3",
  "intelephense.environment.phpFiles": [
    "artisan",
    "*.php",
    "*.phtml",
    "*.blade.php"
  ],
  "files.associations": {
    "*.blade.php": "blade"
  }
}
```

---

## 📝 Coding Standards

### 🐘 **PHP Standards**

Follow **PSR-12** coding standards:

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

### 🎨 **JavaScript Standards**

```javascript
// Use modern ES6+ syntax
class StockValidator {
    constructor(element) {
        this.element = element;
        this.init();
    }

    init() {
        this.element.addEventListener('input', this.handleInput.bind(this));
    }

    handleInput(event) {
        const value = parseFloat(event.target.value) || 0;
        const maxStock = parseFloat(event.target.dataset.maxStock) || 0;

        if (value > maxStock) {
            this.showError('Jumlah melebihi stok tersedia');
            return false;
        }

        this.clearError();
        return true;
    }

    showError(message) {
        // Implementation
    }

    clearError() {
        // Implementation
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    new StockValidator(document.querySelector('.stock-input'));
});
```

### 🎨 **CSS/Blade Standards**

```php
{{-- Use semantic HTML5 --}}
<section class="inventory-management">
    <header class="section-header">
        <h2 class="section-title">Stok Bahan Baku</h2>
        <div class="section-actions">
            <a href="{{ route('manajer.bahan-baku.create') }}" 
               class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Tambah Bahan
            </a>
        </div>
    </header>

    <main class="section-content">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Bahan</th>
                        <th class="text-end">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bahanList as $bahan)
                        <tr>
                            <td>{{ $bahan->nama_bahan }}</td>
                            <td class="text-end">{{ $bahan->stok }}</td>
                            <td class="text-center">
                                <!-- Actions -->
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</section>
```

### 📝 **Naming Conventions**

| Type | Convention | Example |
|------|------------|---------|
| **Classes** | PascalCase | `BahanBakuController`, `StockValidator` |
| **Methods** | camelCase | `getStockByDate()`, `calculateProfit()` |
| **Variables** | camelCase | `$bahanList`, `totalRevenue` |
| **Constants** | UPPER_SNAKE_CASE | `MAX_STOCK_LIMIT`, `DEFAULT_PAGE_SIZE` |
| **Database Tables** | snake_case | `bahan_baku`, `stok_harian` |
| **Database Columns** | snake_case | `nama_bahan`, `tanggal_transaksi` |
| **Routes** | kebab-case | `/stok-harian`, `/profit-sharing` |
| **Views** | kebab-case | `stok-harian.index`, `profit-sharing.create` |

### 📦 **File Organization**

```
app/
├── Http/Controllers/
│   ├── Manajer/
│   │   ├── BahanBaku/
│   │   │   ├── BahanBakuController.php
│   │   │   ├── StokHarian/
│   │   │   └── PemakaianBahan/
│   │   └── Keuangan/
│   └── Middleware/
├── Models/
│   ├── BahanBaku.php
│   ├── StokHarian.php
│   └── User.php
└── Providers/

resources/
├── views/
│   ├── manajer/
│   │   ├── bahan-baku/
│   │   │   ├── index.blade.php
│   │   │   └── partials/
│   │   └── layouts/
├── css/
│   └── manajer/
└── js/
    └── components/
```

---

## 🧪 Testing Guidelines

### 📋 **Test Structure**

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
    public function manager_can_view_bahan_baku_list()
    {
        $bahan = BahanBaku::factory()->create();

        $response = $this
            ->actingAs($this->manager)
            ->get(route('manajer.bahan-baku.index'));

        $response->assertOk();
        $response->assertSee($bahan->nama_bahan);
    }

    /** @test */
    public function manager_can_create_new_bahan_baku()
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

    /** @test */
    public function cannot_create_bahan_baku_with_invalid_data()
    {
        $data = [
            'nama_bahan' => '', // Invalid: empty
            'satuan' => 'kg',
            'stok' => -5, // Invalid: negative
        ];

        $response = $this
            ->actingAs($this->manager)
            ->post(route('manajer.bahan-baku.store'), $data);

        $response->assertSessionHasErrors(['nama_bahan', 'stok']);
    }
}
```

### 🧪 **Running Tests**

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/Manajer/BahanBaku/BahanBakuTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter test_manager_can_view_bahan_baku_list

# Generate code coverage report
php artisan test --coverage --min=80
```

### 📊 **Test Coverage Goals**

- **Feature Tests**: 80%+ coverage for business logic
- **Unit Tests**: 90%+ coverage for models and utilities
- **Browser Tests**: Critical user workflows
- **API Tests**: All endpoints with various scenarios

---

## 📦 Pull Request Process

### 🔄 **Before Submitting**

1. **📋 Create Issue** (if applicable)
   - Discuss major changes in an issue first
   - Get feedback on approach and design

2. **🌿 Create Branch**
   ```bash
   git checkout -b feature/amazing-feature
   # or
   git checkout -b fix/critical-bug
   ```

3. **🧪 Write Tests**
   - Add tests for new functionality
   - Ensure all tests pass
   - Maintain or improve code coverage

4. **📝 Update Documentation**
   - Update README.md if needed
   - Add inline code comments
   - Update CHANGELOG.md

5. **🔧 Code Quality**
   - Run `php artisan test`
   - Check code style with `php-cs-fixer`
   - Ensure no security vulnerabilities

### 📤 **Submitting PR**

1. **🔄 Sync with Upstream**
   ```bash
   git fetch upstream
   git rebase upstream/main
   ```

2. **📤 Push to Fork**
   ```bash
   git push origin feature/amazing-feature
   ```

3. **📝 Create Pull Request**
   - Use descriptive title
   - Fill out PR template completely
   - Link related issues
   - Add screenshots for UI changes

### 📋 **PR Template**

```markdown
## 📝 Description
Brief description of changes and motivation.

## 🎯 Type of Change
- [ ] 🐛 Bug fix
- [ ] ✨ New feature
- [ ] 💄 UI/UX improvement
- [ ] 📝 Documentation update
- [ ] 🔧 Refactoring
- [ ] ⚡ Performance improvement

## 🧪 Testing
- [ ] All tests pass
- [ ] Added new tests
- [ ] Manual testing completed

## 📸 Screenshots (if applicable)
Add screenshots for UI changes.

## 📋 Checklist
- [ ] Code follows project style guidelines
- [ ] Self-review completed
- [ ] Documentation updated
- [ ] No breaking changes
- [ ] Tests added/updated
- [ ] CHANGELOG.md updated
```

### 🔍 **Review Process**

1. **Automated Checks**
   - CI/CD pipeline tests
   - Code quality analysis
   - Security vulnerability scan

2. **Manual Review**
   - Code review by maintainers
   - Architecture discussion
   - Performance impact assessment

3. **Approval Requirements**
   - At least one maintainer approval
   - All automated checks pass
   - No merge conflicts

---

## 🐛 Bug Reports

### 📝 **Bug Report Template**

```markdown
## 🐛 Bug Description
Clear and concise description of the bug.

## 🔄 Steps to Reproduce
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

## 🎯 Expected Behavior
What you expected to happen.

## 📱 Actual Behavior
What actually happened.

## 📸 Screenshots
Add screenshots to help explain the problem.

## 🌍 Environment
- **OS**: [e.g. Windows 10, macOS 12.0]
- **Browser**: [e.g. Chrome 96, Firefox 95]
- **PHP Version**: [e.g. 8.3.0]
- **Laravel Version**: [e.g. 9.x]
- **Database**: [e.g. MySQL 8.0]

## 📋 Additional Context
Add any other context about the problem here.
```

### 🔍 **Debugging Tips**

1. **📋 Check Logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **🧪 Local Testing**
   - Reproduce in fresh environment
   - Test with different data sets
   - Check browser console for errors

3. **📊 Performance**
   - Use Laravel Debugbar
   - Check query performance
   - Profile memory usage

---

## 💡 Feature Requests

### 📝 **Feature Request Template**

```markdown
## 🎯 Feature Description
Clear and concise description of the feature.

## 🤔 Motivation
Why is this feature needed? What problem does it solve?

## 💡 Proposed Solution
Detailed description of the proposed solution.

## 🎨 UI/UX Mockups
Add wireframes or mockups if applicable.

## 🔄 Alternatives Considered
What other approaches did you consider?

## 📋 Additional Context
Add any other context about the feature here.
```

### 🎯 **Feature Categories**

- **🏢 Core Features**: Essential business logic
- **🎨 UI/UX**: User interface improvements
- **⚡ Performance**: Speed and optimization
- **🔒 Security**: Safety and protection
- **📊 Analytics**: Reporting and insights
- **🔌 Integrations**: Third-party services

---

## 📖 Documentation

### 📝 **Types of Documentation**

1. **📋 README.md** - Project overview and quick start
2. **📚 API Documentation** - Endpoint descriptions
3. **📖 User Guide** - How-to instructions
4. **🔧 Developer Guide** - Technical documentation
5. **📊 Architecture Docs** - System design
6. **🔄 Deployment Guide** - Production setup

### 📝 **Writing Guidelines**

- **🎯 Clear and Concise** - Use simple language
- **📸 Visual Aids** - Add screenshots and diagrams
- **🔄 Keep Updated** - Update docs with code changes
- **📋 Examples** - Provide code examples
- **🔗 Links** - Cross-reference related topics

### 📝 **Markdown Style**

```markdown
# 📖 Documentation Title

Brief introduction.

## 🎯 Section Title
Content with **bold** and *italic* text.

### 📋 Subsection
- **Item 1**: Description
- **Item 2**: Description

```php
// Code example
$example = 'code block';
```

> 💡 **Tip**: Helpful information

⚠️ **Warning**: Important notice
```

---

## 🏷️ Release Process

### 📋 **Pre-Release Checklist**

1. **🧪 Testing**
   - [ ] All tests pass
   - [ ] Manual testing completed
   - [ ] Performance testing done

2. **📝 Documentation**
   - [ ] README.md updated
   - [ ] CHANGELOG.md updated
   - [ ] API docs updated

3. **🔧 Code Quality**
   - [ ] Code review completed
   - [ ] Security audit passed
   - [ ] Performance optimized

4. **📦 Preparation**
   - [ ] Version bumped
   - [ ] Tag created
   - [ ] Release notes written

### 🚀 **Release Steps**

```bash
# 1. Update version
# Update composer.json and other version files

# 2. Update changelog
# Add new entries to CHANGELOG.md

# 3. Commit changes
git add .
git commit -m "chore: prepare for v1.0.0 release"

# 4. Create tag
git tag v1.0.0

# 5. Push to main
git push origin main
git push origin v1.0.0

# 6. Create GitHub release
# Go to GitHub releases page and create release with notes
```

### 📝 **Release Notes Template**

```markdown
## 🎉 Version 1.0.0

### ✨ New Features
- Feature 1 description
- Feature 2 description

### 🐛 Bug Fixes
- Bug fix 1 description
- Bug fix 2 description

### 🔧 Improvements
- Performance improvement 1
- Code quality improvement 2

### ⚠️ Breaking Changes
- Breaking change description
- Migration instructions

### 📦 Installation
Updated installation instructions if needed.

### 🔄 Upgrade
Instructions for upgrading from previous version.
```

---

## 🤝 Community Guidelines

### 🎯 **Code of Conduct**

1. **🤝 Be Respectful** - Treat everyone with respect
2. **🎯 Be Constructive** - Provide helpful feedback
3. **📋 Be Inclusive** - Welcome all contributions
4. **🔍 Be Patient** - Help others learn and grow
5. **📝 Be Professional** - Maintain professional communication

### 🎯 **Getting Help**

- **📋 Issues**: Use GitHub issues for bugs and features
- **💬 Discussions**: Use GitHub Discussions for questions
- **📧 Email**: Contact maintainers directly for sensitive issues
- **💬 Discord**: Join community discussions (if available)

### 🎯 **Recognition**

- **🌟 Contributors**: All contributors are recognized in README
- **🏆 Top Contributors**: Special recognition for significant contributions
- **📝 Release Notes**: Contributors mentioned in release notes
- **🎖️ Badges**: Earn badges for different types of contributions

---

## 📞 Contact

### 📧 **Maintainers**

- **Dimas Adji Pratama** - Lead Developer
  - Email: dimas.adji@example.com
  - GitHub: [@Dimas-Adji](https://github.com/Dimas-Adji)

### 📋 **Community Channels**

- **🐛 Issues**: [Report bugs](https://github.com/Dimas-Adji/NusantaraFunds/issues)
- **💬 Discussions**: [Join discussions](https://github.com/Dimas-Adji/NusantaraFunds/discussions)
- **📖 Wiki**: [Documentation](https://github.com/Dimas-Adji/NusantaraFunds/wiki)

---

## 🙏 Thank You

Thank you for contributing to **NusantaraFunds**! Your contributions help make this project better for everyone.

**⭐ Star this project** if you find it helpful!

---

*This document is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.*
