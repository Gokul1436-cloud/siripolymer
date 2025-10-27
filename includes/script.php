<!-- jQuery (needed for Owl Carousel) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap Bundle JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Owl Carousel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Toastify -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<!-- AOS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

<!-- Your Custom Scripts -->
<script>
    // Navbar active link
    const currentPage = location.pathname.split('/').pop();
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
</script>

<script>
    $(document).ready(function() {
        $(".hero-carousel").owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 4000,
            autoplayHoverPause: true,
            nav: true,
            dots: true,
            navText: [
                '<span class="owl-prev-btn">&larr;</span>',
                '<span class="owl-next-btn">&rarr;</span>'
            ]
        });
    });
</script>



<!-- banner carousel -->
<script>
    $(document).ready(function() {

        $(".hero-carousel").owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 4000,
            autoplayHoverPause: true,
            nav: false,

            dots: true,
            navText: [
                '<span class="owl-prev-btn">&larr;</span>',
                '<span class="owl-next-btn">&rarr;</span>'
            ]
        });

        $(".prev").click(function() {
            $(".hero-carousel").trigger("prev.owl.carousel");
        });

        $(".next").click(function() {
            $(".hero-carousel").trigger("next.owl.carousel");
        });
    });
</script>

<!-- testimonial carousel -->
<script>
    $(document).ready(function() {
        const $carousel = $(".testimonial-carousel");

        $carousel.owlCarousel({
            loop: true,
            margin: 30,
            nav: false,
            dots: false,
            autoplay: true,
            autoplayTimeout: 5000,
            responsive: {
                0: {
                    items: 1
                },
                768: {
                    items: 1
                },
                992: {
                    items: 2
                }
            },
            onInitialized: updateCustomDots,
            onTranslated: updateCustomDots
        });

        $('.inner-testimonial .testimonial-nav .prev-btn').click(function() {
            $carousel.trigger('prev.owl.carousel');
        });

        $('.inner-testimonial  .testimonial-nav .next-btn').click(function() {
            $carousel.trigger('next.owl.carousel');
        });

        function updateCustomDots(event) {
            const total = event.item.count;
            const index = event.item.index - event.relatedTarget._clones.length / 2;
            let realIndex = ((index % total) + total) % total;

            const dotsContainer = $(".inner-testimonial .testimonial-nav .custom-dots");
            dotsContainer.empty();

            for (let i = 0; i < total; i++) {
                let dot = $('<button></button>');
                if (i === realIndex) dot.addClass('active');
                dot.on('click', function() {
                    $carousel.trigger('to.owl.carousel', [i, 300]);
                });
                dotsContainer.append(dot);
            }
        }
    });
</script>

<!-- work counter  -->
<script>
    function animateCounter(counter) {
        const target = +counter.getAttribute('data-target');
        const suffix = counter.getAttribute('data-suffix') || '';
        const speed = 4000;

        let start = 0;
        const increment = target / speed;
        const duration = Math.floor(speed / (target / increment));

        const timer = setInterval(() => {
            start += increment;
            if (start >= target) {
                clearInterval(timer);
                counter.innerText = target + suffix;
            } else {
                counter.innerText = Math.floor(start) + suffix;
            }
        }, 1);
    }


    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.counter1');
        const countersSection = document.querySelector('.work-inner');

        if (counters.length && countersSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        counters.forEach(counter => {
                            counter.innerText = '0' + (counter.getAttribute('data-suffix') || '');
                            animateCounter(counter);
                        });
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.5
            });

            observer.observe(countersSection);
        }
    });
</script>

<!-- product carousel -->
<script>
    $(document).ready(function() {
        var owl = $(".product-carousel");
        owl.owlCarousel({
            items: 3,
            margin: 20,
            loop: true,
            dotsContainer: '.inner-product .custom-dots',
            autoplay: true,
            autoplayTimeout: 6000,
            responsive: {
                300: {
                    items: 1
                },
                430: {
                    items: 2
                },
                2: {
                    items: 3
                },
                1200: {
                    items: 4
                }
            }
        });
        $(".inner-product .next-btn").click(function() {
            owl.trigger('next.owl.carousel');
        });
        $(".inner-product .prev-btn").click(function() {
            owl.trigger('prev.owl.carousel');
        });
    });
</script>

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

<!-- about counter  -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const counters = document.querySelectorAll(".about-counter span");
        const speed = 50;

        const animateCounter = (counter) => {
            const target = +counter.getAttribute("data-target");
            const count = +counter.innerText;

            const increment = Math.ceil(target / speed);

            if (count < target) {
                counter.innerText = count + increment;
                setTimeout(() => animateCounter(counter), 20);
            } else {
                counter.innerText = target;
            }
        };
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    counters.forEach(counter => animateCounter(counter));
                    observer.disconnect();
                }
            });
        }, {
            threshold: 0.5
        });
        observer.observe(document.querySelector(".about-counter"));
    });
</script>

<!-- serve carousle -->
<script>
    $(document).ready(function() {
        $('.serve-inner').owlCarousel({
            loop: true,
            margin: 20,
            dots: true,
            nav: false,
            autoplay: true,
            autoplayTimeout: 6000,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                991: {
                    items: 3
                },
                1400: {
                    items: 4
                },
                1600: {
                    items: 5
                }
            }
        });
    });
</script>

<!-- client carousel -->
<script>
    $('.logo-carousel').owlCarousel({
        loop: true,
        margin: 20,
        autoplay: true,
        autoplayTimeout: 2000,
        smartSpeed: 600,
        responsive: {
            0: {
                items: 2
            },
            576: {
                items: 3
            },
            768: {
                items: 4
            },
            992: {
                items: 5
            }
        }
    });
</script>

<!-- grid & list script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const viewTabs = document.querySelectorAll('.view-tab');
        const viewToggle = document.querySelector('.view-toggle-tabs');
        const slider = document.querySelector('.view-toggle-slider');

        viewTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                viewTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const viewType = this.getAttribute('data-view');
                viewToggle.setAttribute('data-active-view', viewType);

                changeProductView(viewType);
            });
        });

        function changeProductView(viewType) {
            const productsContainer = document.querySelector('.products-container');
            if (viewType === 'grid') {
                productsContainer.classList.remove('list-view');
                productsContainer.classList.add('grid-view');
            } else {
                productsContainer.classList.remove('grid-view');
                productsContainer.classList.add('list-view');
            }
        }
    });
</script>

<!-- grid tab -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tabs = document.querySelectorAll(".view-tab");
        const views = document.querySelectorAll(".product-views > div");

        tabs.forEach(tab => {
            tab.addEventListener("click", function() {
                const view = this.getAttribute("data-view");

                tabs.forEach(t => t.classList.remove("active"));
                views.forEach(v => v.classList.remove("active"));

                this.classList.add("active");
                document.getElementById(`${view}-view`).classList.add("active");

                history.replaceState(null, null, `#${view}-view`);
            });
        });

        const hash = window.location.hash.replace("#", "");
        if (hash && document.getElementById(hash)) {
            document.querySelector(`.view-tab[data-view="${hash.split('-')[0]}"]`).click();
        }
    });
</script>

<!--  header js -->
<script>
    const header = document.querySelector('header');
    let lastScrollTop = 0;
    const headerHeight = header.offsetHeight;

    window.addEventListener('scroll', function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        const isMobile = window.innerWidth <= 425;

        if (scrollTop === 0) {
            header.style.cssText = `
                position: fixed;
                top: 0;
                width: 100%;
                background-color: transparent;
                box-shadow: none;
                transition: all 0.3s ease;
                z-index: 1000;
            `;
        } else if (scrollTop > lastScrollTop && scrollTop > headerHeight) {
            header.style.cssText = `
                position: fixed;
                top: ${isMobile ? '-30px' : '-60px'};
                width: 100%;
                background-color: #FFFFFF;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                z-index: 1000;
            `;
        } else if (scrollTop < lastScrollTop && scrollTop > 0) {
            header.style.cssText = `
                position: fixed;
                top: 0;
                width: 100%;
                background-color: #FFFFFF;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                z-index: 1000;
            `;
        }

        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    });

    header.style.cssText = `
        position: fixed;
        top: 0;
        width: 100%;
        background-color: transparent;
        box-shadow: none;
        transition: all 0.3s ease;
        z-index: 1000;
    `;
</script>

<!-- offcanva code -->
<script>
    document.addEventListener('hidden.bs.offcanvas', function() {
        const backdrops = document.querySelectorAll('.offcanvas-backdrop');
        backdrops.forEach((backdrop) => {
            backdrop.remove();
        });
        document.body.classList.remove('offcanvas-backdrop');
    });
</script>

<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

<!-- aos animation -->
<script>
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: false,
        mirror: true,
    });
    window.addEventListener('load', AOS.refreshHard);
</script>

<!-- preloader -->
<script>
    window.addEventListener("load", function() {
        setTimeout(() => {
            const preloader = document.getElementById("preloader");
            preloader.style.opacity = "0";
            preloader.style.visibility = "hidden";

            const content = document.querySelector(".site-content");
            content.style.display = "block";
        }, 3000);
    });
</script>

<!-- click to top btn -->
<script>
    const backToTopBtn = document.querySelector('.back-to-top-green');

    window.addEventListener('scroll', () => {
        backToTopBtn.classList.toggle('active', window.scrollY > 300);
    });

    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>

<!-- yead js -->
<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>

