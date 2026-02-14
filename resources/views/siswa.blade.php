<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMSAS - SMK Maskumambang</title>

    <!-- Favicons -->
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <!-- Main CSS -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
</head>

<body class="index-page">

<!-- ================= HEADER ================= -->
<header id="header" class="header">
    <div class="branding">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="#" class="logo d-flex align-items-center">
                <img src="{{ asset('assets/img/logo-smk.png') }}" alt="Logo SMK" height="40" class="me-2">
                <h1 class="sitename">SIMSAS</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Beranda</a></li>
                    <li><a href="#about">Ketentuan</a></li>
                    <li><a href="#pengaduan">Pengaduan</a></li>

                    @guest
                        <li>
                            <button type="button" class="btn btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </button>
                        </li>
                    @endguest

                    @auth
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-logout">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>
        </div>
    </div>
</header>

<main class="main">

<!-- ================= HERO ================= -->
<section id="hero" class="hero section">
    <div class="container text-center">
        
        <!-- Judul -->
        <h1 class="hero-title animate__animated animate__fadeInUp">
            Sarana Pengaduan
        </h1>
        
        <!-- Nama sekolah -->
        <div class="hero-school animate__animated animate__fadeInUp">
            SMK Maskumambang
        </div>
        
        <!-- Deskripsi -->
        <div class="hero-description animate__animated animate__fadeInUp">
            <i class="bi bi-quote me-2 quote-start"></i>
            Wadah resmi untuk menyampaikan aspirasi, saran, dan pengaduan 
            demi kemajuan bersama di lingkungan SMK Maskumambang
            <i class="bi bi-quote ms-2 quote-end"></i>
        </div>
        
        <!-- Tombol -->
        <div class="mt-4 animate__animated animate__fadeInUp">
            <a href="#about" class="hero-btn">
                <i class="bi bi-arrow-down-circle me-2"></i>Lihat Selengkapnya
            </a>
        </div>
    </div>
</section>

<!-- ================= KETENTUAN & ETIKA ================= -->
<section id="about" class="about section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span class="badge-section">
                    <i class="bi bi-info-circle me-2"></i>Panduan
                </span>
                <h2 class="section-main-title">Ketentuan & Etika Pengaduan</h2>
                <p class="section-subtitle">
                    Pedoman penggunaan sistem pengaduan sekolah untuk kelancaran proses aspirasi
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card about-card ketentuan-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="card-icon ketentuan-icon">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <h4 class="card-title">Ketentuan Pengaduan</h4>
                        </div>
                        
                        <ul class="about-list">
                            <li class="about-list-item ketentuan-item">
                                <div class="list-icon ketentuan-dot">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div>
                                    <p class="list-text">Pengaduan hanya berkaitan dengan kegiatan dan lingkungan sekolah</p>
                                </div>
                            </li>
                            
                            <li class="about-list-item ketentuan-item">
                                <div class="list-icon ketentuan-dot">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div>
                                    <p class="list-text">Isi pengaduan harus disampaikan secara jelas, jujur, dan bertanggung jawab</p>
                                </div>
                            </li>
                            
                            <li class="about-list-item ketentuan-item">
                                <div class="list-icon ketentuan-dot">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div>
                                    <p class="list-text">Setiap pengaduan akan diproses sesuai prosedur yang berlaku</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card about-card etika-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="card-icon etika-icon">
                                <i class="bi bi-hand-thumbs-up"></i>
                            </div>
                            <h4 class="card-title">Etika Pengaduan</h4>
                        </div>
                        
                        <ul class="about-list">
                            <li class="about-list-item etika-item">
                                <div class="list-icon etika-dot">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div>
                                    <p class="list-text">Gunakan bahasa yang sopan dan santun dalam menyampaikan aspirasi</p>
                                </div>
                            </li>
                            
                            <li class="about-list-item etika-item">
                                <div class="list-icon etika-dot">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div>
                                    <p class="list-text">Dilarang mengandung unsur SARA, fitnah, atau konten tidak pantas</p>
                                </div>
                            </li>
                            
                            <li class="about-list-item etika-item">
                                <div class="list-icon etika-dot">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div>
                                    <p class="list-text">Hormati privasi dan martabat semua pihak terkait</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="privacy-notice">
                    <i class="bi bi-shield-check"></i>
                    <h5>Privasi Terjamin</h5>
                    <p>
                        Seluruh data dan identitas pengadu akan dijaga kerahasiaannya sesuai dengan kebijakan privasi sekolah
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= PENGADUAN & ASPIRASI ================= -->
<section id="pengaduan" class="pengaduan section">
    <div class="container">
        <div class="section-title">
            <h2>Pengaduan & Aspirasi</h2>
            <p>Sampaikan pengaduan dan lihat aspirasi yang telah masuk</p>
        </div>

        <!-- FORM PENGADUAN -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card form-card">
                    <div class="card-header form-header">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="header-icon">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                            <div>
                                <h4>Form Pengaduan</h4>
                                <p class="form-subtitle">Silakan isi form di bawah untuk mengirim pengaduan Anda</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <form action="{{ route('siswa.pengaduan.store') }}" method="POST" class="needs-validation" novalidate>
                            @csrf

                            <div class="form-group mb-4">
                                <label class="form-label">
                                    <i class="fas fa-tag me-2"></i>Kategori Pengaduan
                                </label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Pilih kategori yang paling sesuai dengan pengaduan Anda</div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt me-2"></i>Lokasi Kejadian
                                </label>
                                <div class="input-group">
                                    <span class="input-group-icon">
                                        <i class="fas fa-location-dot"></i>
                                    </span>
                                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Laboratorium Komputer, Musholla, dll." required>
                                </div>
                                <div class="form-text">Tentukan lokasi tempat kejadian dengan jelas</div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Keterangan Lengkap
                                </label>
                                <div class="position-relative">
                                    <textarea name="keterangan" class="form-control textarea-field" 
                                              placeholder="Jelaskan secara detail mengenai pengaduan Anda..." 
                                              rows="5" required></textarea>
                                    <div class="char-counter">
                                        <small><span id="charCount">0</span>/500</small>
                                    </div>
                                </div>
                                <div class="form-text">Berikan penjelasan yang jelas dan lengkap untuk memudahkan penanganan</div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">
                                    <i class="fas fa-calendar-alt me-2"></i>Tanggal Kejadian
                                </label>
                                <div class="input-group">
                                    <span class="input-group-icon">
                                        <i class="fas fa-calendar-day"></i>
                                    </span>
                                    <input type="date" name="tanggal_input" class="form-control" required>
                                </div>
                                <div class="form-text">Pilih tanggal ketika kejadian berlangsung</div>
                            </div>

                            <div class="form-actions">
                            @auth
                                {{-- JIKA SUDAH LOGIN --}}
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pengaduan
                                </button>
                            @endauth

                            @guest
                                {{-- JIKA BELUM LOGIN --}}
                                <button type="button"
                                        class="btn btn-submit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#loginModal">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Login untuk Kirim Pengaduan
                                </button>
                            @endguest

                            <button type="reset" class="btn btn-reset">
                                <i class="fas fa-redo me-2"></i>Reset Form
                            </button>
                        </div>
                        </form>
                    </div>
                    
                    <div class="card-footer form-footer">
                        <div class="footer-info">
                            <small>
                                <i class="fas fa-shield-alt me-1"></i> 
                                Pengaduan Anda akan diproses dengan kerahasiaan dan keamanan data terjamin
                            </small>
                        </div>
                        <div class="footer-info">
                            <small>
                                <i class="fas fa-clock me-1"></i>
                                Waktu respon: 1-3 hari kerja
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEARCH BAR -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="search-container">
                    <div class="search-wrapper">
                        <!-- Search Icon -->
                        <div class="search-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        
                        <!-- Search Input -->
                        <input type="text" id="searchAspirasi" class="search-input" 
                            placeholder="Cari aspirasi berdasarkan kategori, lokasi, atau deskripsi...">
                        
                        <!-- Clear Button -->
                        <button type="button" id="clearSearch" class="clear-btn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Focus indicator -->
                    <div class="search-focus-indicator"></div>
                </div>
                
                <!-- Helper Text -->
                <div class="search-helper">
                    <small>
                        <i class="fas fa-lightbulb me-1"></i>
                        Contoh: <span>"Aspirasi", "Kelas", "Kotor"</span>
                    </small>
                </div>
            </div>
        </div>

        <!-- DAFTAR ASPIRASI -->
        <div class="row" id="aspirasiContainer">
            @forelse ($aspirasi as $a)
            <div class="col-md-6 col-lg-4 mb-4 aspirasi-item"
                data-kategori="{{ strtolower($a->kategori->nama_kategori ?? '') }}"
                data-lokasi="{{ strtolower($a->input->lokasi ?? '') }}"
                data-keterangan="{{ strtolower($a->input->keterangan ?? '') }}">

                <div class="card aspirasi-card">
                    <div class="card-body">
                        {{-- Header --}}
                        <div class="aspirasi-header">
                            <span class="aspirasi-badge">
                                {{ $a->kategori->nama_kategori ?? '-' }}
                            </span>
                            <span class="aspirasi-date">
                                {{ \Carbon\Carbon::parse($a->input->tanggal_input)->format('d M Y') }}
                            </span>
                        </div>

                        {{-- Lokasi --}}
                        <div class="aspirasi-location">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $a->input->lokasi ?? '-' }}</span>
                        </div>

                        {{-- Keterangan --}}
                        <div class="aspirasi-description">
                            <p>{{ Str::limit($a->input->keterangan ?? '-', 120) }}</p>
                        </div>

                        <hr class="aspirasi-divider">

                        {{-- TANGGAPAN ADMIN --}}
                        @php
                            $tanggapan = $a->feedback->first();
                            $pemilik = auth()->check() && auth()->user()->id_user == $a->id_user;
                        @endphp

                        <div class="aspirasi-response">

                            @guest
                                <div class="response-container response-login">
                                    <div class="response-header">
                                        <i class="bi bi-lock-fill"></i>
                                        <span>Login untuk melihat tanggapan</span>
                                    </div>
                                </div>
                            @else

                                @if(!$pemilik)
                                    <div class="response-container response-locked">
                                        <div class="response-header">
                                            <i class="bi bi-lock-fill"></i>
                                            <span>Hanya pemilik aspirasi</span>
                                        </div>
                                    </div>
                                @else

                                    @if($tanggapan)
                                    <div class="response-container response-success">
                                       <div class="response-header">
                                        <div class="response-title">
                                            <i class="bi bi-check-circle-fill"></i>
                                            <span>Sudah Ditanggapi</span>
                                        </div>

                                        <div class="response-date">
                                            {{ optional($tanggapan->created_at)->format('d M Y') }}
                                        </div>
                                    </div>


                                        <div class="response-body">
                                            <p>{{ $tanggapan->isi }}</p>
                                        </div>
                                    </div>
                                @else

                                        <div class="response-container response-waiting">
                                            <div class="response-header">
                                                <i class="bi bi-clock-history"></i>
                                                <span>Menunggu tanggapan</span>
                                            </div>
                                        </div>
                                    @endif

                                @endif
                            @endguest
                        </div>


                    </div>
                </div>
            </div>

            {{-- Modal --}}
            @if(auth()->check() && auth()->id() == $a->input->id_user && $tanggapan)
            <div class="modal fade" id="detailTanggapan{{ $a->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content response-modal">
                        <div class="modal-header">
                            <h6>
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Tanggapan Admin
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>{{ $tanggapan->isi_jawaban }}</p>
                            <div class="modal-footer">
                                <small>
                                    {{ \Carbon\Carbon::parse($tanggapan->created_at)->format('d M Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada aspirasi.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

</main>

@include('login')
@if(session('success'))
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="modal-body">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 60px;"></i>
                </div>
                <h4 class="mb-2">Berhasil!</h4>
                <p>{{ session('success') }}</p>
                <button type="button" class="btn btn-success mt-3" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endif



<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script>
// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    // Search elements
    const searchInput = document.getElementById('searchAspirasi');
    const clearButton = document.getElementById('clearSearch');
    const searchContainer = document.querySelector('.search-container');
    
    // Show/hide clear button
    searchInput.addEventListener('input', function() {
        if (this.value.trim() !== '') {
            clearButton.style.display = 'flex';
            searchContainer.classList.add('has-text');
        } else {
            clearButton.style.display = 'none';
            searchContainer.classList.remove('has-text');
        }
    });
    // Auto show success modal
@if(session('success'))
var successModal = new bootstrap.Modal(document.getElementById('successModal'));
successModal.show();
@endif

    // Clear search
    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        searchInput.focus();
        clearButton.style.display = 'none';
        searchContainer.classList.remove('has-text');
        
        // Trigger search update
        const inputEvent = new Event('input', { bubbles: true });
        searchInput.dispatchEvent(inputEvent);
    });
    
    // Real-time search filter
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase().trim();
        performSearch(searchTerm);
    });
    
    // Focus effects
    searchInput.addEventListener('focus', function() {
        searchContainer.classList.add('focused');
    });
    
    searchInput.addEventListener('blur', function() {
        searchContainer.classList.remove('focused');
    });
    
    // Search function
    function performSearch(query) {
        const aspirasiItems = document.querySelectorAll('.aspirasi-item');
        let foundCount = 0;
        
        aspirasiItems.forEach(item => {
            const kategori = item.getAttribute('data-kategori') || '';
            const lokasi = item.getAttribute('data-lokasi') || '';
            const keterangan = item.getAttribute('data-keterangan') || '';
            
            const searchText = kategori + ' ' + lokasi + ' ' + keterangan;
            
            if (searchText.toLowerCase().includes(query) || query === '') {
                item.style.display = 'block';
                foundCount++;
                
                // Add highlight animation
                if (query !== '') {
                    item.style.animation = 'none';
                    setTimeout(() => {
                        item.style.animation = 'searchHighlight 0.5s ease';
                    }, 10);
                }
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show search results count
        updateSearchCount(foundCount, aspirasiItems.length, query);
    }
    
    function updateSearchCount(found, total, query) {
        // Remove existing count display
        const existingCount = document.querySelector('.search-count');
        if (existingCount) existingCount.remove();
        
        if (query !== '' && query.length >= 2) {
            const countElement = document.createElement('div');
            countElement.className = 'search-count';
            
            // Set style based on results
            if (found > 0) {
                countElement.style.background = '#f0fdf4';
                countElement.style.color = '#065f46';
                countElement.style.border = '1px solid #bbf7d0';
            } else {
                countElement.style.background = '#fef2f2';
                countElement.style.color = '#991b1b';
                countElement.style.border = '1px solid #fecaca';
            }
            
            const icon = found > 0 ? '✅' : '❌';
            countElement.innerHTML = `
                ${icon} <span class="fw-semibold">${found}</span> dari ${total} aspirasi ditemukan
            `;
            
            document.querySelector('.search-container').after(countElement);
        }
    }
    
    // Character counter for textarea
    const textarea = document.querySelector('textarea[name="keterangan"]');
    const charCount = document.getElementById('charCount');
    
    if (textarea && charCount) {
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            // Change color based on character count
            if (length > 450) {
                charCount.style.color = '#ef4444';
            } else if (length > 400) {
                charCount.style.color = '#f59e0b';
            } else {
                charCount.style.color = '#64748b';
            }
        });
    }
    
    // Add smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if(targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 1,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes searchHighlight {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
});
// Bootstrap validation
const form = document.querySelector('.needs-validation');

if (form) {
    form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);
}

// Simple search for existing implementation
document.getElementById('searchAspirasi').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    document.querySelectorAll('.aspirasi-item').forEach(item => {
        let text = item.dataset.kategori + item.dataset.lokasi + item.dataset.keterangan;
        item.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>

</body>
</html>