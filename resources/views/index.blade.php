<resources>
    <views>
        <dashboard class="index.blade.php"></dashboard>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="utf-8">
            <meta content="width=device-width, initial-scale=1.0" name="viewport">
            <title>Portal New</title>
            <meta name="description" content="">
            <meta name="keywords" content="">

            <!-- Favicons -->
            <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
            <link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon.png') }}">

            <!-- FontAwesome -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
            <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>

            <!-- Fonts -->
            <link href="https://fonts.googleapis.com" rel="preconnect">
            <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
            <link
                href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap"
                rel="stylesheet">

            <!-- Vendor CSS Files -->
            <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
            <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
            <link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}">
            <link rel="stylesheet" href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}">
            <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">

            <!-- Main CSS File -->
            <link rel="stylesheet" href="{{ asset('css/main.css') }}">

        </head>



        <body class="index-page">

            <header id="header" class="header d-flex align-items-center fixed-top">
                <div
                    class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

                    <a href="#" class="logo d-flex align-items-center">
                        <!-- Uncomment the line below if you also wish to use an image logo -->
                        <!-- <img src="assets/img/logo.png" alt=""> -->
                        <h1 id="animatedText"></h1>

                        <style>
                            /* Efek Mesin Tik */
                            #animatedText.typing {
                                font-size: 2em;
                                font-weight: bold;
                                color: rgb(255, 255, 255);
                                text-align: center;
                                border-right: 2px solid black;
                                white-space: nowrap;
                                overflow: hidden;
                            }

                            /* Efek Gelombang */
                            .wave span {
                                display: inline-block;
                                font-weight: bold;
                                color: rgb(255, 255, 255);
                                text-align: center;
                                animation: wave 1.5s infinite ease-in-out;
                            }

                            @keyframes wave {

                                0%,
                                100% {
                                    transform: translateY(0);
                                }

                                50% {
                                    transform: translateY(-10px);
                                }
                            }

                            .wave span:nth-child(1) {
                                animation-delay: 0s;
                            }

                            .wave span:nth-child(2) {
                                animation-delay: 0.1s;
                            }

                            .wave span:nth-child(3) {
                                animation-delay: 0.2s;
                            }

                            .wave span:nth-child(4) {
                                animation-delay: 0.3s;
                            }

                            .wave span:nth-child(5) {
                                animation-delay: 0.4s;
                            }

                            .wave span:nth-child(6) {
                                animation-delay: 0.5s;
                            }

                            /* Efek Split Open */
                            @keyframes splitOpen {
                                0% {
                                    letter-spacing: -20px;
                                    opacity: 0;
                                }

                                50% {
                                    letter-spacing: 5px;
                                    opacity: 1;
                                }

                                100% {
                                    letter-spacing: 0px;
                                }
                            }

                            .split {
                                font-size: 2em;
                                font-weight: bold;
                                color: rgb(255, 255, 255);
                                text-align: center;
                                animation: splitOpen 2s ease-in-out infinite alternate;
                            }
                        </style>

                        <script>
                            const text = "Portal STAIMA Al-Hikam Malang";
                            const textElement = document.getElementById("animatedText");
                            let currentEffect = 0; // Index untuk efek animasi

                            function startTypingEffect() {
                                let i = 0;
                                textElement.className = "typing";
                                textElement.innerHTML = ""; // Kosongkan teks

                                function typeWriter() {
                                    if (i < text.length) {
                                        textElement.innerHTML += text.charAt(i);
                                        i++;
                                        setTimeout(typeWriter, 100);
                                    } else {
                                        setTimeout(switchEffect, 5000); // Pindah ke efek berikutnya
                                    }
                                }
                                typeWriter();
                            }

                            function startWaveEffect() {
                                textElement.className = "wave";
                                textElement.innerHTML = text.split("").map(letter => `<span>${letter}</span>`).join("");
                                setTimeout(switchEffect, 5000); // Pindah ke efek berikutnya
                            }

                            function startSplitEffect() {
                                textElement.className = "split";
                                textElement.innerHTML = text;
                                setTimeout(switchEffect, 5000); // Pindah ke efek berikutnya
                            }

                            function switchEffect() {
                                currentEffect = (currentEffect + 1) % 3; // Pindah ke efek berikutnya
                                if (currentEffect === 0) {
                                    startTypingEffect();
                                } else if (currentEffect === 1) {
                                    startWaveEffect();
                                } else if (currentEffect === 2) {
                                    startSplitEffect();
                                }
                            }

                            switchEffect(); // Mulai animasi dari efek pertama
                        </script>

                        </style>


                    </a>

                    <nav id="navmenu" class="navmenu">
                        <ul>
                            @auth
                                <li><a href="{{ route('list') }}">List Portal</a></li>
                                <li><a href="{{ route('staima') }}">STAIMA</a></li>
                                <li><a href="{{ route('pesma') }}">PESMA</a></li>
                                <li><a href="{{ route('tk') }}">TK</a></li>
                                <li><a href="{{ route('kbih') }}">KBIH</a></li>
                                <li><a href="{{ route('koperasi') }}">KOPERASI</a></li>
                            @else
                                <li><a href="{{ route('staima') }}">STAIMA</a></li>
                                <li><a href="{{ route('pesma') }}">PESMA</a></li>
                                <li><a href="{{ route('tk') }}">TK</a></li>
                                <li><a href="{{ route('kbih') }}">KBIH</a></li>
                                <li><a href="{{ route('koperasi') }}">KOPERASI</a></li>
                            @endauth
                            @auth
                                <li class="scroll-to-section">
                                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-primary">Logout</button>
                                    </form>
                                </li>
                            @endauth
                        </ul>
                        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                    </nav>

                </div>
            </header>

            <main class="main">

                <!-- Hero Section -->
                <section id="hero" class="hero section dark-background">
                    <img src="{{ asset('css/img/hero-bg-2.jpg') }}" alt="" class="hero-bg">

                    <div class="container">
                        <div class="row gy-4 justify-content-between">
                            <div class="col-lg-4 order-lg-last hero-img" data-aos="zoom-out" data-aos-delay="100">
                                <img src="assets/img/favicon.png" class="img-fluid animated" alt="">
                            </div>

                            <div class="col-lg-6  d-flex flex-column justify-content-center" data-aos="fade-in">
                                @auth
                                    <h1><span>Admin Portal</span> STAIMA Al-Hikam Malang</h1>
                                @else
                                    <h1><span>Portal</span> STAIMA Al-Hikam Malang</h1>
                                @endauth
                                <p>Portal Resmi STAIMA Al-Hikam</p>
                                <div class="d-flex">
                                    <a href="#about" class="btn-get-started">Masuk Halaman Beranda</a>
                                    <a href="https://youtu.be/Ec3VlA3tAV8?si=hjcbDuuycjrHzsJB"
                                        class="glightbox btn-watch-video d-flex align-items-center"><i
                                            class="bi bi-play-circle"></i><span>Watch
                                            Video</span></a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
                        <defs>
                            <path id="wave-path"
                                d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"></path>
                        </defs>
                        <g class="wave1">
                            <use xlink:href="#wave-path" x="50" y="3"></use>
                        </g>
                        <g class="wave2">
                            <use xlink:href="#wave-path" x="50" y="0"></use>
                        </g>
                        <g class="wave3">
                            <use xlink:href="#wave-path" x="50" y="9"></use>
                        </g>
                    </svg>

                </section><!-- /Hero Section -->

                <!-- About Section -->

                <section id="about" class="about section" style="position: relative; padding: 50px 0;">
                    <!-- Section Title -->
                    <div class="container section-title" data-aos="fade-up">
                        <h2>Portal</h2>
                        <div><span>STAIMA Al-Hikam</span> <span class="description-title">Malang</span></div>
                    </div><!-- End Section Title -->
                    <!-- Background sebagai elemen div -->
                    <div
                        style="
      position: absolute; 
      top: 0; 
      left: 0; 
      width: 100%; 
      height: 100%; 
      background-image: url('/img/hero-bg-2.jpg');
      background-size: cover; 
      background-position: center; 
      background-repeat: no-repeat; 
      z-index: 1; 
      opacity: 0.7;">
                    </div>
                    <div class="container" style="position: relative; z-index: 2;" data-aos="fade-up"
                        data-aos-delay="100">
                        <div class="row align-items-xl-center gy-5">
                            <div class="col-xl-12">
                                <div class="row gy-4 icon-boxes">
                                    <div class="col-md-4" data-aos="fade-down" data-aos-delay="100">
                                        <div class="icon-box"
                                            style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; height: 100%; padding: 60px; border: 1px solid #ddd; border-radius: 10px;">
                                            <i class="fa fa-university"
                                                style="font-size: 40px; margin-bottom: 15px;"></i>
                                            <br>
                                            <h3 style="margin-bottom: 10px;">
                                                <a href="{{ route('staima') }}"
                                                    style="text-decoration: none; color: inherit;">
                                                    STAIMA AL-HIKAM
                                                </a>
                                            </h3>
                                            <p></p>
                                        </div>
                                    </div> <!-- End Icon Box -->

                                    <div class="col-md-4" data-aos="fade-down" data-aos-delay="200">
                                        <div class="icon-box"
                                            style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; height: 100%; padding: 60px; border: 1px solid #ddd; border-radius: 10px;">
                                            <i class="fa fa-building"
                                                style="font-size: 40px; margin-bottom: 15px;"></i>
                                            <br>
                                            <h3 style="margin-bottom: 10px;">
                                                <a href="{{ route('pesma') }}"
                                                    style="text-decoration: none; color: inherit;">
                                                    PESMA AL-HIKAM
                                                </a>
                                            </h3>
                                            <p></p>
                                        </div>
                                    </div> <!-- End Icon Box -->

                                    <div class="col-md-4" data-aos="fade-down" data-aos-delay="300">
                                        <div class="icon-box"
                                            style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; height: 100%; padding: 60px; border: 1px solid #ddd; border-radius: 10px;">
                                            <i class="fa fa-school" aria-hidden="true"
                                                style="font-size: 40px; margin-bottom: 15px;"></i>
                                            <br>
                                            <h3 style="margin-bottom: 10px;">
                                                <a href="{{ route('tk') }}"
                                                    style="text-decoration: none; color: inherit;">
                                                    TK AL-HIKAM
                                                </a>
                                            </h3>
                                            <p></p>
                                        </div>
                                    </div> <!-- End Icon Box -->

                                    <div class="col-md-4" data-aos="fade-down" data-aos-delay="400">
                                        <div class="icon-box"
                                            style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; height: 100%; padding: 60px; border: 1px solid #ddd; border-radius: 10px;">
                                            <i class="fa fa-mosque" style="font-size: 40px; margin-bottom: 15px;"></i>
                                            <br>
                                            <h3 style="margin-bottom: 10px;">
                                                <a href="{{ route('kbih') }}"
                                                    style="text-decoration: none; color: inherit;">
                                                    KBIH AL-HIKAM
                                                </a>
                                            </h3>
                                            <p></p>
                                        </div>
                                    </div> <!-- End Icon Box -->

                                    <div class="col-md-4" data-aos="fade-down" data-aos-delay="500">
                                        <div class="icon-box"
                                            style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; height: 100%; padding: 60px; border: 1px solid #ddd; border-radius: 10px;">
                                            <i class="fa fa-users" style="font-size: 40px; margin-bottom: 15px;"></i>
                                            <br>
                                            <h3 style="margin-bottom: 10px;">
                                                <a href="{{ route('koperasi') }}"
                                                    style="text-decoration: none; color: inherit;">
                                                    KOPERASI AL-HIKAM
                                                </a>
                                            </h3>
                                            <p></p>
                                        </div>
                                    </div> <!-- End Icon Box -->

                                    <div class="col-md-4" data-aos="fade-down" data-aos-delay="600">
                                        <div class="icon-box"
                                            style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; height: 100%; padding: 60px; border: 1px solid #ddd; border-radius: 10px;">
                                            <i class="fa fa-info" style="font-size: 40px; margin-bottom: 15px;"></i>
                                            <br>
                                            <h3 style="margin-bottom: 10px;">
                                                <a href="https://www.example.com"
                                                    style="text-decoration: none; color: inherit;">
                                                    INFORMASI
                                                </a>
                                            </h3>
                                            <p></p>
                                        </div>
                                    </div> <!-- End Icon Box -->

                                </div>
                            </div>

                        </div>
                    </div>

                </section><!-- /About Section -->


                <!-- Gallery Section -->
                <section id="gallery" class="gallery section">

                    <!-- Section Title -->
                    <div class="container section-title" data-aos="fade-up">
                        <h2>Gallery</h2>
                        <div><span>Check Our</span> <span class="description-title">Gallery</span></div>
                    </div><!-- End Section Title -->

                    <div class="container" data-aos="fade-up" data-aos-delay="100">

                        <div class="row g-0">

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-1.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-1.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-2.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-2.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-3.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-3.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-4.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-4.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-5.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-5.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-6.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-6.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-7.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-7.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                            <div class="col-lg-3 col-md-4">
                                <div class="gallery-item">
                                    <a href="assets/img/gallery/gallery-8.jpg" class="glightbox"
                                        data-gallery="images-gallery">
                                        <img src="assets/img/gallery/gallery-8.jpg" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div><!-- End Gallery Item -->

                        </div>

                    </div>

                </section><!-- /Gallery Section -->

            </main>

            <footer id="footer" class="footer dark-background">

                <div class="container footer-top">
                    <div class="row gy-4">
                        <div class="col-lg-4 col-md-6 footer-about">
                            <a href="index.html" class="logo d-flex align-items-center">
                                <span class="sitename">Bootslander</span>
                            </a>
                            <div class="footer-contact pt-3">
                                <p>A108 Adam Street</p>
                                <p>New York, NY 535022</p>
                                <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
                                <p><strong>Email:</strong> <span>info@example.com</span></p>
                            </div>
                            <div class="social-links d-flex mt-4">
                                <a href=""><i class="bi bi-twitter-x"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-3 footer-links">
                            <h4>Useful Links</h4>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">About us</a></li>
                                <li><a href="#">Services</a></li>
                                <li><a href="#">Terms of service</a></li>
                                <li><a href="#">Privacy policy</a></li>
                            </ul>
                        </div>

                        <div class="col-lg-2 col-md-3 footer-links">
                            <h4>Our Services</h4>
                            <ul>
                                <li><a href="#">Web Design</a></li>
                                <li><a href="#">Web Development</a></li>
                                <li><a href="#">Product Management</a></li>
                                <li><a href="#">Marketing</a></li>
                                <li><a href="#">Graphic Design</a></li>
                            </ul>
                        </div>

                        <div class="col-lg-4 col-md-12 footer-newsletter">
                            <h4>Our Newsletter</h4>
                            <p>Subscribe to our newsletter and receive the latest news about our products and services!
                            </p>
                            <form action="forms/newsletter.php" method="post" class="php-email-form">
                                <div class="newsletter-form"><input type="email" name="email"><input
                                        type="submit" value="Subscribe"></div>
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Your subscription request has been sent. Thank you!</div>
                            </form>
                        </div>

                    </div>
                </div>

                <div class="container copyright text-center mt-4">
                    <p>© <span>Copyright</span> <strong class="px-1 sitename">Bootslander</strong> <span>All Rights
                            Reserved</span>
                    </p>
                    <div class="credits">
                        <!-- All the links in the footer should remain intact. -->
                        <!-- You can delete the links only if you've purchased the pro version. -->
                        <!-- Licensing information: https://bootstrapmade.com/license/ -->
                        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
                    </div>
                </div>

            </footer>

            <!-- Scroll Top -->
            <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
                    class="bi bi-arrow-up-short"></i></a>

            <!-- Preloader -->
            <div id="preloader"></div>

            <!-- Vendor JS Files -->
            <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
            <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>
            <script src="{{ asset('vendor/aos/aos.js') }}"></script>
            <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
            <script src="{{ asset('vendor/purecounter/purecounter_vanilla.js') }}"></script>
            <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>

            <!-- Main JS File -->
            <script src="{{ asset('js/main.js') }}"></script>



        </body>

        </html>
