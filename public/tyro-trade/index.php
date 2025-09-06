<?php
// Define the categories and their subcategories
$categories = [
    'yarn' => ['Polyester', 'Nylon', 'Hot Melt', 'Cotton', 'Spandex'],
    'rubber' => ['Silicon Rubber', 'Latex Rubber'],
    'machine' => ['Demo 1', 'Demo 2']
];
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
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/css/animated.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/style.css">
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
                                <a href="javascript:void(0);">Products</a>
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

    <div class="main-banner wow fadeIn pb-0" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
        <div class="container">
            <div>
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-6 align-self-center">
                            <div class="left-content header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                                <h2>World wide sourcing of <span>Yarn, <em>Rubber</em> Thread and Machine Parts</span>
                                </h2>
                                <h6>Welcome to TechShakti</h6>
                                <h5>To Make Your Day We Have Source</h5>
                                <!-- <h2>To <em>Make</em> Your <span> Day </span><br> We Have Source</h2> -->

                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                                <img src="assets/images/baner.jpg" alt="team meeting">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="about" class="about-us section mt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-image wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
                        <img src="assets/images/about-left-image.png" alt="person graphic">
                    </div>
                </div>
                <div class="col-lg-8 align-self-center">
                    <div class="services">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                                    <div class="icon">
                                        <img src="assets/images/service-icon-02.png" alt="reporting">
                                    </div>
                                    <div class="right-text">
                                        <h4>Inquiry</h4>
                                        <p>Findin the client requirements from the best suppliers all around the world
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                                    <div class="icon">
                                        <img src="assets/images/service-icon-01.png" alt="">
                                    </div>
                                    <div class="right-text">
                                        <h4>Meet Price</h4>
                                        <p>Offering the best competitive price according to the local market.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.9s">
                                    <div class="icon">
                                        <img src="assets/images/service-icon-04.png" alt="">
                                    </div>
                                    <div class="right-text">
                                        <h4>Support</h4>
                                        <p>Providing logistic support, growth monitor, and shipment of goods </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="1.1s">
                                    <div class="icon">
                                        <img src="assets/images/service-icon-03.png" alt="">
                                    </div>
                                    <div class="right-text">
                                        <h4>Risk Management</h4>
                                        <p>Ensuring a win-win situation between suppliers and buyers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Category-->
    <div id="blog" class="our-blog section" style="padding-top: 40px; padding-bottom: 40px;">
        <div class="container">
            <!-- Category Tabs -->
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading single-project-nav">
                    <ul class="nav nav-tabs">
                        <?php foreach ($categories as $category => $subcategories) : ?>
                            <li class="nav-item m-1">
                                <a class="nav-link <?php echo $category === array_key_first($categories) ? 'active' : ''; ?>" id="<?php echo $category; ?>-tab" data-toggle="tab" href="#<?php echo $category; ?>" role="tab" aria-controls="<?php echo $category; ?>" aria-selected="<?php echo $category === array_key_first($categories) ? 'true' : 'false'; ?>">
                                    <?php echo ucfirst($category); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="categoryTabContent">
                <?php foreach ($categories as $category => $subcategories) : ?>
                    <div class="tab-pane fade <?php echo $category === array_key_first($categories) ? 'show active' : ''; ?>" id="<?php echo $category; ?>" role="tabpanel" aria-labelledby="<?php echo $category; ?>-tab">
                        <div id="<?php echo $category; ?>Carousel" class="carousel slide" data-ride="carousel" data-interval="5000">
                            <div class="carousel-inner">
                                <?php
                                $chunks = array_chunk($subcategories, 4);
                                foreach ($chunks as $index => $chunk) : ?>
                                    <div class="carousel-item <?php echo $index == 0 ? 'active' : ''; ?>">
                                        <div class="row">
                                            <?php foreach ($chunk as $subcategory) : ?>
                                                <div class="col-md-3 subcategory-item">
                                                    <img src="https://via.placeholder.com/100" alt="<?php echo $subcategory; ?>">
                                                    <div><?php echo $subcategory; ?></div>
                                                    <a href="products.php?sub_category=<?php echo urlencode($subcategory); ?>" class="btn btn-sm btn-outline-success">See More</a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <!-- Left and right controls -->
                            <a class="carousel-control-prev" href="#<?php echo $category; ?>Carousel" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#<?php echo $category; ?>Carousel" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- End Category-->

    <div id="services" class="our-services section" style="padding-top: 20px; padding-bottom: 40px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
                    <div class="left-image">
                        <img src="assets/images/country.png" alt="Country Map">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
                    <div class="section-heading">
                        <h2>TYRO sourcing<em> raw materials</em> mostly from the following <span>countries</span></h2>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="country-list">
                                <li class="country-item">
                                    <i class="fa-solid fa-flag-th"></i>
                                    <h4>Thailand</h4>
                                </li>
                                <li class="country-item">
                                    <i class="flag fas fa-flag-my"></i>
                                    <h4>Malaysia</h4>
                                </li>
                                <li class="country-item">
                                    <i class="flag fas fa-flag-cn"></i>
                                    <h4>China</h4>
                                </li>
                                <li class="country-item">
                                    <i class="flag fas fa-flag-sg"></i>
                                    <h4>Singapore</h4>
                                </li>
                                <li class="country-item">
                                    <i class="flag fas fa-flag-in"></i>
                                    <h4>India</h4>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="country-list">
                                <li class="country-item">
                                    <i class="flag fas fa-flag-id"></i>
                                    <h4>Indonesia</h4>
                                </li>
                                <li class="country-item">
                                    <i class="flag fas fa-flag-kr"></i>
                                    <h4>Korea</h4>
                                </li>
                                <li class="country-item">
                                    <i class="flag fas fa-flag-tw"></i>
                                    <h4>Taiwan</h4>
                                </li>
                                <li class="country-item">
                                    <i class="flag fas fa-flag-vn"></i>
                                    <h4>Vietnam</h4>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="contact" class="contact-us section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay="0.25s">
                    <div class="section-heading">
                        <h2>TechShakti</h2>

                        <p>We are here to help you</p>
                        <div class="phone-info">
                            <h4>For any enquiry, Call Us: <span><i class="fa fa-phone"></i>+8801787-457523</span></h4>
                            <br>

                            <h4>You can also send mail: <span><i class="fa fa-envelope-o"></i>sales@tyrotradeint.com</span></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="0.5s" data-wow-delay="0.25s">
                    <!-- <img src="assets/images/baner1.jpg" alt="team meeting"> -->
                    <!-- <form id="contact" action="" method="post"> -->
                    <!-- <div class="row"> -->
                    <!-- <div class="col-lg-6"> -->
                    <!-- <fieldset> -->
                    <!-- <input type="name" name="name" id="name" placeholder="Name" autocomplete="on" required> -->
                    <!-- </fieldset> -->
                    <!-- </div> -->
                    <!-- <div class="col-lg-6"> -->
                    <!-- <fieldset> -->
                    <!-- <input type="surname" name="surname" id="surname" placeholder="Surname" autocomplete="on" required> -->
                    <!-- </fieldset> -->
                    <!-- </div> -->
                    <!-- <div class="col-lg-12"> -->
                    <!-- <fieldset> -->
                    <!-- <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your Email" required=""> -->
                    <!-- </fieldset> -->
                    <!-- </div> -->
                    <!-- <div class="col-lg-12"> -->
                    <!-- <fieldset> -->
                    <!-- <textarea name="message" type="text" class="form-control" id="message" placeholder="Message" required=""></textarea>   -->
                    <!-- </fieldset> -->
                    <!-- </div> -->
                    <!-- <div class="col-lg-12"> -->
                    <!-- <fieldset> -->
                    <!-- <button type="submit" id="form-submit" class="main-button ">Send Message</button> -->
                    <!-- </fieldset> -->
                    <!-- </div> -->
                    <!-- </div> -->
                    <!-- <div class="contact-dec"> -->
                    <!-- <img src="assets/images/contact-decoration.png" alt=""> -->
                    <!-- </div> -->
                    <!-- </form> -->
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.25s">
                    <p>© Copyright 2021 TechShakti All Rights Reserved.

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