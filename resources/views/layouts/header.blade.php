<!-- ***** Header Area Start ***** -->
<header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="{{ route('home') }}" class="logo"><img src="{{ asset('storage/' . $setting_content['logo']) }}" alt="person graphic" width="100" height="60"></a>

                    <!-- <h4>Spac<span>Dyna</span></h4> -->
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                        <li class="scroll-to-section"><a href="{{ route('home') }}" class="active">Home</a></li>
                        <li class="scroll-to-section">
                            <a href="{{ route('home') }}/#blog">Products</a>
                            <ul class="submenu">
                                @foreach($parent_categories as $category)
                                <li><a href="{{ route('products.list', ['name' => $category->name]) }}">{{ $category->name }}</a></li>
                                @endforeach
                                <li></li>
                            </ul>
                        </li>
                        <li class="scroll-to-section"><a href="{{ route('home') }}/#about">About</a></li>
                        <li class="scroll-to-section"><a href="{{ route('home') }}/#services">Services</a></li>

                        {{-- <li class="scroll-to-section"><a href="{{ route('home') }}/#contact">Message Us</a></li> --}}
                        <li class="scroll-to-section">
                            <div class="main-red-button"><a href="{{ route('home') }}/#contact">Contact Now</a></div>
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