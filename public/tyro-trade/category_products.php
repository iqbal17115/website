<?php
// Define the categories and their subcategories
$categories = [
    'yarn' => ['Polyester', 'Nylon', 'Hot Melt', 'Cotton', 'Spandex'],
    'rubber' => ['Natural Rubber', 'Synthetic Rubber', 'Recycled Rubber'],
    'machine' => ['Sewing Machine', 'Lathe Machine', 'Milling Machine']
];

// Define products for each subcategory
$products = [
    'Polyester' => [
        ['name' => 'Polyester Yarn 1', 'image' => 'images/polyester1.jpg'],
        ['name' => 'Polyester Yarn 2', 'image' => 'images/polyester2.jpg'],
        ['name' => 'Polyester Yarn 3', 'image' => 'images/polyester3.jpg'],
        ['name' => 'Polyester Yarn 4', 'image' => 'images/polyester4.jpg'],
    ],
    'Nylon' => [
        ['name' => 'Nylon Yarn 1', 'image' => 'images/nylon1.jpg'],
        ['name' => 'Nylon Yarn 2', 'image' => 'images/nylon2.jpg'],
        ['name' => 'Nylon Yarn 3', 'image' => 'images/nylon3.jpg'],
        ['name' => 'Nylon Yarn 4', 'image' => 'images/nylon4.jpg']
    ],
    'Hot Melt' => [
        ['name' => 'Hot Melt Yarn 1', 'image' => 'images/hotmelt1.jpg'],
        ['name' => 'Hot Melt Yarn 2', 'image' => 'images/hotmelt2.jpg'],
        ['name' => 'Hot Melt Yarn 3', 'image' => 'images/hotmelt3.jpg'],
        ['name' => 'Hot Melt Yarn 4', 'image' => 'images/hotmelt3.jpg']
    ],
    'Cotton' => [
        ['name' => 'Cotton Yarn 1', 'image' => 'images/cotton1.jpg'],
        ['name' => 'Cotton Yarn 2', 'image' => 'images/cotton2.jpg'],
        ['name' => 'Cotton Yarn 3', 'image' => 'images/cotton3.jpg'],
        ['name' => 'Cotton Yarn 4', 'image' => 'images/cotton4.jpg']
    ],
    'Spandex' => [
        ['name' => 'Spandex Yarn 1', 'image' => 'images/spandex1.jpg'],
        ['name' => 'Spandex Yarn 2', 'image' => 'images/spandex2.jpg'],
        ['name' => 'Spandex Yarn 3', 'image' => 'images/spandex3.jpg'],
        ['name' => 'Spandex Yarn 4', 'image' => 'images/spandex4.jpg']
    ],
    'Natural Rubber' => [
        ['name' => 'Natural Rubber 1', 'image' => 'images/naturalrubber1.jpg'],
        ['name' => 'Natural Rubber 2', 'image' => 'images/naturalrubber2.jpg'],
        ['name' => 'Natural Rubber 3', 'image' => 'images/naturalrubber3.jpg'],
        ['name' => 'Natural Rubber 4', 'image' => 'images/naturalrubber4.jpg']
    ],
    'Synthetic Rubber' => [
        ['name' => 'Synthetic Rubber 1', 'image' => 'images/syntheticrubber1.jpg'],
        ['name' => 'Synthetic Rubber 2', 'image' => 'images/syntheticrubber2.jpg'],
        ['name' => 'Synthetic Rubber 3', 'image' => 'images/syntheticrubber3.jpg'],
        ['name' => 'Synthetic Rubber 4', 'image' => 'images/syntheticrubber4.jpg']
    ],
    'Recycled Rubber' => [
        ['name' => 'Recycled Rubber 1', 'image' => 'images/recycledrubber1.jpg'],
        ['name' => 'Recycled Rubber 2', 'image' => 'images/recycledrubber2.jpg'],
        ['name' => 'Recycled Rubber 3', 'image' => 'images/recycledrubber3.jpg'],
        ['name' => 'Recycled Rubber 4', 'image' => 'images/recycledrubber4.jpg']
    ],
    'Sewing Machine' => [
        ['name' => 'Sewing Machine 1', 'image' => 'images/sewingmachine1.jpg'],
        ['name' => 'Sewing Machine 2', 'image' => 'images/sewingmachine2.jpg'],
        ['name' => 'Sewing Machine 3', 'image' => 'images/sewingmachine3.jpg'],
        ['name' => 'Sewing Machine 4', 'image' => 'images/sewingmachine4.jpg']
    ],
    'Lathe Machine' => [
        ['name' => 'Lathe Machine 1', 'image' => 'images/lathemachine1.jpg'],
        ['name' => 'Lathe Machine 2', 'image' => 'images/lathemachine2.jpg'],
        ['name' => 'Lathe Machine 3', 'image' => 'images/lathemachine3.jpg'],
        ['name' => 'Lathe Machine 4', 'image' => 'images/lathemachine4.jpg']
    ],
    'Milling Machine' => [
        ['name' => 'Milling Machine 1', 'image' => 'images/millingmachine1.jpg'],
        ['name' => 'Milling Machine 2', 'image' => 'images/millingmachine2.jpg'],
        ['name' => 'Milling Machine 3', 'image' => 'images/millingmachine3.jpg'],
        ['name' => 'Milling Machine 4', 'image' => 'images/millingmachine4.jpg']
    ]
];

// Get the selected category from the query parameter
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';

// Get the subcategories for the selected category
$subcategories = isset($categories[$selected_category]) ? $categories[$selected_category] : [];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>TechShakti</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/css/animated.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/products.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>

    <!-- ***** Preloader Start ***** -->
    <div id="js-preloader" class="js-preloader">
        <div class="preloader-inner">
            <span class="dot"></span>
            <div class="dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->

    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.php" class="logo"><img src="assets/images/logo_2.png" alt="person graphic" width="100" height="60"></a>

                        <!-- <h4>Spac<span>Dyna</span></h4> -->
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
                            <li class="scroll-to-section">
                                <a href="#products">Products</a>
                                <ul class="submenu">
                                    <li><a href="category_products.php?category=yarn">Yarn</a></li>
                                    <li><a href="category_products.php?category=rubber">Rubber</a></li>
                                    <li><a href="category_products.php?category=machine">Machine</a></li>
                                    <li></li>
                                </ul>
                            </li>
                            <li class="scroll-to-section"><a href="#about">We Do</a></li>
                            <li class="scroll-to-section"><a href="#blog">About</a></li>
                            <li class="scroll-to-section"><a href="#services">Network</a></li>

                            <li class="scroll-to-section"><a href="#contact">Message Us</a></li>
                            <li class="scroll-to-section">
                                <div class="main-red-button"><a href="#contact">Contact Now</a></div>
                            </li>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->

    <!-- Start Category-->
    <div id="blog" class="our-blog section" style="padding-top: 100px;">
        <div class="container">
            <!-- Product Section - Start -->
            <section>
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="display-6 text-center"><b><?php echo ucfirst($_GET['category']); ?></b></div>
                        </div>
                    </div>
                    <?php if ($selected_category && !empty($subcategories)) : ?>
                        <?php foreach ($subcategories as $subcategory) : ?>
                            <div class="row g-2 my-0">
                                <div class="col-md-12">
                                    <div class="display-8"><b><?php echo htmlspecialchars($subcategory); ?></b></div>
                                </div>
                                <?php if (isset($products[$subcategory])) : ?>
                                    <?php foreach ($products[$subcategory] as $product) : ?>
                                        <div class="col-md-3">
                                            <div class="product-single-card">
                                                <div class="product-top-area">
                                                    <div class="product-img">
                                                        <div class="first-view">
                                                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid" onerror="this.src='https://i.ibb.co/qpB9ZCZ/placeholder.png'">
                                                        </div>
                                                        <div class="hover-view">
                                                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid" onerror="this.src='https://i.ibb.co/qpB9ZCZ/placeholder.png'">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="product-info">
                                                    <h6 class="product-title text-truncate"><a href="#"><?php echo htmlspecialchars($product['name']); ?></a></h6>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <p>No products available for this subcategory.</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php elseif ($selected_category) : ?>
                        <p>No subcategories found for <?php echo htmlspecialchars($selected_category); ?>.</p>
                    <?php endif; ?>
                </div>
            </section>
            <!-- Product Section - End -->
        </div>
    </div>
    <!-- End Category -->

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.25s">
                    <p>© Copyright 2021 TechShakti International All Rights Reserved.

                        <!-- <br>Design: <a rel="nofollow" href="https://templatemo.com">TemplateMo</a></p> -->
                </div>
            </div>
        </div>
    </footer>
    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/animation.js"></script>
    <script src="assets/js/imagesloaded.js"></script>
    <script src="assets/js/templatemo-custom.js"></script>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>