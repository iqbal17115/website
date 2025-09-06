@extends('layouts.master')
@section('content')
    <div class="container" style="max-width: 1540px;">
        <div class="row details-snippet1" style="margin-top: 120px;">
            <div class="col-md-7">
                <div class="row">
                    <!-- Mini Image Previews -->
                    <div class="col-md-2 mini-preview">
                        @foreach ($content['product']?->media as $media)
                            <img class="img-fluid mini-image lazy-load" data-src="{{ asset('storage/' . $media->file_path) }}" alt="">
                        @endforeach
                    </div>
                
                    <!-- Main Image with Zoom and Scroll -->
                    <div class="col-md-10">
                        <div class="product-image-wrapper">
                            <img id="main-image" class="img-fluid lazy-load"
                                data-src="{{ asset('storage/' . $content['product']?->media?->first()?->file_path) }}"
                                alt="">
                        </div>
                    </div>
                </div>                              

            </div>
            <div class="col-md-5">
                <div class="category"><span class="theme-text">Category:</span>
                    {{ $content['product']['category']['name'] }}</div>
                <div class="title">{{ $content['product']['name'] }}</div>
                <div class="brief-description">
                    {!! $content['product']['short_description'] !!}
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{ route('home') }}/#contact" class="btn addBtn btn-block">Message</a>
                    </div>
                    <div class="col-md-6"><a href="{{ route('home') }}/#contact" class="btn addBtn btn-block">Contact Us</a></div>
                </div>

            </div>
        </div>

        <div class="additional-details my-5 text-center">
            <!-- Nav pills -->
            <ul class="nav nav-tabs justify-content-center">
                <li class="nav-tabs">
                    <a class="nav-link active" data-toggle="tab" data-bs-toggle="tab" href="#home">Description</a>
                </li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content mt-4 mb-3">
                <div class="tab-pane container active" id="home">
                    <div class="description">
                        {!! $content['product']['details'] !!}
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
