@extends('layouts.master')
@section('content')
<!-- Start Page Banner Area -->
@include('frontend.partials.breadcrumb', ['breadcrumbs' => $content['breadcrumbs']])
<!-- End Page Banner Area -->

<!-- Start Client Area -->
@if (count($content['client_lists']) > 0)
<div class="team-area">
    <div class="container">
        <div class="row">
            @foreach ($content['client_lists'] as $client)
            <div class="col-lg-3 col-md-6">
                <div class="single-team-box card m-1" style="margin-bottom: 0px;">
                    <div class="image">
                        <img src="{{ asset('storage/' . $client?->media?->file_path) }}" class="img-responsive"
                            alt="image">
                    </div>

                    <div class="content text-center mt-0">
                        <span class="text-dark">{{ $client['name'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
<!-- End Client Area -->
@endsection