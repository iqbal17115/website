@extends('layouts.master')
@section('content')
    <div class="container" style="max-width: 1540px;">
        <div class="row mb-5" style="margin-top: 120px;">
            <div class="col-md-3">
                <!-- Toggle Icon for Mobile Devices with Simple Animation -->
                <a class="d-md-none category-toggle" data-bs-toggle="collapse" data-bs-target="#categoriesCollapse"
                    aria-expanded="false" aria-controls="categoriesCollapse">
                    <div class="card mb-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <!-- Left Side: Menu Icon -->
                            <i class="fas fa-bars" style="color:black; font-size: 20px;"></i>
                            <!-- Right Side: Down Arrow Icon -->
                            <i class="fas fa-caret-right toggle-icon" id="toggleIcon"
                                style="color:black;  font-size: 20px;"></i>
                        </div>
                    </div>
                </a>

                {{-- Categories --}}
                <div class="card border-0 shadow-md mb-4 collapse d-md-none" id="categoriesCollapse">
                    <div class="card-header" style="background-color: #CD2620; font-size: 30px"><a
                            href="javascript:void(0);" class="text-white">Products</a></div>
                    @foreach ($parent_categories as $key => $category)
                        <div class="list-group list-group-flush border-0 ">
                            <a href="{{ route('products.list', ['name' => $category->name]) }}"
                                class="list-group-item list-group-item-action border-0 py-2" aria-expanded="false"
                                aria-controls=""
                                style="{{ $content['category']['id'] == $category->id ? 'color: #CD2620;' : '' }}">{{ $category->name }}</a>
                            <div class="collapse show">
                                <div class="list-group border-0">
                                    @foreach ($category->children as $subcategory)
                                        <a href="{{ route('products.list', ['name' => $subcategory->name]) }}"
                                            class="list-group-item list-group-item-action border-0 py-1"
                                            style="{{ $content['category']['id'] == $subcategory->id ? 'color: #CD2620;' : '' }}">&nbsp;&nbsp;&nbsp;
                                            <i class="fas fa-caret-right ml-2"></i> {{ $subcategory->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Sidebar -->
                <div class="card border-0 shadow-md mb-4 d-none d-md-block">
                    <div class="card-header" style="background-color: #CD2620; font-size: 30px">
                        <a href="javascript:void(0);" class="text-white">Products</a>
                    </div>
                    @foreach ($parent_categories as $key => $category)
                        <div class="list-group list-group-flush border-0">
                            <a href="{{ route('products.list', ['name' => $category->name]) }}"
                                class="list-group-item list-group-item-action border-0 p-2"
                                style="{{ $content['category']['id'] == $category->id ? 'color: #CD2620;background-color: #f9f9f9;' : 'background-color: #f9f9f9' }}">
                                {{ $category->name }}
                            </a>
                            <div class="collapse show">
                                <div class="list-group border-0">
                                    @foreach ($category->children as $subcategory)
                                        <a href="{{ route('products.list', ['name' => $subcategory->name]) }}"
                                            class="list-group-item list-group-item-action border-0 py-1"
                                            style="{{ $content['category']['id'] == $subcategory->id ? 'color: #CD2620;background-color: #f9f9f9' : 'background-color: #f9f9f9' }}">
                                            <i class="fas fa-caret-right ml-2"></i> {{ $subcategory->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card border-0 shadow-md mb-4 hide-on-mobile" style="box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); margin-bottom: 1rem;">
                    @php
                        $phoneNumbers = explode(',', $setting_content['phone']);
                        $firstPhoneNumber = trim($phoneNumbers[0]);
                        $emails = explode(',', $setting_content['email']);
                        $firstEmail = trim($emails[0]);
                    @endphp
                    <div class="card-body">
                        TEL: {{ $firstPhoneNumber }} <br>
                        E-MAIL: {{ $firstEmail }} <br>
                        ADD: {{ $setting_content['address_1'] }}
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header hide-on-mobile">
                        <div class="row">
                            <div class="col-md-12">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                        <li class="breadcrumb-item">Products</li>
                                        @foreach ($content['category_path'] as $category)
                                            @if (!$loop->last)
                                                <li class="breadcrumb-item"><a
                                                        href="{{ route('products.list', ['name' => $category->name]) }}">{{ $category->name }}</a>
                                                </li>
                                            @else
                                                <li class="breadcrumb-item active" aria-current="page">
                                                    {{ $category->name }}
                                                </li>
                                            @endif
                                        @endforeach
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach ($content['products'] as $key => $product)
                                <div class="col-md-3 mb-2 px-1">
                                    <a href="{{ route('product.details', ['name'=>$product->name]) }}" class="text-decoration-none">
                                        <div class="card product-card" style="height: 100%;">
                                            <div class="image-wrapper">
                                                <img class="card-img-top image-main lazy-load"
                                                    data-src="{{ asset('storage/' . $product->media->first()->file_path) }}"
                                                    alt="" style="min-height: 270px;"/>
                                                <img class="card-img-top image-hover lazy-load"
                                                    data-src="{{ asset('storage/' . $product->media->last()->file_path) }}"
                                                    alt="" style="min-height: 270px;"/>
                                            </div>
                                            <div class="card-body p-2">
                                                <p class="card-text">{{ $product->name }}</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach

                        </div>
                    </div>
                    <div class="card-footer p-3">
                        {{ $content['products']->links('pagination::bootstrap-4') }}
                        {{-- <div class="row">
                            <div class="col-md-6">
                                <ul class="pagination m-0">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <p class="text-right mb-0 mt-1">Showing 1 to 12 of 12 (1 Pages)</p>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="contact" class="contact-us section">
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
