<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Setting') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5>Setting</h5>
                @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger text-center">{{ session('error') }}</div>
                @endif
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <form action="{{ route('setting.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <input type="text" name="company_name" id="company_name"
                                    value="{{$setting_content['company_name']}}" class="form-control"
                                    placeholder="Enter Company Name" required>
                            </div>
                        </div>
                        <!-- end col -->
                        <div class="col-md-12">
                            <hr>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="company_title_1">Company Title 1</label>
                                <input type="text" name="company_title_1" id="company_title_1"
                                    value="{{$setting_content['company_title_1']}}" class="form-control"
                                    placeholder="Enter Company Title">
                            </div>
                        </div>
                        <!-- end col -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="company_title_2">Company Title 2</label>
                                <input type="text" name="company_title_2" id="company_title_2"
                                    value="{{$setting_content['company_title_2']}}" class="form-control"
                                    placeholder="Enter Company Title">
                            </div>
                        </div>
                        <!-- end col -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="company_title_3">Company Title 3</label>
                                <input type="text" name="company_title_3" id="company_title_3"
                                    value="{{$setting_content['company_title_3']}}" class="form-control"
                                    placeholder="Enter Company Title">
                            </div>
                        </div>
                        <!-- end col -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="address_1">Address 1</label>
                                <input type="text" name="address_1" id="address_1"
                                    value="{{$setting_content['address_1']}}" class="form-control"
                                    placeholder="Enter Address 1">
                            </div>
                        </div>
                        <!-- end col -->

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="address_2">Address 2</label>
                                <input type="text" name="address_2" id="address_2"
                                    value="{{$setting_content['address_2']}}" class="form-control"
                                    placeholder="Enter Address 2">
                            </div>
                        </div>
                        <!-- end col -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="address_3">Address 3</label>
                                <input type="text" name="address_3" id="address_3"
                                    value="{{$setting_content['address_3']}}" class="form-control"
                                    placeholder="Enter Address 3">
                            </div>
                        </div>
                        <!-- end col -->

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" id="phone" value="{{$setting_content['phone']}}"
                                    class="form-control" placeholder="Enter Phone">
                            </div>
                        </div>
                        <!-- end col -->

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="text" name="email" id="email" value="{{$setting_content['email']}}"
                                    class="form-control" placeholder="Enter Email">
                            </div>
                        </div>
                        <!-- end col -->

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="google_map_address">Google Map Address</label>
                                <input type="text" name="google_map_address" id="google_map_address"
                                    value="{{$setting_content['google_map_address']}}" class="form-control"
                                    placeholder="Enter Google Map Address">
                            </div>
                        </div>
                        <!-- end col -->
                        <div class="col-md-12">
                            <hr>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="facebook">Facebook</label>
                                <input type="text" name="facebook" id="facebook"
                                    value="{{$setting_content['facebook']}}" class="form-control"
                                    placeholder="Facebook">
                            </div>
                        </div>
                        <!-- end col -->

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="linkedin">Linkedin</label>
                                <input type="text" name="linkedin" id="linkedin"
                                    value="{{$setting_content['linkedin']}}" class="form-control"
                                    placeholder="Linkedin">
                            </div>
                        </div>
                        <!-- end col -->

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="twitter">Twitter</label>
                                <input type="text" name="twitter" id="twitter" value="{{$setting_content['twitter']}}"
                                    class="form-control" placeholder="Twitter">
                            </div>
                        </div>
                        <!-- end col -->

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="instagram">Instagram</label>
                                <input type="text" name="instagram" id="instagram"
                                    value="{{$setting_content['instagram']}}" class="form-control"
                                    placeholder="Instagram">
                            </div>
                        </div>
                        <!-- end col -->
                        <div class="col-md-12">
                            <hr>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="logo">Logo</label>
                                <input type="file" name="logo" id="logo" class="form-control">
                            </div>
                            @if ($setting_content['logo'])
                            <center>
                                <img src="{{ asset('storage/' . $setting_content['logo']) }}" class="rounded"
                                    style="width: 40px; height: 40px;" />
                            </center>
                            @endif
                        </div>
                        <!-- end col -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="image">Image</label>
                                <input type="file" name="image" id="image" class="form-control">
                            </div>
                            @if ($setting_content['image'])
                            <center>
                                <img src="{{ asset('storage/' . $setting_content['image']) }}" class="rounded"
                                    style="width: 40px; height: 40px;" />
                            </center>
                            @endif
                        </div>
                        <!-- end col -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="focus_image">Focus Image</label>
                                <input type="file" name="focus_image" id="focus_image" class="form-control">
                            </div>
                            @if ($setting_content['focus_image'])
                            <center>
                                <img src="{{ asset('storage/' . $setting_content['focus_image']) }}" class="rounded"
                                    style="width: 40px; height: 40px;" />
                            </center>
                            @endif
                        </div>
                        <!-- end col -->
                        <div class="col-md-12">
                            <hr>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="about_us_details">About Us</label>
                                <textarea name="about_us_details" id="about_us_details"
                                    class="form-control">{{$setting_content['about_us_details']}}</textarea>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->
                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
    $('#about_us_details').summernote({
        height: 120
    });
    </script>
    @endpush
</x-app-layout>