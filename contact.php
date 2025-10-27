<!DOCTYPE html>
<html lang="en">

<head>
    <title>Contact Us- Siri Polymers</title>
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
        <div class="inner-subbanner position-relative">
            <img src="./assets/image/banner/banner-1.webp" class="img-fluid subbanner" alt="">

            <div class="sub-banner-overlay">
                <img src="./assets/image/about/bg-grass.png" class="img-fluid" alt="">
            </div>

            <!-- Breadcrumbs -->
            <div class="breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                    </ol>
                </nav>
            </div>

        </div>
    </section>

    <!-- contact form section -->
    <section>
        <div class="inner-contact-from">
            <div class="container">
                <div class="row row-line align-items-center">
                    <div class="col-lg-5 col-md-6 col-sm-12 ">
                        <div class="contact-form-head">
                            <h3 class="small-head ">Get in Touch</h3>
                            <h2 class="sub-head">We’re Here to Help – Anytime, Anywhere!</h2>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-6 col-sm-12">
                        <div class="contact-form-head-left">
                            <p>
                                Have questions or need solutions? At Siri Polymers, we’re here to help with product inquiries, technical support, and partnerships. Our team ensures timely, personalized service to build lasting relationships with our customers.
                            </p>


                        </div>
                    </div>
                </div>

                <div class="row contact-section">
                    <!-- Left: Contact Details -->
                    <div class="col-lg-5 col-md-6 col-sm-12 info-contact">
                        <h3 class="contact-title">Get in Touch</h3>
                        <p class="contact-desc">We’re here to help! Reach us anytime.</p>
                        <ul class="contact-list">
                            <li><i class="bi bi-geo-alt-fill"></i><a href=""> 123, Main Road, Hyderabad, India </a></li>
                            <li><i class="bi bi-telephone-fill"></i> <a href="tel:+919999888777">+91 99998 88777</a></li>
                            <li><i class="bi bi-envelope-fill"></i> <a href="mailto:info@siripolymers.com">info@siripolymers.com</a></li>
                        </ul>
                        <div class="contact-social d-flex  mt-4 justify-content-center mt-3">
                            <a href="#" class="social-icon facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-icon twitter"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="social-icon instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="social-icon linkedin"><i class="bi bi-linkedin"></i></a>
                        </div>

                    </div>

                    <!-- Right: Inquiry Form -->
                    <div class="col-lg-5 col-md-6 col-sm-12 contact-form">
                        <h3 class="form-title">Send Us a Message</h3>

                        <form id="contact-main">
                            <div class="mb-3">
                                <input type="text" id="name" class="form-control" placeholder="Your Name">
                                <small id="name-error" class="error-message text-danger"></small>
                            </div>
                            <div class="mb-3">
                                <input type="email" id="email" class="form-control" placeholder="Your Email">
                                <small id="email-error" class="error-message text-danger"></small>
                            </div>
                            <div class="mb-3">
                                <input type="tel" id="phone" class="form-control" placeholder="Your Phone">
                                <small id="phone-error" class="error-message text-danger"></small>
                            </div>
                            <div class="mb-3">
                                <input type="text" id="subject" class="form-control" placeholder="Subject">
                                <small id="subject-error" class="error-message text-danger"></small>
                            </div>
                            <div class="mb-3">
                                <textarea id="message" class="form-control" rows="4" placeholder="Your Message"></textarea>
                                <small id="message-error" class="error-message text-danger"></small>
                            </div>
                            <button type="submit" class="btn-submit">
                                Send Message <i class="bi bi-arrow-right-circle-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="contact-overlay-right">
                <img src="./assets/image/about/tree-right.png" class="img-fluid" alt="">
            </div>

        </div>
    </section>

    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d125322.51348852203!2d76.88466175880306!3d11.01395774177364!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba859af2f971cb5%3A0x2fc1c81e183ed282!2sCoimbatore%2C%20Tamil%20Nadu!5e0!3m2!1sen!2sin!4v1752488197410!5m2!1sen!2sin" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    <!-- footer -->
    <?php include('./includes/footer.php'); ?>

    <!-- script -->
    <?php include('./includes/script.php'); ?>

    <!-- form -->
    <script>
        document.getElementById('contact-main').addEventListener('submit', function(event) {
            event.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Sending... <i class="bi bi-arrow-repeat"></i>';

            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

            let isValid = true;
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();

            if (name === '') {
                document.getElementById('name-error').textContent = 'Name is required';
                isValid = false;
            }
            if (phone === '' || !/^\d{10,15}$/.test(phone)) {
                document.getElementById('phone-error').textContent = 'Invalid phone number (10-15 digits)';
                isValid = false;
            }
            if (email === '' || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                document.getElementById('email-error').textContent = 'Invalid email format';
                isValid = false;
            }
            if (subject === '') {
                document.getElementById('subject-error').textContent = 'Subject is required';
                isValid = false;
            }
            if (message === '') {
                document.getElementById('message-error').textContent = 'Message is required';
                isValid = false;
            }

            if (!isValid) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Send Message <i class="bi bi-arrow-right-short"></i>';
                return;
            }

            const formData = new FormData(this);

            fetch('mail.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    Toastify({
                        text: data.message,
                        duration: 4000,
                        gravity: 'top',
                        position: 'right',
                        backgroundColor: data.status === 'success' ? 'green' : 'red'
                    }).showToast();

                    if (data.status === 'success') {
                        this.reset();
                    }
                })
                .catch(() => {
                    Toastify({
                        text: 'Error submitting form',
                        duration: 4000,
                        gravity: 'top',
                        position: 'right',
                        backgroundColor: 'red'
                    }).showToast();
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Send Message <i class="bi bi-arrow-right-short"></i>';
                });
        });
    </script>

</body>

</html>