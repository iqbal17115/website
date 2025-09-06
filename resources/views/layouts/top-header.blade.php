        <!-- Start Top Header Area -->
        <div class="header-information" style="padding: 10px;">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-6">
                    <ul class="top-header-content">
                        <li style="margin-bottom: 0px;">
                            <i class="ri-customer-service-line text-light"></i>
                            @php
                            $phoneNumbers = explode(',', $setting_content['phone']);
                            $firstPhoneNumber = trim($phoneNumbers[0]);
                            @endphp
                            <a href="tel:{{ $setting_content['phone'] }}" class="text-light">{{ $firstPhoneNumber }}</a>
                        </li>

                        <li style="margin-bottom: 0px;">
                            <i class="ri-earth-line text-light"></i>
                            @php
                            $emails = explode(',', $setting_content['email']);
                            $firstEmail = trim($emails[0]);
                            @endphp
                            <a href="mailto:{{ $setting_content['email'] }}" class="text-light">{{ $firstEmail }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="top-header-area"
            style="background: linear-gradient(90deg, rgba(255, 65, 76, 0.96) 0%, #FF8760 100%); padding-top: 10px; padding-bottom: 10px;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-6">
                        <ul class="top-header-content">
                            <li>
                                <i class="ri-customer-service-line text-light"></i>
                                @php
                                $firstPhoneNumber = trim($phoneNumbers[0]);
                                @endphp
                                <a href="tel:{{ $setting_content['phone'] }}"
                                    class="text-light">{{ $firstPhoneNumber }}</a>
                            </li>

                            <li>
                                <i class="ri-earth-line text-light"></i>
                                @php
                                $firstEmail = trim($emails[0]);
                                @endphp
                                <a href="mailto:{{ $setting_content['email'] }}"
                                    class="text-light">{{ $firstEmail }}</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-5 col-md-6">
                        <ul class="top-header-optional">
                            <li>
                                <a href="{{ $setting_content['facebook'] }}" target="_blank">
                                    <i class="ri-facebook-fill text-light"></i>
                                </a>
                                <a href="{{ $setting_content['twitter'] }}" target="_blank">
                                    <i class="ri-twitter-fill text-light"></i>
                                </a>
                                <a href="{{ $setting_content['linkedin'] }}" target="_blank">
                                    <i class="ri-linkedin-fill text-light"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Top Header Area -->