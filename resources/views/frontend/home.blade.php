@extends('layouts.master')

@push('css')
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <link rel="stylesheet" href="{{ asset('css/home_page_responsize.css') }}"/>
@endpush

@section('content')
    <div class="main-banner wow fadeIn pb-0" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
        <div class="container">
            <div>
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-6 align-self-center">
                            <div class="left-content header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                                <h2>{{ $setting_content['company_title_1'] }}
                                    <span>{{ $setting_content['company_title_2'] }}</span>
                                </h2>
                                <h6>Welcome to {{ $setting_content['company_name'] }}</h6>
                                <h5>To Make Your Day We Have Source</h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                                <!-- <img class="lazy-load" data-src="{{ asset('tyro-trade/assets/images/baner.jpg') }}"
                                    alt=""> -->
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
                    <div class="left-image wow fadeIn hide-on-mobile" data-wow-duration="1s" data-wow-delay="0.2s">
                        <img class="lazy-load" data-src="{{ asset('tyro-trade/assets/images/about-left-image.png') }}"
                            alt="">
                    </div>
                </div>
                <div class="col-lg-8 align-self-center">
                    <div class="services">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                                    <div class="icon">
                                        <img class="lazy-load"
                                            data-src="{{ asset('tyro-trade/assets/images/service-icon-02.png') }}"
                                            alt="">
                                    </div>
                                    <div class="right-text">
                                        <h4>Inquiry</h4>
                                        <p>Finding the client requirements from the best suppliers all around the world
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                                    <div class="icon">
                                        <img class="lazy-load"
                                            data-src="{{ asset('tyro-trade/assets/images/service-icon-01.png') }}"
                                            alt="">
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
                                        <img class="lazy-load"
                                            data-src="{{ asset('tyro-trade/assets/images/service-icon-04.png') }}"
                                            alt="">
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
                                        <img class="lazy-load"
                                            data-src="{{ asset('tyro-trade/assets/images/service-icon-03.png') }}"
                                            alt="">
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
                    <ul class="nav nav-tabs" id="myTabs">
                        @foreach ($content['categories'] as $index => $category)
                            <li class="nav-item">
                                <a class="nav-link {{ $index === 0 ? 'active' : '' }}"
                                    id="category-tab-{{ $category['id'] }}" data-toggle="tab"
                                    href="#category-content-{{ $category['id'] }}" role="tab"
                                    aria-controls="category-content-{{ $category['id'] }}"
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                    {{ $category['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="categoryTabContent">
                @foreach ($content['categories'] as $index => $category)
                    <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                        id="category-content-{{ $category['id'] }}" role="tabpanel"
                        aria-labelledby="category-tab-{{ $category['id'] }}">

                        @if (!empty($category['children']))
                            <div class="carousel-list">
                                @foreach ($category['children'] as $subcategory)
                                    <div class="subcategory-item">
                                        <a href="{{ url('products', ['name' => $subcategory['name']]) }}"
                                            class="subcategory-link">
                                            <div class="subcategory-image-wrapper">
                                                <img data-src="@if (isset($subcategory['media']['file_path'])) {{ asset('storage/' . $subcategory['media']['file_path']) }} @else https://via.placeholder.com/300 @endif"
                                                    alt="" class="img-fluid lazy-load subcategory-image">
                                                <div class="image-overlay">
                                                    <div class="overlay-content">
                                                        <h5 class="overlay-title" style="color: white;">
                                                            {{ $subcategory['name'] }}</h5>
                                                        <span class="btn btn-outline-light">See More</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center">No subcategories available for this category.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- End Category-->
    <div id="services" class="our-services section"
        style="padding-top: 20px; padding-bottom: 50px; margin-top: 0px !important;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
                    <div class="left-image hide-on-mobile">
                        <img class="lazy-load" data-src="{{ asset('tyro-trade/assets/images/country.png') }}"
                            alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
                    <div class="section-heading">
                        <h2>{{ $setting_content['company_name'] }} sourcing<em> raw materials</em> mostly from the
                            following <span>countries</span></h2>
                    </div>
                    <br>
                    <div class="row ml-2">
                        <div class="col-6">
                            <ul class="country-list">
                                <li class="country-item h4 mb-sm-4">
                                    <i class="flag-icon flag-icon-th"></i> Thailand
                                </li>
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-my"></i> Malaysia
                                </li>
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-cn"></i> China
                                </li>
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-sg"></i> Singapore
                                </li>
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-in"></i> India
                                </li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="country-list">
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-id"></i> Indonesia
                                </li>
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-kr"></i> Korea
                                </li>
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-tw"></i> Taiwan
                                </li>
                                <li class="country-item h4 mb-3">
                                    <i class="flag-icon flag-icon-vn"></i> Vietnam
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="contact" class="contact-us section" style="margin-top: 0px !important;">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 align-self-center wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay="0.25s">
                    <div class="section-heading">
                        <h2>{{ $setting_content['company_name'] }}</h2>

                        <p>{{ $setting_content['address_1'] }}</p>
                        <div class="phone-info">
                            @php
                                $phoneNumbers = explode(',', $setting_content['phone']);
                                $firstPhoneNumber = trim($phoneNumbers[0]);
                                $emails = explode(',', $setting_content['email']);
                                $firstEmail = trim($emails[0]);
                            @endphp
                            <h4>For any enquiry, Call Us: <span><i class="fa fa-phone"></i>{{ $firstPhoneNumber }}</span>
                            </h4>
                            <br>
                            <h4>You can also send mail: <span><i class="fa fa-envelope-o"></i>{{ $firstEmail }}</span>
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 wow fadeInRight" data-wow-duration="0.5s" data-wow-delay="0.25s">
                    <!-- <img class="lazy-load" data-src="{{ asset('tyro-trade/assets/images/baner1.jpg') }}" alt=""> -->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script type="text/javascript" defer src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.carousel-list').each(function() {
                $(this).slick({
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 1000,
                    arrows: true,
                    pauseOnHover: true,
                    prevArrow: '<button type="button" class="slick-prev btn btn-primary" style="color: dark !important;"><i class="fa fa-angle-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next btn btn-primary"><i class="fa fa-angle-right"></i></button>',
                    responsive: [{
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 3,
                                infinite: true,
                                dots: true
                            }
                        },
                        {
                            breakpoint: 600,
                            settings: {
                                slidesToShow: 2,
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1,
                            }
                        }
                    ]
                });
            })

        });
    </script>
@endpush
