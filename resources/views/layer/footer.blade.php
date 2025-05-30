@php
    $locale = app()->getLocale();
    $Branch = \App\Models\contact::take(2)->get();
    $first = $Branch[0];
    $last = $Branch[1];

    if ($first) {
        if ($locale === 'th') {
            $detail1 = $first->name_TH;
            $address1 = $first->address_TH;
        } elseif ($locale === 'en') {
            $detail1 = $first->name_EN;
            $address1 = $first->address_EN;
        }
    } else {
        $detail1 = null;
    }

    if ($last) {
        if ($locale === 'th') {
            $detail2 = $last->name_TH;
            $address2 = $last->address_TH;
        } elseif ($locale === 'en') {
            $detail2 = $last->name_EN;
            $address2 = $last->address_EN;
        }
    } else {
        $detail2 = null;
    }
    $phoneone = $first->phone;
    $phonetwo = $last->phone;

@endphp

<section class="container-fluid">
    <section class="row">
        <div class="col-12 footer-contact">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-9">
                        <div class="txt-footer-contact"><img src="images/icon-mail-white.svg" alt="">
                            {{ __('message.IF YOU HAVE ANY QUERIES OR REQUIRE MORE INFO, PLEASE CONTACT US.') }}</div>
                    </div>
                    <div class="col-12 col-md-3 text-end">
                        <a href="contact.php" class="btn-blue btn-default">{{ __('message.contract us') }}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 wrap-footer">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-lg-6 col-xl-4">
                        <div class="logo-footer"><img src="images/logo.svg" alt=""></div>
                        <h2>PE LNG Co., Ltd.</h2>
                        <div class="footer-cname">{{ $detail2 }}</div>
                        <address>
                           {{ $address2 }}
                        </address>
                        <div class="footer-cname">{{ $detail1 }}</div>
                        <address>
                           {{ $address1 }}
                        </address>

                    </div>
                    <div class="col-12 col-md-5 col-lg-6 col-xl-4 footer-link-service">
                        <h3>{{ __('message.Our services') }}</h3>
                        <ul>
                            <li><a
                                    href="services-TPAcode.php">{{ __('message.Service Request Documents and TPA Code') }}</a>
                            </li>
                            <li><a
                                    href="services-Operational-Information.php">{{ __('message.Operational Information and Operation Progress') }}</a>
                            </li>
                            <li><a href="services-capabilities.php">{{ __('message.Service Capability') }}</a></li>
                            <li><a href="services-fees.php">{{ __('message.Service Fees') }}</a></li>
                            <li><a
                                    href="services-existing-capacity.php">{{ __('message.Service Request Information') }}</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-3 col-lg-6 col-xl-2 footer-link">
                        <h3>{{ __('message.Links') }}</h3>
                        <ul>
                            <li><a href="index.php">{{ __('message.home') }}</a></li>
                            <li><a href="company-profile.php">{{ __('message.about_us') }}</a></li>
                            <li><a href="procurement.php">{{ __('message.procurement') }}</a></li>
                            <li><a href="news.php">{{ __('message.News & Activities') }}</a></li>
                            <li><a href="contact.php">{{ __('message.contract us') }}</a></li>
                            <li><a href="whistleblowing.php">{{ __('message.Whistleblowing') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-4 col-lg-6 col-xl-2 footer-nopad">
                        <div class="wrap-footersocial">
                            <h3>{{ __('message.Get in Touch') }}</h3>
                            <div class="footer-info-contact">
                                <div class="footer-mail"><img src="images/footer-icon-mail.svg" alt="">
                                    contact@pe-lng.com</div>
                                <div class="footer-tel">
                                    <img src="images/footer-icon-tel.svg" alt="">
                                    <div>
                                        {{ $detail2 }} <br>
                                        <span>+66(0) 2140-1558</span>
                                    </div>
                                </div>
                                <div class="footer-tel">
                                    <img src="images/footer-icon-tel.svg" alt="">
                                    <div>
                                        {{ $detail1 }} <br>
                                        <span>+66(0) 3897 8474</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="wrap-footersocial">
                            <h3>Follow Us</h3>
                            <div class="footer-social">
                                <a href="#" target="_blank"><img src="images/facebook.svg" alt=""></a>
                                <a href="#" target="_blank"><img src="images/instagram.svg" alt=""></a>
                                <a href="#" target="_blank"><img src="images/youtube.svg" alt=""></a>
                                <a href="#" target="_blank"><img src="images/x.svg" alt=""></a>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 footer-cc">Copyright © 2025 PE LNG Co., Ltd. ALL RIGHTS RESERVED</div>
    </section>
</section>



<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/owl.carousel.js') }}"></script>
<script src="{{ asset('js/modernizr.js') }}"></script>
<script src="{{ asset('js/wow.min.js') }}"></script>
<script src="{{ asset('js/jquery.fancybox.min.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>
