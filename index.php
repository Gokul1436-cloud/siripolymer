<!DOCTYPE html>
<html lang="en">

<head>
    <title>Home - Siri Polymers</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="./assets/image/favicon.png" sizes="32x32">
    <link rel="icon" type="image/png" href="./assets/image/favicon.png" sizes="16x16">
    <link rel="apple-touch-icon" href="./assets/image/favicon.png">
    <link rel="shortcut icon" href="./assets/image/favicon.png" type="image/x-icon">

    <?php include('./includes/head.php'); ?>

</head>

<body>

    <!-- header -->
    <?php include('./includes/header.php'); ?>

    <!-- banner section -->
    <section>
        <div class="inner-banner">

            <div class="hero-carousel owl-carousel">

                <!-- Slide 1 -->
                <div class="slide " style="background-image: url('./assets/image/banner/banner-1.webp');">
                    <div class="slide-content container">
                        <h3>Welcome to Green Fields</h3>
                        <h4>Pure Agriculture, Pure Future</h4>
                        <p>We believe in cultivating healthy crops with eco-friendly practices that ensure a sustainable tomorrow.</p>
                        <div class="btn-group">
                            <a href="product.php" class="btn-1">Explore More</a>
                            <a href="contact.php" class="btn-2">Start Today!</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="slide" style="background-image: url('./assets/image/banner/banner-2.webp');">
                    <div class="slide-content container">
                        <h3>Grow Naturally With Us</h3>
                        <h4>Empowering Sustainable Farming</h4>
                        <p>Join hands to adopt innovative agricultural solutions that protect nature and grow your yield.</p>
                        <div class="btn-group">
                            <a href="product.php" class="btn-1">Explore</a>
                            <a href="contact.php" class="btn-2">Start Today!</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="slide" style="background-image: url('./assets/image/banner/banner-3.webp');">
                    <div class="slide-content container">
                        <h3>Nurture Your Growth</h3>
                        <h4>Greener Choices. Greater Impact.</h4>
                        <p>Innovate and thrive with our modern farming techniques built for a cleaner and greener environment.</p>
                        <div class="btn-group">
                            <a href="product.php" class="btn-1">Discover More</a>
                            <a href="contact.php" class="btn-2">Get Started</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Custom Nav Buttons -->
            <button class="custom-nav-btn prev">❮</button>
            <button class="custom-nav-btn next">❯</button>
        </div>
    </section>

    <!-- about us section -->
    <section>
        <div class="inner-about">
            <div class="container">

                <div class="row">
                    <div class="col-lg-6 col-md-12 col-sm-12 d-flex justify-content-center align-item-center mt-3">
                        <div class="about-left " data-aos="flip-up">
                            <div class="img-1">
                                <img src="./assets/image/home/about-1.webp" class="img-fluid" alt="">
                            </div>
                            <div class="img-2">
                                <img src="./assets/image/home/about-2.webp" class="img-fluid" alt="">
                            </div>
                            <div class="Counter">
                                <h2>
                                    <span>20+</span>
                                    years of Industry <strong> Experience </strong>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 d-flex mt-3">
                        <div class="about-right flex-full">
                            <h3 data-aos="fade-up" data-aos-delay="300" data-aos-duration="400">About Siri Polymers</h3>
                            <h2 data-aos="fade-up" data-aos-delay="400" data-aos-duration="400">Empowering Agriculture Through Innovation</h2>
                            <p data-aos="fade-up" data-aos-delay="500" data-aos-duration="400">Established in 2000 and headquartered in Hyderabad, Siri Polymers is a trusted name in
                                the agricultural industry, specializing in drip irrigation solutions that enhance water efficiency and boost crop yields. </p>
                            <p data-aos="fade-up" data-aos-delay="600" data-aos-duration="400">With over two decades of experience, Siri Polymers has been at the forefront of driving
                                sustainable farming practices through technologically advanced, durable, and cost-effective irrigation systems. Our commitment to quality, customer
                                satisfaction, and continuous innovation has earned us a strong presence in the agri-tech landscape.</p>
                            <div class="click-btn" data-aos="fade-up" data-aos-delay="600" data-aos-duration="400">
                                <a href="about.php">Read More <i class="bi bi-arrow-right-short"></i></a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product section -->
    <section>
        <div class="inner-product">
            <div class="container">
                <div class="product-head text-center">
                    <h3 class="small-head" data-aos="fade-up" data-aos-delay="300" data-aos-duration="600">Our Products</h3>
                    <h2 class="sub-head" data-aos="fade-up" data-aos-delay="300" data-aos-duration="400">Organic Products</h2>
                </div>

                <?php
                $jsonFile = __DIR__ . '/jsons/product.json';
                if (file_exists($jsonFile)) {
                    $jsonData = file_get_contents($jsonFile);
                    $products = json_decode($jsonData, true);
                    if ($products) {
                        $productChunks = array_chunk($products, 2);
                ?>
                        <div class="owl-carousel owl-theme product-carousel">
                            <?php foreach ($productChunks as $chunk) : ?>
                                <div class="product-card text-center p-3">
                                    <div class="product-warp">
                                        <?php foreach ($chunk as $product) : ?>
                                            <div class="product mt-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="3000">
                                                <div class="img">
                                                    <a href="<?php echo htmlspecialchars($product['link']); ?>">
                                                        <img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['title']); ?>">
                                                    </a>
                                                </div>
                                                <h4><?php echo htmlspecialchars($product['title']); ?></h4>
                                                <div class="product-link">
                                                    <a href="<?php echo htmlspecialchars($product['link']); ?>">
                                                        Enquiry
                                                    </a>
                                                </div>

                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                <?php
                    } else {
                        echo "<p>No product data found in JSON.</p>";
                    }
                } else {
                    echo "<p>Products JSON file not found.</p>";
                }
                ?>

                <!-- Custom Navigation -->
                <div class="testimonial-nav d-flex justify-content-center align-items-center mt-3">
                    <button class="prev-btn prev-btn1   btn btn-outline-dark me-2"><i class="bi bi-chevron-left"></i></button>
                    <div class="custom-dots"></div>
                    <button class="next-btn next-btn btn btn-outline-dark ms-2"><i class="bi bi-chevron-right"></i></button>
                </div>
                <div class="link-product d-flex justify-content-end">
                    <a href="product.php">Explore More <i class="bi bi-arrow-right-short"></i></a>
                </div>
            </div>

        </div>
    </section>

    <!-- our works -->
    <section>
        <div class="work-inner">
            <div class="container">
                <div class="work-head">
                    <h3 class="small-head" data-aos="fade-up" data-aos-delay="300" data-aos-duration="400">Our Work</h3>
                    <h2 class="sub-head" data-aos="fade-up" data-aos-delay="400" data-aos-duration="400">We are an Expert in This Field</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-6 mt-3 d-flex justify-content-center" data-aos="flip-down">
                        <div class="item flex-full">
                            <div class="work-img">
                                <img src="./assets/image/icon/img-6.webp" class="img-fluid" alt="">
                            </div>
                            <div class="work-content">
                                <h2 class="counter1" data-target="26000" data-suffix="K">>0</h2>
                                <p>Happy Clients</p>
                            </div>

                        </div>

                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-6 mt-3 d-flex justify-content-center" data-aos="flip-down">
                        <div class="item flex-full">
                            <div class="work-img">
                                <img src="./assets/image/icon/img-7.webp" class="img-fluid" alt="">
                            </div>
                            <div class="work-content">
                                <h2 class="counter1" data-target="700" data-suffix="+">>0</h2>
                                <p>Hectares Completed</p>
                            </div>

                        </div>

                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6 mt-3 d-flex justify-content-center" data-aos="flip-down">
                        <div class="item flex-full">
                            <div class="work-img">
                                <img src="./assets/image/icon/img-8.webp" class="img-fluid " alt="">
                            </div>
                            <div class="work-content">
                                <h2 class="counter1" data-target="200" data-suffix="+">>0</h2>
                                <p>Dealers</p>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Do -->
    <section>
        <div class="do-inner">
            <div class="container">
                <div class="do-header text-center">
                    <h3 class="small-head">What We're Doing</h3>
                    <h2 class="sub-head">Our Core Values</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <div class="item">
                            <div class="item-img">
                                <img src="./assets/image/icon/img-4.webp" alt="" class="img-fluid">
                            </div>
                            <div class="item-content">
                                <h4>Integrity</h4>
                                <p>Honest, transparent dealings with all stakeholders.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-4" data-aos="zoom-in" data-aos-delay="400">
                        <div class="item">
                            <div class="item-img">
                                <img src="./assets/image/icon/img-2.webp" alt="" class="img-fluid">
                            </div>
                            <div class="item-content">
                                <h4>Innovation</h4>
                                <p>Con nuous R&D for be er performance and sustainability
                                <p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-4" data-aos="zoom-in" data-aos-delay="500">
                        <div class="item">
                            <div class="item-img">
                                <img src="./assets/image/icon/img-5.webp" alt="" class="img-fluid">
                            </div>
                            <div class="item-content">
                                <h4>Customer</h4>
                                <p>Solu ons tailored to farmers' real-world challenges</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-4" data-aos="zoom-in" data-aos-delay="600">
                        <div class="item">
                            <div class="item-img">
                                <img src="./assets/image/icon/img-1.webp" alt="" class="img-fluid">
                            </div>
                            <div class="item-content">
                                <h4>Quality First</h4>
                                <p>Uncompromising standards in design and manufacturing</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-4" data-aos="zoom-in" data-aos-delay="700">
                        <div class="item">
                            <div class="item-img">
                                <img src="./assets/image/icon/img-3.webp" alt="" class="img-fluid">
                            </div>
                            <div class="item-content">
                                <h4>Sustainability</h4>
                                <p>Promo ng water conservation and eco-friendly practices</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="do-overlay">
                <img src="./assets/image/home/do-overlay.png" class="img-fluid" alt="">
            </div>
        </div>

    </section>

    <!-- testimonial section -->
    <section>
        <div class="inner-testimonial position-relative">
            <div class="container">
                <div class="-head-testimonial text-center mb-4">
                    <h3 class="small-head" data-aos="zoom-in" data-aos-delay="300">Testimonial</h3>
                    <h2 class="sub-head" data-aos="zoom-in" data-aos-delay="400">What Our Client Says</h2>
                </div>
                <!-- Testimonial Carousel -->
                <div class="testimonial-carousel owl-carousel owl-theme" data-aos="zoom-in" data-aos-delay="600">
                    <!-- Item 1 -->
                    <div class="testimonial-card">
                        <div class="testimonial-head">
                            <div>
                                <img src="./assets/image/testimonial/profile-1.png" class="img-fluid" alt="Akalya">
                            </div>
                            <div>
                                <h4>Akalya</h4>
                                <p>Farmer</p>
                            </div>
                        </div>
                        <div class="testimonial-content">
                            <p>"I would recommend Siri Polymers irrigation system to anyone trying to grow their business. It has saved me so much time!"</p>
                        </div>
                        <div class="testimonial-overlay-1">
                            <img src="./assets/image/testimonial/vector-1.png" class="img-fluid" alt="">
                        </div>
                        <div class="testimonial-overlay-2">
                            <img src="./assets/image/testimonial/vector-2.png" class="img-fluid" alt="">
                        </div>
                    </div>
                    <!-- Item 2 -->
                    <div class="testimonial-card">
                        <div class="testimonial-head">
                            <div>
                                <img src="./assets/image/testimonial/profile-1.png" class="img-fluid" alt="Benjamin">
                            </div>
                            <div>
                                <h4>Benjamin</h4>
                                <p>Horticulturist</p>
                            </div>
                        </div>
                        <div class="testimonial-content">
                            <p>"Excellent service and reliable products. Siri Polymers has been a game-changer for our farm."</p>
                        </div>
                        <div class="testimonial-overlay-1">
                            <img src="./assets/image/testimonial/vector-1.png" class="img-fluid" alt="">
                        </div>
                        <div class="testimonial-overlay-2">
                            <img src="./assets/image/testimonial/vector-2.png" class="img-fluid" alt="">
                        </div>
                    </div>
                    <!-- Item 3 -->
                    <div class="testimonial-card">
                        <div class="testimonial-head">
                            <div>
                                <img src="./assets/image/testimonial/profile-1.png" class="img-fluid" alt="Catherine">
                            </div>
                            <div>
                                <h4>Catherine</h4>
                                <p>Agronomist</p>
                            </div>
                        </div>
                        <div class="testimonial-content">
                            <p>"Their irrigation systems are incredibly efficient. Our yield improved by 30% in just one season."</p>
                        </div>
                        <div class="testimonial-overlay-1">
                            <img src="./assets/image/testimonial/vector-1.png" class="img-fluid" alt="">
                        </div>
                        <div class="testimonial-overlay-2">
                            <img src="./assets/image/testimonial/vector-2.png" class="img-fluid" alt="">
                        </div>
                    </div>
                    <!-- Item 4 -->
                    <div class="testimonial-card">
                        <div class="testimonial-head">
                            <div>
                                <img src="./assets/image/testimonial/profile-1.png" class="img-fluid" alt="David">
                            </div>
                            <div>
                                <h4>David</h4>
                                <p>Greenhouse Owner</p>
                            </div>
                        </div>
                        <div class="testimonial-content">
                            <p>"Siri Polymers has outstanding customer service. They guided us through every step of installation."</p>
                        </div>
                        <div class="testimonial-overlay-1">
                            <img src="./assets/image/testimonial/vector-1.png" class="img-fluid" alt="">
                        </div>
                        <div class="testimonial-overlay-2">
                            <img src="./assets/image/testimonial/vector-2.png" class="img-fluid" alt="">
                        </div>
                    </div>
                    <!-- Item 5 -->
                    <div class="testimonial-card">
                        <div class="testimonial-head">
                            <div>
                                <img src="./assets/image/testimonial/profile-1.png" class="img-fluid" alt="Elizabeth">
                            </div>
                            <div>
                                <h4>Elizabeth</h4>
                                <p>Landscape Designer</p>
                            </div>
                        </div>
                        <div class="testimonial-content">
                            <p>"High-quality products and timely delivery. I highly recommend them for all agricultural needs."</p>
                        </div>
                        <div class="testimonial-overlay-1">
                            <img src="./assets/image/testimonial/vector-1.png" class="img-fluid" alt="">
                        </div>
                        <div class="testimonial-overlay-2">
                            <img src="./assets/image/testimonial/vector-2.png" class="img-fluid" alt="">
                        </div>
                    </div>
                </div>
                <!-- Custom Navigation -->
                <div class="testimonial-nav ">
                    <button class="prev-btn"><i class="bi bi-chevron-left"></i></button>
                    <div class="custom-dots"></div>
                    <button class="next-btn"><i class="bi bi-chevron-right"></i></button>
                </div>
            </div>
            <!-- Decorative Overlay -->
            <div class="testimonial-overlay">
                <img src="./assets/image/home/testimonial-overlay.png" class="img-fluid" alt="Decorative overlay">
            </div>
        </div>
    </section>

    <!-- form secrion -->
    <section>
        <div class="inner-form">
            <div class="form-content ">
                <div class="form-head">
                    <h2>Enquiry</h2>
                    <p>Your email address will not be published. Required fields are marked *</p>
                </div>
                <form id="contact-main" class="p-4 rounded">
                    <div class="row mb-1">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <input type="text" class="form-control" id="name" placeholder="Your Name">
                            <div id="name-error" class="error-message text-danger small mt-1"></div>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" id="email" placeholder="Your Email">
                            <div id="email-error" class="error-message text-danger small mt-1"></div>
                        </div>
                    </div>
                    <div class="row mb-1">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <input type="tel" class="form-control" id="phone" placeholder="Your Phone Number">
                            <div id="phone-error" class="error-message text-danger small mt-1"></div>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="subject" placeholder="Subject">
                            <div id="subject-error" class="error-message text-danger small mt-1"></div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <textarea class="form-control" id="message" rows="5" placeholder="Your Message"></textarea>
                        <div id="message-error" class="error-message text-danger small mt-1"></div>
                    </div>

                    <div class="form-btn text-end">
                        <button type="submit">Send Message <i class="bi bi-arrow-right-short"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- footer -->
    <?php include('./includes/footer.php'); ?>

    <!-- script -->
    <?php include('./includes/script.php'); ?>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

</body>

</html>

