<header>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Preloader -->
    <!-- <div id="preloader">
        <div class="ping"></div>
    </div>  -->
    
    <!-- click to top btn -->
    <button class="back-to-top-green" aria-label="Back to Top">
        <svg viewBox="0 0 24 24" width="20" height="20">
            <path fill="currentColor" d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z" />
        </svg>
    </button>

    <div class="header-warp container ">

        <!-- Top Bar -->
        <div class="top-bar ">
            <div class="container ">
                <div class="inner-topbar">

                    <div class="contact-info">
                        <a href=""> <i class="bi bi-envelope-fill"></i> Shreepoly@gmail.com</a>
                        <a href=""> <i class="bi bi-geo-alt-fill ms-3"></i> Coimbatore, Tamilnadu - 654254</a>
                        <a href=""> <i class="bi bi-telephone-fill ms-3"></i> +91 9876543210</a>
                    </div>
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

            </div>
        </div>

        <!-- Main Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="/assets/image/siri-polymer.webp" alt="Siri polymer" class="img-fluid">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNav">
                    <span class="navbar-toggler-icon"></span>
                </button>


                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                        <li class="nav-item">
                            <a class="btn reach-us-btn ms-3" href="#">Reach Us <i class="bi bi-arrow-right"></i></a>
                        </li>
                    </ul>

                </div>
            </div>
        </nav>


    </div>

    <!-- Offcanvas for Mobile -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNav">
        <div class="offcanvas-header">
            <a href="index.php">
                <img src="/assets/image/logo-footer.png" class="img-fluid" alt="Siri Polymer">
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <!-- Navigation Links -->
            <ul class="navbar-nav mb-4">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="bi bi-house-door-fill me-2"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        <i class="bi bi-info-circle-fill me-2"></i> About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="product.php">
                        <i class="bi bi-box-seam-fill me-2"></i> Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">
                        <i class="bi bi-telephone-fill me-2"></i> Contact Us
                    </a>
                </li>
            </ul>

            <!-- Contact Details -->
            <div class="offcanvas-contact mt-auto pt-4 border-top">
                <p class="mb-2">
                    <i class="bi bi-geo-alt-fill me-2 "></i>
                    <span>123 Polymer Street, Industrial Area<br>Coimbatore, Tamil Nadu - 641062</span>
                </p>
                <p class="mb-2">
                    <i class="bi bi-telephone-fill me-2 "></i>
                    <a href="tel:+919876543210" class="text-decoration-none text-dark">+91 9876543210</a>
                </p>
                <p class="mb-3">
                    <i class="bi bi-envelope-fill me-2"></i>
                    <a href="mailto:Shreepoly@gmail.com" class="text-decoration-none text-dark">Shreepoly@gmail.com</a>
                </p>
                <div class="offcanvas-contact d-flex justify-content-center mt-auto pt-4 border-top">
                    <div class="social-icons">
                        <a href="#" class="me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-twitter-x fs-5"></i></a>
                        <a href="#"><i class="bi bi-youtube fs-5"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</header>

