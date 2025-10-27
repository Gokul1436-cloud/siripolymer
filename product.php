<?php
// Load JSON file
$jsonData = file_get_contents('./jsons/product-details.json');
$productsData = json_decode($jsonData, true);
$gardenProducts = $productsData['GardenProducts'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Product - Siri Polymers</title>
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
                        <li class="breadcrumb-item active" aria-current="page">Our Product</li>
                    </ol>
                </nav>
            </div>

        </div>
    </section>

    <!-- product section -->
    <section>
        <div class="inner-product-section">
            <div class="container-fluid">
                <!-- Headings -->
                <div class="head-product text-center">
                    <h3 class="small-head" data-aos="fade-up" data-aos-delay="300" data-aos-duration="400">
                        Explore Our Collections
                    </h3>
                    <h2 class="sub-head" data-aos="fade-up" data-aos-delay="400" data-aos-duration="400">
                        Premium quality products designed for you.
                    </h2>
                </div>

                <div class="row">

                    <!-- Main Product Area -->
                    <div class="col-lg-12 col-md-12">
                        <div class="d-block d-md-none mb-3">
                            <!-- <div class="dropdown category-dropdown text-end">
                                <button class="btn category-btn dropdown-toggle w-100 text-start" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    All Products
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                                    <li><a class="dropdown-item active" href="#">All Products</a></li>
                                    <li><a class="dropdown-item" href="#">Garden Tools</a></li>
                                    <li><a class="dropdown-item" href="#">Outdoor Plants</a></li>
                                    <li><a class="dropdown-item" href="#">Indoor Plants</a></li>
                                    <li><a class="dropdown-item" href="#">Pots & Planters</a></li>
                                    <li><a class="dropdown-item" href="#">Fertilizers & Soil</a></li>
                                    <li><a class="dropdown-item" href="#">Garden Décor</a></li>
                                </ul>
                            </div> -->
                        </div>

                        <!-- Topbar -->
                        <div class="product-topbar mb-3">
                            <div class="topbar-left">
                                <h2 class="category-title">Our Products</h2>
                            </div>
                            <div class="topbar-center">
                                <!-- <div class="search-box">
                                    <input type="text" id="productSearch" placeholder="Search products..." />
                                    <button class="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div> -->
                            </div>
                            <!-- <div class="topbar-right">
                                <div class="view-toggle-tabs">
                                    <button class="view-tab active" data-view="grid" title="Grid View">
                                        <i class="bi bi-grid-fill"></i>
                                    </button>
                                    <button class="view-tab" data-view="list" title="List View">
                                        <i class="bi bi-list"></i>
                                    </button>
                                </div>

                            </div> -->
                        </div>


                        <!-- Product Views -->
                        <div class="product-views">
                            <!-- Grid View -->
                            <div class="product-grid active" id="grid-view">
                                <div class="row">
                                    <?php foreach ($gardenProducts as $product): ?>
                                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4 d-flex product-search-card"
                                            data-title="<?php echo strtolower(htmlspecialchars($product['title'])); ?>">
                                            <div class="card-product cursor-pointer"
                                                data-bs-toggle="modal"
                                                data-bs-target="#productModalGrid<?php echo $product['id']; ?>">
                                                <div class="position-relative">
                                                    <div class="img">
                                                        <img src="<?php echo $product['image']; ?>"
                                                            alt="<?php echo htmlspecialchars($product['title']); ?>"
                                                            class="img-fluid">
                                                    </div>
                                                    <?php if (!empty($product['badge'])): ?>
                                                        <div class="img-overlay">
                                                            <h6><?php echo htmlspecialchars($product['badge']); ?></h6>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="p-3">
                                                    <h2><?php echo htmlspecialchars($product['title']); ?></h2>
                                                    <p class="text-muted"><?php echo htmlspecialchars($product['short-description']); ?></p>
                                                    <a href="javascript:void(0)">
                                                        View Details <i class="bi bi-arrow-right-short"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Grid View Modal -->
                                        <div class="modal fade product-modal" id="productModalGrid<?php echo $product['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-body p-0">
                                                        <div class="row g-0">

                                                            <div class="col-md-5">
                                                                <div class="modal-left d-flex justify-content-center align-item-center">
                                                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="img-fluid ">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-7 position-relative">
                                                                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                                                                <h2 class="mb-3 fw-bold"><?php echo htmlspecialchars($product['title']); ?></h2>
                                                                <p class="text-muted mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                                                                <div class="click-btn1">
                                                                    <a href="#">Get Enquiry <i class="bi bi-arrow-right-short"></i></a>
                                                                </div>
                                                                <div class="row">
                                                                    <h5 class="fw-semibold mb-3">Features & Benefits</h5>
                                                                    <ul class="list-unstyled feature-list">
                                                                        <?php foreach ($product['features'] as $feature): ?>
                                                                            <li class="mb-2">
                                                                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($feature['heading']); ?></h6>
                                                                                <p class="mb-0"><?php echo htmlspecialchars($feature['description']); ?></p>
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                </div>
                                                                <h5 class="fw-semibold mb-3 ">Technical Specifications</h5>
                                                                <div class="tech-specs p-3 rounded bg-light border">
                                                                    <ul class="list-unstyled mb-0">
                                                                        <?php foreach ($product['technicalSpecifications'] as $spec): ?>
                                                                            <li class="mb-2">
                                                                                <strong class="text-dark"><?php echo htmlspecialchars($spec['label']); ?>:</strong>
                                                                                <span class="text-muted"><?php echo htmlspecialchars($spec['value']); ?></span>
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                </div>

                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- List View -->
                            <div class="product-list" id="list-view">
                                <?php foreach ($gardenProducts as $product): ?>
                                    <div class="col-12 mb-4 d-flex product-search-card"
                                        data-title="<?php echo strtolower(htmlspecialchars($product['title'])); ?>">

                                        <div class="card-product w-100 d-flex flex-column flex-md-row cursor-pointer"
                                            data-bs-toggle="modal"
                                            data-bs-target="#productModalList<?php echo $product['id']; ?>">
                                            <div class="img flex-shrink-0" style="max-width: 300px;">
                                                <img src="<?php echo $product['image']; ?>"
                                                    alt="<?php echo htmlspecialchars($product['title']); ?>"
                                                    class="img-fluid w-100 h-100 object-fit-cover">
                                                <?php if (!empty($product['badge'])): ?>
                                                    <div class="img-overlay">
                                                        <h6><?php echo htmlspecialchars($product['badge']); ?></h6>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="product-details p-4 flex-grow-1">
                                                <h2 class="mb-2"><?php echo htmlspecialchars($product['title']); ?></h2>
                                                <p class="text-muted mb-3"><?php echo htmlspecialchars($product['short-description']); ?></p>
                                                <div class="tech-specs bg-light p-3 rounded border mb-3">
                                                    <h5 class="fw-semibold mb-2">Technical Specifications</h5>
                                                    <ul class="list-unstyled mb-0">
                                                        <?php foreach (array_slice($product['technicalSpecifications'], 0, 5) as $spec): ?>
                                                            <li class="mb-1">
                                                                <strong class="text-dark"><?php echo htmlspecialchars($spec['label']); ?>:</strong>
                                                                <span class="text-muted"><?php echo htmlspecialchars($spec['value']); ?></span>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                                <a href="javascript:void(0)">
                                                    View Details <i class="bi bi-arrow-right-short"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- List View Modal -->
                                    <div class="modal fade product-modal" id="productModalList<?php echo $product['id']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-body p-0">
                                                    <div class="row g-0">
                                                        <div class="col-md-6">
                                                            <div class="modal-left d-flex justify-content-center align-item-center">
                                                                <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="img-fluid ">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 p-4 position-relative">
                                                            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                                                            <h2 class="mb-3 fw-bold"><?php echo htmlspecialchars($product['title']); ?></h2>
                                                            <p class="text-muted mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                                                            <div class="row">
                                                                <h5 class="fw-semibold mb-3">Features & Benefits</h5>
                                                                <ul class="list-unstyled feature-list">
                                                                    <?php foreach ($product['features'] as $feature): ?>
                                                                        <li class="mb-2">
                                                                            <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($feature['heading']); ?></h6>
                                                                            <p class="mb-0"><?php echo htmlspecialchars($feature['description']); ?></p>
                                                                        </li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            </div>
                                                            <h5 class="fw-semibold ">Technical Specifications</h5>
                                                            <div class="tech-specs p-3 rounded bg-light border">
                                                                <ul class="list-unstyled mb-0">
                                                                    <?php foreach ($product['technicalSpecifications'] as $spec): ?>
                                                                        <li class="mb-2">
                                                                            <strong class="text-dark"><?php echo htmlspecialchars($spec['label']); ?>:</strong>
                                                                            <span class="text-muted"><?php echo htmlspecialchars($spec['value']); ?></span>
                                                                        </li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            </div>
                                                            <div class="click-btn" data-aos="fade-up" data-aos-delay="300" data-aos-duration="700">
                                                                <a href="#">Get Enquiry <i class="bi bi-arrow-right-short"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const searchInput = document.getElementById('productSearch');
                                const viewTabs = document.querySelectorAll('.view-tab');

                                function sortProducts(containerSelector) {
                                    const container = document.querySelector(containerSelector);
                                    if (!container) return;

                                    const products = Array.from(container.querySelectorAll('.product-search-card'));

                                    products.sort((a, b) => {
                                        const titleA = a.getAttribute('data-title');
                                        const titleB = b.getAttribute('data-title');
                                        return titleA.localeCompare(titleB);
                                    });

                                    products.forEach(product => container.appendChild(product));
                                }

                                // Sort grid and list view on page load
                                sortProducts('#grid-view .row');
                                sortProducts('#list-view');

                                searchInput.addEventListener('input', function() {
                                    const searchQuery = this.value.toLowerCase().trim();

                                    // Detect active view correctly
                                    const activeView = document.querySelector('.view-tab.active').dataset.view;
                                    const containerSelector = activeView === 'grid' ? '#grid-view .row' : '#list-view';
                                    const container = document.querySelector(containerSelector);
                                    const products = container.querySelectorAll('.product-search-card');

                                    let anyMatch = false;

                                    products.forEach(product => {
                                        const title = product.getAttribute('data-title');
                                        if (title.includes(searchQuery)) {
                                            product.style.display = activeView === 'grid' ? 'flex' : 'block';
                                            anyMatch = true;
                                        } else {
                                            product.style.display = 'none';
                                        }
                                    });

                                    // Handle "No products found" message
                                    let noResultMessage = container.querySelector('.no-results-message');
                                    if (!noResultMessage) {
                                        noResultMessage = document.createElement('div');
                                        noResultMessage.className = 'no-results-message text-center w-100 my-4 text-muted';
                                        noResultMessage.textContent = 'No products found';
                                        container.appendChild(noResultMessage);
                                    }
                                    noResultMessage.style.display = anyMatch ? 'none' : 'block';
                                });

                                // View toggle logic (Grid <-> List)
                                viewTabs.forEach(tab => {
                                    tab.addEventListener('click', function() {
                                        // Switch active tab
                                        document.querySelector('.view-tab.active').classList.remove('active');
                                        this.classList.add('active');

                                        // Show/hide views
                                        document.querySelector('#grid-view').classList.toggle('active', this.dataset.view === 'grid');
                                        document.querySelector('#list-view').classList.toggle('active', this.dataset.view === 'list');

                                        // Trigger search again to refresh view
                                        const event = new Event('input');
                                        searchInput.dispatchEvent(event);
                                    });
                                });
                            });
                        </script>





                    </div>



                    <!-- side bar -->
                    <!-- <div class="col-lg-3 col-md-4 d-none d-md-block">


                        <div class="product-sidebar-warp">
                            <div class="product-sidebar">
                                Categories
                                <div class="sidebar-section">
                                    <h3 class="sidebar-title">
                                        Categories <i class="bi bi-chevron-down"></i>
                                    </h3>
                                    <ul class="category-list">
                                        <li class="active"><a href="#">All Products</a></li>
                                        <li><a href="#">Garden Tools</a></li>
                                        <li><a href="#">Outdoor Plants</a></li>
                                        <li><a href="#">Indoor Plants</a></li>
                                        <li><a href="#">Pots & Planters</a></li>
                                        <li><a href="#">Fertilizers & Soil</a></li>
                                        <li><a href="#">Garden Décor</a></li>
                                    </ul>
                                </div>


                                Popular Products
                                <div class="sidebar-section">
                                    <h3 class="sidebar-title">Popular Products <i class="bi bi-flower1"></i></h3>
                                    <div class="popular-products">
                                        <div class="popular-item">
                                            <img src="./assets/image/products/img-1.webp" alt="Snake Plant">
                                            <div class="product-info">
                                                <h4>Snake Plant</h4>
                                                <div class="product-price">₹599</div>
                                            </div>
                                        </div>
                                        <div class="popular-item">
                                            <img src="./assets/image/products/img-2.webp" alt="Ceramic Planter">
                                            <div class="product-info">
                                                <h4>Ceramic Planter</h4>
                                                <div class="product-price">₹399</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                Special Offers
                                <div class="sidebar-section">
                                    <h3 class="sidebar-title">Special Offers <i class="bi bi-tag"></i></h3>
                                    <div class="offer-banner">
                                        <img src="./assets/image/home/about-1.webp" alt="Special Offer">
                                        <p>Save 20% on all Indoor Plants this week!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                </div>
            </div>
        </div>
    </section>

    <!-- footer -->
    <?php include('./includes/footer.php'); ?>

    <!-- script -->
    <?php include('./includes/script.php'); ?>







    <!-- Before closing body tag -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>