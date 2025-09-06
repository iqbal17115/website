@extends('layouts.master')
@section('content')

<!-- Start Page Banner Area -->
@include('frontend.partials.breadcrumb', [ 'breadcrumbs' => $content['breadcrumbs']])
<!-- End Page Banner Area -->

<!-- Start Team Area -->
<div class="team-area">
    <div class="container">
        <div class="row">
            @if (count($content['team_lists']) > 0)
            @foreach ($content['team_lists'] as $team)
            <div class="col-lg-2 col-md-6 card m-1">
                <div class="single-team-box" style="margin-bottom: 0px;">
                    <div class="image">
                        <img src="{{ asset('storage/'.$team?->media?->file_path) }}" class="img-responsive" alt="image">
                    </div>
                    <div class="content mt-0">
                        <span class="text-dark mt-0">{{$team['name']}}</span>
                        <span class="mt-0">{{$team['designation']}}</span>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>
</div>
<!-- End Team Area -->
@endsection