<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,300,400,500,700,900" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-HMk4Sz2cLcjG73/xbo2Hj2FVbdZ76mZSf7yGDzYUevggPTcJ2tmn4y/06JRLmINy4aHzEB/1FSizJVy+0VH8BQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>SPK-Promethee</title>
    <!-- File CSS Tambahan -->
    <link rel="stylesheet" type="text/css" href="{{ asset('Assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('Assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/css/templatemo-softy-pinko.css') }}">  
</head>

<body>
    <!-- ***** Mulai Preloader ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- ***** Akhir Preloader ***** -->

    <!-- ***** Mulai Area Header ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Akhir Logo ***** -->
                        <!-- ***** Mulai Menu ***** -->
                        <ul class="nav">
                            <li><a href="#welcome" class="active">Beranda</a></li>
                            <li><a href="#features">Tentang</a></li>
                            <li><a href="#work-process">Panduan</a></li>
                            <li><a href="{{ route('signIn') }}">Login</a></li>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Akhir Menu ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Akhir Area Header ***** -->

    <!-- ***** Mulai Area Welcome ***** -->
    <div class="welcome-area" id="welcome">
        <!-- ***** Mulai Teks Header ***** -->
        <div class="header-text">
            <div class="container">
                <div class="row">
                    <div class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-sm-12">
                        <h1>SPK METODE <strong>PROMETHEE </strong><br>cocok untuk <strong>Pemilihan Guru Terbaik.</strong></h1>
                        <p>Website ini membantu Anda untuk menemukan pilihan guru terbaik, perangkingan ataupun pemilihan.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- ***** Akhir Teks Header ***** -->
    </div>
    <!-- ***** Akhir Area Welcome ***** -->

    <!-- ***** Mulai Fitur Kecil ***** -->
    <section class="section home-feature">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <!-- ***** Mulai Item Fitur Kecil ***** -->
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
                            <div class="features-small-item">
                                <div class="icon">
                                    <i><img src="{{ asset('assets/Img/featured-item-03.png') }}" alt=""></i>
                                </div>
                                <h5 class="features-title">Keamanan Data</h5>
                                <p>Kami menjamin, data Anda aman dan tidak akan bisa dilihat oleh pengguna lainnya.</p>
                            </div>
                        </div>
                        <!-- ***** Akhir Item Fitur Kecil ***** -->

                        <!-- ***** Mulai Item Fitur Kecil ***** -->
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.4s">
                            <div class="features-small-item">
                                <div class="icon">
                                    <i><img src="{{ asset('assets/Img/featured-item-01.png') }}" alt=""></i>
                                </div>
                                <h5 class="features-title">Perhitungan SPK</h5>
                                <p>Perhitungan yang kami gunakan yaitu Metode Promethee (Preference Ranking Organization Method for Enrichment Evaluation).</p>
                            </div>
                        </div>
                        <!-- ***** Akhir Item Fitur Kecil ***** -->

                        <!-- ***** Mulai Item Fitur Kecil ***** -->
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.6s">
                            <div class="features-small-item">
                                <div class="icon">
                                    <i><img src="{{ asset('assets/Img/featured-item-02.png') }}" alt=""></i>
                                </div>
                                <h5 class="features-title">Login Multi Platform</h5>
                                <p>Anda bisa login dengan menggunakan akun Google atau Facebook.</p>
                            </div>
                        </div>
                        <!-- ***** Akhir Item Fitur Kecil ***** -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Akhir Fitur Kecil ***** -->

    <!-- ***** Mulai Item Fitur Besar ***** -->
    <section class="section padding-top-70 padding-bottom-0" id="features">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                    <img src="{{ asset('assets/Img/left-image.png') }}" class="rounded img-fluid d-block mx-auto" alt="App">
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
                    <div class="left-heading">
                        <h2 class="section-title">Apa itu SPK-Promethee</h2>
                    </div>
                    <div class="left-text">
                        <p>Website Sistem Informasi dan Pendukung Keputusan Pemilihan Guru Terbaik dan perangkingan Metode Promethee. Sistem ini sudah sangat otomatis jika menambah kriteria, perubahan bobot, metode Promethee akan secara otomatis mengikuti kriteria untuk menemukan hasil akhir yang tepat.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="hr"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Akhir Item Fitur Besar ***** -->

    <!-- ***** Mulai Home Parallax ***** -->
    <section class="mini" id="work-process">
        <div class="mini-content">
            <div class="container">
                <div class="row">
                    <div class="offset-lg-3 col-lg-6">
                        <div class="info">
                            <h1>Panduan Perhitungan</h1>
                            <p>Metode Promethee yaitu metode pengambilan keputusan multikriteria dengan ide dasarnya alternatif yang dipilih memiliki jarak terdekat dengan solusi ideal positif dan memiliki jarak terjauh dari solusi ideal negatif.</p>
                        </div>
                    </div>
                </div>

                <!-- ***** Mulai Mini Box ***** -->
                <div class="row">
                    <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                        <a href="#" class="mini-box">
                            <i><img src="{{ asset('assets/Img/work-process-item-01.png') }}"alt=""></i>
                            <strong>Login</strong>
                            <span>Tentu anda harus Login Terlebih dahulu.</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                        <a href="#" class="mini-box">
                            <i><img src="{{ asset('assets/Img/work-process-item-01.png') }}" alt=""></i>
                            <strong>Data Kriteria</strong>
                            <span>Membuat data kriteria sesuai keinginan.</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                        <a href="#" class="mini-box">
                            <i><img src="{{ asset('assets/Img/work-process-item-01.png') }}"alt=""></i>
                            <strong>Data Alternatif</strong>
                            <span>Membuat Data Alternatif sesuai keinginan.</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                        <a href="#" class="mini-box">
                            <i><img src="{{ asset('assets/Img/work-process-item-01.png') }}" alt=""></i>
                            <strong>Penilaian</strong>
                            <span>Memberi penilaian dari 2 data tadi.</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                        <a href="#" class="mini-box">
                            <i><img src="{{ asset('assets/Img/work-process-item-01.png') }}" alt=""></i>
                            <strong>Perhitungan</strong>
                            <span>Sistem otomatis melakukan menghitung.</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                        <a href="#" class="mini-box">
                            <i><img src="{{ asset('assets/Img/work-process-item-01.png') }}" alt=""></i>
                            <strong>Ranking</strong>
                            <span>Hasil akhir Perhitungan yang ditentukan.</span>
                        </a>
                    </div>
                </div>
                <!-- ***** Akhir Mini Box ***** -->
            </div>
        </div>
    </section>
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    
                </div>
            </div>        
            <div class="row">
                <div class="col-lg-12">
                    <p class="copyright">&copy 2025 | Reposy By : Fahrizal Pratama</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Script JavaScript -->
    <script src="{{ asset('assets/js/jquery-2.1.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ asset('assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/js/imgfix.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
</body>
</html>
