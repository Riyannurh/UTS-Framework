<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-wide" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('assets/') }}/" data-template="front-pages" data-style="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Perpustakaan Digital - Sistem Manajemen Buku Modern</title>
    <meta name="description"
        content="Sistem perpustakaan digital untuk mengelola koleksi buku dengan mudah dan efisien" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/remixicon/remixicon.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/front-page.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/nouislider/nouislider.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/swiper/swiper.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/front-page-landing.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('assets/js/front-config.js') }}"></script>
</head>

<body>
    <script src="{{ asset('assets/vendor/js/dropdown-hover.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/mega-dropdown.js') }}"></script>

    <!-- Navbar: Start -->
    <nav class="layout-navbar container shadow-none py-0">
        <div class="navbar navbar-expand-lg landing-navbar border-top-0 px-4 px-md-8">
            <!-- Menu logo wrapper: Start -->
            <div class="navbar-brand app-brand demo d-flex py-0 py-lg-2 me-6">
                <!-- Mobile menu toggle: Start-->
                <button class="navbar-toggler border-0 px-0 me-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <i class="tf-icons ri-menu-fill ri-24px align-middle"></i>
                </button>
                <!-- Mobile menu toggle: End-->
                <a href="{{ url('/') }}" class="app-brand-link">
                    <span class="app-brand-logo demo">
                        <span style="color: #666cff">
                            <svg width="268" height="150" viewBox="0 0 38 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M30.0944 2.22569C29.0511 0.444187 26.7508 -0.172113 24.9566 0.849138C23.1623 1.87039 22.5536 4.14247 23.5969 5.92397L30.5368 17.7743C31.5801 19.5558 33.8804 20.1721 35.6746 19.1509C37.4689 18.1296 38.0776 15.8575 37.0343 14.076L30.0944 2.22569Z"
                                    fill="currentColor" />
                                <path
                                    d="M30.171 2.22569C29.1277 0.444187 26.8274 -0.172113 25.0332 0.849138C23.2389 1.87039 22.6302 4.14247 23.6735 5.92397L30.6134 17.7743C31.6567 19.5558 33.957 20.1721 35.7512 19.1509C37.5455 18.1296 38.1542 15.8575 37.1109 14.076L30.171 2.22569Z"
                                    fill="url(#paint0_linear_2989_100980)" fill-opacity="0.4" />
                                <path
                                    d="M22.9676 2.22569C24.0109 0.444187 26.3112 -0.172113 28.1054 0.849138C29.8996 1.87039 30.5084 4.14247 29.4651 5.92397L22.5251 17.7743C21.4818 19.5558 19.1816 20.1721 17.3873 19.1509C15.5931 18.1296 14.9843 15.8575 16.0276 14.076L22.9676 2.22569Z"
                                    fill="currentColor" />
                                <path
                                    d="M14.9558 2.22569C13.9125 0.444187 11.6122 -0.172113 9.818 0.849138C8.02377 1.87039 7.41502 4.14247 8.45833 5.92397L15.3983 17.7743C16.4416 19.5558 18.7418 20.1721 20.5361 19.1509C22.3303 18.1296 22.9391 15.8575 21.8958 14.076L14.9558 2.22569Z"
                                    fill="currentColor" />
                                <path
                                    d="M14.9558 2.22569C13.9125 0.444187 11.6122 -0.172113 9.818 0.849138C8.02377 1.87039 7.41502 4.14247 8.45833 5.92397L15.3983 17.7743C16.4416 19.5558 18.7418 20.1721 20.5361 19.1509C22.3303 18.1296 22.9391 15.8575 21.8958 14.076L14.9558 2.22569Z"
                                    fill="url(#paint1_linear_2989_100980)" fill-opacity="0.4" />
                                <path
                                    d="M7.82901 2.22569C8.87231 0.444187 11.1726 -0.172113 12.9668 0.849138C14.7611 1.87039 15.3698 4.14247 14.3265 5.92397L7.38656 17.7743C6.34325 19.5558 4.04298 20.1721 2.24875 19.1509C0.454514 18.1296 -0.154233 15.8575 0.88907 14.076L7.82901 2.22569Z"
                                    fill="currentColor" />
                                <defs>
                                    <linearGradient id="paint0_linear_2989_100980" x1="5.36642" y1="0.849138"
                                        x2="10.532" y2="24.104" gradientUnits="userSpaceOnUse">
                                        <stop offset="0" stop-opacity="1" />
                                        <stop offset="1" stop-opacity="0" />
                                    </linearGradient>
                                    <linearGradient id="paint1_linear_2989_100980" x1="5.19475" y1="0.849139"
                                        x2="10.3357" y2="24.1155" gradientUnits="userSpaceOnUse">
                                        <stop offset="0" stop-opacity="1" />
                                        <stop offset="1" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                    </span>
                    <span class="app-brand-text demo menu-text fw-semibold ms-2 ps-1">Perpustakaan</span>
                </a>
            </div>
            <!-- Menu logo wrapper: End -->



            <!-- Toolbar: Start -->
            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Style Switcher -->
                <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
                    <a class="nav-link btn btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow me-sm-4"
                        href="javascript:void(0);" data-bs-toggle="dropdown">
                        <i class="ri-22px text-heading"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                        <li>
                            <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                                <span class="align-middle"><i class="ri-sun-line ri-22px me-3"></i>Light</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                                <span class="align-middle"><i class="ri-moon-clear-line ri-22px me-3"></i>Dark</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                                <span class="align-middle"><i class="ri-computer-line ri-22px me-3"></i>System</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- / Style Switcher-->

                <!-- navbar button: Start -->
                <li>
                    @if (session('user_id'))
                        <div class="dropdown">
                            <a class="btn btn-success px-2 px-sm-4 px-lg-2 px-xl-4 dropdown-toggle" href="#"
                                role="button" data-bs-toggle="dropdown">
                                <span class="tf-icons ri-user-line me-md-1"></span>
                                <span class="d-none d-md-block">{{ session('user_name') }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i
                                            class="ri-dashboard-line me-2"></i>Dashboard</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                        onclick="return confirm('Yakin ingin logout?')"><i
                                            class="ri-logout-box-line me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary px-2 px-sm-4 px-lg-2 px-xl-4"
                            target="_blank">
                            <span class="tf-icons ri-user-line me-md-1"></span>
                            <span class="d-none d-md-block">Login/Register</span>
                        </a>
                    @endif
                </li>
                <!-- navbar button: End -->
            </ul>
            <!-- Toolbar: End -->
        </div>
    </nav>
    <!-- Navbar: End -->

    <!-- Sections:Start -->
    <div data-bs-spy="scroll" class="scrollspy-example">
        <!-- Hero: Start -->
        <section id="landingHero" class="section-py landing-hero position-relative">
            <img src="{{ asset('assets/img/front-pages/backgrounds/hero-bg-light.png') }}" alt="hero background"
                class="position-absolute top-0 start-0 w-100 h-100 z-n1" data-speed="1"
                data-app-light-img="front-pages/backgrounds/hero-bg-light.png"
                data-app-dark-img="front-pages/backgrounds/hero-bg-dark.png" />
            <div class="container">
                <div class="hero-text-box text-center">
                    @if (session('user_id'))
                        <h3 class="text-success hero-title fs-2">Selamat Datang Kembali, {{ session('user_name') }}!
                        </h3>
                        <h2 class="h6 mb-8">
                            Anda sudah login ke sistem perpustakaan digital.<br />Akses dashboard untuk mengelola
                            koleksi buku dan data perpustakaan.
                        </h2>
                        <a href="{{ route('dashboard') }}" class="btn btn-lg btn-success">Buka Dashboard</a>
                    @else
                        <h3 class="text-primary hero-title fs-2">Sistem Perpustakaan Digital Terpadu</h3>
                        <h2 class="h6 mb-8">
                            Kelola koleksi buku perpustakaan dengan mudah dan efisien.<br />Digitalisasi perpustakaan
                            untuk era modern yang lebih baik.
                        </h2>
                        <a href="{{ route('login') }}" class="btn btn-lg btn-primary">Mulai Sekarang</a>
                    @endif
                </div>
                <div class="position-relative hero-animation-img">
                    <a href="{{ route('dashboard') }}" target="_blank">
                        <div class="hero-dashboard-img text-center">
                            <img src="{{ asset('assets/img/front-pages/landing-page/hero-dashboard-light.png') }}"
                                alt="hero dashboard" class="animation-img" data-speed="2"
                                data-app-light-img="front-pages/landing-page/hero-dashboard-light.png"
                                data-app-dark-img="front-pages/landing-page/hero-dashboard-dark.png" />
                        </div>
                        <div class="position-absolute hero-elements-img">
                            <img src="{{ asset('assets/img/front-pages/landing-page/hero-elements-light.png') }}"
                                alt="hero elements" class="animation-img" data-speed="4"
                                data-app-light-img="front-pages/landing-page/hero-elements-light.png"
                                data-app-dark-img="front-pages/landing-page/hero-elements-dark.png" />
                        </div>
                    </a>
                </div>
            </div>
        </section>
        <!-- Hero: End -->

        <!-- Useful features: Start -->
        <section id="landingFeatures" class="section-py landing-features">
            <div class="container">
                <h6 class="text-center d-flex justify-content-center align-items-center mb-6">
                    <img src="{{ asset('assets/img/front-pages/icons/section-tilte-icon.png') }}"
                        alt="section title icon" class="me-3" />
                    <span class="text-uppercase">Fitur Unggulan</span>
                </h6>
                <h5 class="text-center mb-2">
                    <span class="display-5 fs-4 fw-bold">Semua yang Anda butuhkan</span> untuk mengelola perpustakaan
                </h5>
                <p class="text-center fw-medium mb-4 mb-md-12">
                    Bukan hanya sekedar sistem, tapi solusi lengkap untuk digitalisasi perpustakaan modern.
                </p>
                <div class="features-icon-wrapper row gx-0 gy-12 gx-sm-6 mt-n4 mt-sm-0">
                    <div class="col-lg-4 col-sm-6 text-center features-icon-box">
                        <div class="features-icon mb-4">
                            <img src="{{ asset('assets/img/front-pages/icons/laptop-charging.png') }}"
                                alt="laptop charging" />
                        </div>
                        <h5 class="mb-2">Manajemen Buku</h5>
                        <p class="features-icon-description">
                            Kelola koleksi buku dengan sistem CRUD yang mudah dipahami dan digunakan.
                        </p>
                    </div>
                    <div class="col-lg-4 col-sm-6 text-center features-icon-box">
                        <div class="features-icon mb-4">
                            <img src="{{ asset('assets/img/front-pages/icons/transition-up.png') }}"
                                alt="transition up" />
                        </div>
                        <h5 class="mb-2">Real-time Updates</h5>
                        <p class="features-icon-description">
                            Data perpustakaan terupdate secara real-time dengan statistik yang akurat.
                        </p>
                    </div>
                    <div class="col-lg-4 col-sm-6 text-center features-icon-box">
                        <div class="features-icon mb-4">
                            <img src="{{ asset('assets/img/front-pages/icons/edit.png') }}" alt="edit" />
                        </div>
                        <h5 class="mb-2">User Management</h5>
                        <p class="features-icon-description">
                            Kelola data anggota perpustakaan dan admin dengan sistem yang aman.
                        </p>
                    </div>
                    <div class="col-lg-4 col-sm-6 text-center features-icon-box">
                        <div class="features-icon mb-4">
                            <img src="{{ asset('assets/img/front-pages/icons/3d-select-solid.png') }}"
                                alt="3d select solid" />
                        </div>
                        <h5 class="mb-2">Search Engine</h5>
                        <p class="features-icon-description">
                            Pencarian buku yang cepat dan akurat berdasarkan judul, penulis, atau kategori.
                        </p>
                    </div>
                    <div class="col-lg-4 col-sm-6 text-center features-icon-box">
                        <div class="features-icon mb-4">
                            <img src="{{ asset('assets/img/front-pages/icons/lifebelt.png') }}" alt="lifebelt" />
                        </div>
                        <h5 class="mb-2">Secure System</h5>
                        <p class="features-icon-description">Sistem keamanan berlapis dengan authentication dan
                            middleware protection.</p>
                    </div>
                    <div class="col-lg-4 col-sm-6 text-center features-icon-box">
                        <div class="features-icon mb-4">
                            <img src="{{ asset('assets/img/front-pages/icons/google-docs.png') }}"
                                alt="google docs" />
                        </div>
                        <h5 class="mb-2">Easy to Use</h5>
                        <p class="features-icon-description">Interface yang user-friendly dengan dokumentasi lengkap
                            dan mudah dipahami.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Useful features: End -->


    </div>

    <!-- Footer: Start -->
    <footer class="landing-footer bg-dark text-white">
        <div class="footer-top py-6">
            <div class="container">
                <div class="row gy-6">
                    <div class="col-lg-5">
                        <a href="{{ url('/') }}" class="app-brand-link mb-4 d-block">
                            <span class="app-brand-logo demo me-2">
                                <i class="ri-book-open-line ri-32px text-primary"></i>
                            </span>
                            <span class="app-brand-text demo text-white fw-semibold ms-2 ps-1">Perpustakaan
                                Digital</span>
                        </a>
                        <p class="text-light mb-4">
                            Sistem perpustakaan digital modern yang memudahkan pengelolaan koleksi buku dan data anggota
                            dengan teknologi terkini.
                        </p>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="ri-facebook-line"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="ri-twitter-line"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="ri-instagram-line"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <h6 class="text-white mb-4">Menu</h6>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <a href="#landingHero" class="text-light text-decoration-none">Home</a>
                            </li>
                            <li class="mb-3">
                                <a href="#landingFeatures" class="text-light text-decoration-none">Features</a>
                            </li>
                            <li class="mb-3">
                                <a href="#landingReviews" class="text-light text-decoration-none">Reviews</a>
                            </li>
                            <li class="mb-3">
                                <a href="#landingContact" class="text-light text-decoration-none">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <h6 class="text-white mb-4">Sistem</h6>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <a href="{{ route('login') }}" class="text-light text-decoration-none">Login</a>
                            </li>
                            <li class="mb-3">
                                <a href="{{ route('register') }}"
                                    class="text-light text-decoration-none">Register</a>
                            </li>
                            @if (session('user_id'))
                                <li class="mb-3">
                                    <a href="{{ route('dashboard') }}"
                                        class="text-light text-decoration-none">Dashboard</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <h6 class="text-white mb-4">Kontak Info</h6>
                        <div class="d-flex align-items-center mb-3">
                            <i class="ri-mail-line ri-20px text-primary me-3"></i>
                            <span class="text-light">support@perpustakaan.com</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="ri-phone-line ri-20px text-primary me-3"></i>
                            <span class="text-light">+62 812-3456-7890</span>
                        </div>
                        <div class="d-flex align-items-start">
                            <i class="ri-map-pin-line ri-20px text-primary me-3 mt-1"></i>
                            <span class="text-light">Jl. Perpustakaan Digital No. 123<br>Jakarta, Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom py-4 border-top border-secondary">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="text-light mb-0">
                            © <span id="currentYear"></span> Perpustakaan Digital. Politeknik Sawunggalih Aji.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-light mb-0">
                            Made with Riyan Nur Hidayat
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer: End -->

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/i18n/i18n.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/nouislider/nouislider.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/swiper/swiper.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/js/front-page-landing.js') }}"></script>

    <script>
        // Set current year in footer
        document.getElementById('currentYear').textContent = new Date().getFullYear();

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>
