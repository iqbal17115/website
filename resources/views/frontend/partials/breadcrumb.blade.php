@if(isset($breadcrumbs))
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h3>{{ $breadcrumbs[count($breadcrumbs) - 1]['title'] }}</h3>
                <ul>
                    @foreach ($breadcrumbs as $index => $breadcrumb)
                        <li>
                            @if ($breadcrumb['url'])
                                <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                            @else
                                {{ $breadcrumb['title'] }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="page-banner-shape-1" data-speed="0.08" data-revert="true">
            <img src="{{ URL::asset('plod/assets/images/page-banner/shape-1.png') }}" alt="image">
        </div>
        <div class="page-banner-shape-2" data-speed="0.08" data-revert="true">
            <img src="{{ URL::asset('plod/assets/images/page-banner/shape-2.png') }}" alt="image">
        </div>
        <div class="page-banner-shape-3" data-speed="0.08" data-revert="true">
            <img src="{{ URL::asset('plod/assets/images/page-banner/shape-3.png') }}" alt="image">
        </div>
        <div class="page-banner-shape-4" data-speed="0.08" data-revert="true">
            <img src="{{ URL::asset('plod/assets/images/page-banner/shape-4.png') }}" alt="image">
        </div>
    </div>
@endif
