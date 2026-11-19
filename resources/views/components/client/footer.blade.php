<?php
$currenturl = url()->current();
$currenturl = explode("/",$currenturl);
if(in_array("rydholms-dammodehus", $currenturl)){
    $is_rydholms = 1;
}else{
    $is_rydholms = 0;
}
?>
<footer class="plus_border vendor_footer">
    <div class="container margin_60_35">
        <?php if(in_array("listings", $currenturl)){ ?>
        <div id="tree_structure_listings" ></div>
        <?php } ?>
        <?php if(in_array("shop", $currenturl)){ ?>
        <div id="tree_structure_shop" ></div>
        <?php } ?>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <a data-toggle="collapse" data-target="#collapse_ft_1" aria-expanded="true" aria-controls="collapse_ft_1" class="collapse_bt_mobile">
                    <h3>{{__("message.footer_text_quick_links")}}</h3>
                    <div class="circle-plus opened"> <div class="horizontal"></div> <div class="vertical"></div> </div>
                </a>
                <div class="collapsed show" id="collapse_ft_1">
                    <ul class="links">
                        <li class="notranslate"> <a class="sk_fade" href="{{ route('listing') }}"> Companies {{-- {{__("message.menu_text_listing")}} --}} </a></li>
                        <li><a href="{{ route('shop') }}">{{__("Shop")}}</a></li>
                        <li><a href="{{ route('about') }}">{{__("message.footer_text_about")}}</a></li>
                        <li><a  href="{{ route('terms-and-condition') }}">{{__("message.footer_text_terms_and_conditions")}}</a> </li>
                        <li><a href="{{ route('privacy-policy') }}">{{__("message.footer_text_privacy_policy")}}</a></li>
                        <li><a href="{{ route('faq') }}">{{__("message.footer_text_faq")}}</a></li>
                        <li><a href="{{ route('event') }}">{{__("Events")}}</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <a data-toggle="collapse" data-target="#collapse_ft_2" aria-expanded="false"
                    aria-controls="collapse_ft_2" class="collapse_bt_mobile">
                    <h3>{{__("message.footer_text_categories")}}</h3>
                    <div class="circle-plus closed">
                        <div class="horizontal"></div>
                        <div class="vertical"></div>
                    </div>
                </a>
                <div class="collapse show" id="collapse_ft_2">
                    <?php $parent_category = Helper::getAllParentCategory(); ?>
                    @foreach($parent_category as $rowdata)
                    <?php $categoryName = Helper::getSeoUrl($rowdata->name); ?>
                    <ul class="links" id="footer_category" style="margin:0px;">
                        <li> <a class="sk_fade" href="<?php echo url('/listings?cat='.$rowdata->id); ?>" {{$rowdata->id}}>{{ $rowdata->name }}</a> </li>
                    </ul>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <a data-toggle="collapse" data-target="#collapse_ft_3" aria-expanded="false"
                    aria-controls="collapse_ft_3" class="collapse_bt_mobile">
                    <h3>{{__("message.footer_text_contacts")}}</h3>
                    <div class="circle-plus closed">
                        <div class="horizontal"></div>
                        <div class="vertical"></div>
                    </div>
                </a>
                <?php $countryName = Helper::getCountryName($data['footerData']->country); ?>
                <div class="collapse show" id="collapse_ft_3">
                    <ul class="contacts">
                        <li><i class="fa fa-home" aria-hidden="true"></i>{{$countryName->name??''}}</li>
                        <li><i class="fa fa-phone" aria-hidden="true"></i>{{ $data['footerData']->phone??'' }}</li>
                        <li><i class="fa fa-envelope" aria-hidden="true"></i> <a href="mailto:<?php echo $data['footerData']->system_email ?>">{{ $data['footerData']->system_email }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="social-links">
                    <h5>{{__("message.footer_text_follow_us")}}</h5>
                    <ul>
                        <li><a href="{{ $data['socialfooterData']->facebook_link }}"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="{{ $data['socialfooterData']->twitter_link }}"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                        <li><a href="{{ $data['socialfooterData']->google_link }}"><i class="fa fa-google" aria-hidden="true"></i></a></li>
                        <li><a href="{{ $data['socialfooterData']->instagram_link }}"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                    </ul>


                @php
                    $getCountry = Helper::userCityCountryName()['country'];
                    $getCity = Helper::userCityCountryName()['city'];
                @endphp

                <div class="qr-code" style="display:block !important; visibility:visible !important; opacity:1 !important; position:relative; z-index:9999;">
                    <a href="{{ url('/').'?country='.$getCountry.'&city='.$getCity }}" target="_blank" style="color: #1f3864; font-size: 12px; text-decoration: none;">
                        {!! QrCode::size(70)->color(31, 56, 100)->generate(url('/').'?country='.$getCountry.'&city='.$getCity) !!}
                    </a>
                </div>
                <button type="button" class="footer-company-detail__install" id="install-mobile-app" aria-haspopup="dialog">
                    <i class="fa fa-download" aria-hidden="true"></i>
                    Download App
                </button>

                </div>
            </div>
        </div>
        <!-- /row-->
        <hr>
        <div class="row justify-content-end">
            <div class="col-lg-8 col-12">
                <ul id="additional_links">
                    <li><a href="{{ route('about') }}">{{__("message.footer_text_about")}}</a></li>
                    <li><a href="{{ route('terms-and-condition') }}">{{__("message.footer_text_terms_and_conditions")}}</a></li>
                    <li><a href="{{ route('privacy-policy') }}">{{__("message.footer_text_privacy_policy")}}</a></li>
                    <li><a href="{{ route('faq') }}">{{__("message.footer_text_faq")}}</a></li>
                    <li><a href="#cookie-consent" data-cookie-settings>{{ app()->getLocale() === 'sv' ? 'Cookieinställningar' : 'Cookie Settings' }}</a></li>
                    <li><a href="{{ route('page.sitemap') }}">{{__("Sitemap")}}</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<dialog class="footer-company-detail__install-dialog" id="install-mobile-app-help" aria-labelledby="install-mobile-app-title">
    <div class="footer-company-detail__install-dialog-content">
        <h2 id="install-mobile-app-title">Install ToLocal.shop</h2>
        <p id="install-mobile-app-instructions"></p>
        <button type="button" id="close-install-mobile-app-help">Got it</button>
    </div>
</dialog>
<style>
    .footer-company-detail__install {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 15px 0px;
        padding: 5px 15px;
        border: 0;
        border-radius: 6px;
        background: #2f4a7c;
        color: #fff;
        font: inherit;
        cursor: pointer;
    }

    .footer-company-detail__install:hover,
    .footer-company-detail__install:focus-visible {
        background: #20365e;
    }

    .footer-company-detail__install-dialog {
        width: min(90vw, 420px);
        padding: 0;
        border: 0;
        border-radius: 10px;
        color: #0f172a;
    }

    .footer-company-detail__install-dialog::backdrop {
        background: rgba(15, 23, 42, 0.55);
    }

    .footer-company-detail__install-dialog-content {
        padding: 24px;
    }

    .footer-company-detail__install-dialog-content h2 {
        margin: 0 0 12px;
        font-size: 22px;
    }

    .footer-company-detail__install-dialog-content p {
        margin: 0 0 20px;
        line-height: 1.6;
    }

    .footer-company-detail__install-dialog-content button {
        padding: 8px 16px;
        border: 0;
        border-radius: 6px;
        background: #2f4a7c;
        color: #fff;
        cursor: pointer;
    }
</style>
<script>
    (function () {
        var installButton = document.getElementById('install-mobile-app');
        var helpDialog = document.getElementById('install-mobile-app-help');
        var instructions = document.getElementById('install-mobile-app-instructions');
        var closeHelpButton = document.getElementById('close-install-mobile-app-help');
        var deferredInstallPrompt = null;
        var isIos = /iPhone|iPad|iPod/i.test(navigator.userAgent)
            || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

        if (!installButton || !helpDialog || !instructions || !closeHelpButton) {
            return;
        }

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(function (error) {
                console.error('Service worker registration failed:', error);
            });
        }

        window.addEventListener('beforeinstallprompt', function (event) {
            event.preventDefault();
            deferredInstallPrompt = event;
        });

        window.addEventListener('appinstalled', function () {
            deferredInstallPrompt = null;
        });

        installButton.addEventListener('click', async function () {
            if (deferredInstallPrompt) {
                deferredInstallPrompt.prompt();
                await deferredInstallPrompt.userChoice;
                deferredInstallPrompt = null;
                return;
            }

            instructions.textContent = isIos
                ? 'In Safari, tap Share, then choose “Add to Home Screen”.'
                : 'Open your browser menu and choose “Install app” or “Add to Home Screen”.';
            helpDialog.showModal();
        });

        closeHelpButton.addEventListener('click', function () {
            helpDialog.close();
        });
    })();
</script>
<!--/footer-->
</div>

<!-- Back to top button -->
<div id="toTop"></div>

<x-cookie-consent />

<script src="{{ asset('assets/client/js/3_5_1_jquery.min.js') }}" ></script>
<script src="{{ asset('assets/bootstrap/dist/js/bootstrap.bundle.min.js') }}"  @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/js/waves.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/bootstrap-toggle.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/jquery.ui.touch-punch.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/select2.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/popper.min.js') }}" ></script>
<script src="{{ asset('assets/js/fontawesome-iconpicker.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/tab-script.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/js/jquery.scrollbar.min.js') }}"  @if(Request::is('/')) defer @endif></script>

<!-- COMMON SCRIPTS -->
<script src="{{ asset('assets/client/js/common_scripts.js') }}"  @if(Request::is('/')) defer @endif></script>

<script src="{{ asset('assets/client/js/functions.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/validate.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/bootstrap-tagsinput.min.js') }}" @if(Request::is('/')) defer @endif></script>
<!-- INPUT QUANTITY  -->
<script src="{{ asset('assets/client/js/input_qty.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/custom.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/toastr.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/markerclusterer.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/lightbox.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/4_8_select2.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/bootstrap.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/owl.carousel.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/jquery.maskedinput.js') }}" @if(Request::is('/')) defer @endif></script>
<?php if(!in_array("listings", $currenturl)){ ?>
    <script src="{{ asset('assets/client/js/jquery-ui.min.js') }}" @if(Request::is('/')) defer @endif></script>
    <script src="{{ asset('assets/js/fontawesome-iconpicker.min.js') }}" @if(Request::is('/')) defer @endif></script>
    <script src="{{ asset('assets/client/js/leaflet.js') }}" @if(Request::is('/')) defer @endif></script>
<?php } ?>
<script src="{{ asset('assets/js/jquery.datetimepicker.full.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/js/jquery.exzoom.js') }}" @if(Request::is('/')) defer @endif></script>
<script type="text/javascript" src="{{ asset('assets/client/js/jquery.cookie.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/client/js/bootstrap3-typeahead.min.js') }}" ></script>
<script data-consent-category="functional" data-consent-src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_API_KEY') }}&amp;language=en&amp;callback=initializeGoogleMaps&amp;loading=async&amp;libraries=places"></script>


<script src="{{ asset('assets/client/js/owl.carousel.min.js') }}" @if(Request::is('/')) defer @endif></script>
<script src="{{ asset('assets/js/aos.js') }}" @if(Request::is('/')) defer @endif></script>

<script type="text/javascript" @if(Request::is('/')) defer @endif>

var baseUrl = "{{URL::to('/')}}";

<?php if(!in_array("listings", $currenturl) && !in_array("shoppingcard", $currenturl) && !in_array("competitions", $currenturl)){ ?>

function showPosition() {

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function (position) {
                var positionInfo1 = position.coords.latitude;
                var positionInfo2 = position.coords.longitude;
                document.getElementById("lati").value = positionInfo1;
                document.getElementById("long").value = positionInfo2;
                setCookie('latitude', positionInfo1, 7);
                setCookie('longitude', positionInfo2, 7);

                var geocoder = new google.maps.Geocoder();
                var latlng = new google.maps.LatLng(positionInfo1, positionInfo2);

                // geocoder.geocode({ location: latlng }, function (results, status) {
                //     var session_city = "{{ session()->get('filter_city') }}";

                //     if (!session_city || session_city === 'Not found') {
                //         if (status === google.maps.GeocoderStatus.OK && results) {
                //             // Get city from results
                //             let city;
                //             for (let i = 0; i <= 2; i++) {
                //                 if (results[i]?.plus_code) {
                //                     const cityDetails = results[i].plus_code.compound_code.split(",");
                //                     city = cityDetails[0]?.split(" ")[1];
                //                     $.ajax({
                //                         url: baseUrl + '/setCityinSession',
                //                         type: "POST"
                //                         , data: {
                //                             city_name: city , _token: '{{csrf_token()}}'
                //                         }
                //                         , dataType: 'json'
                //                         , success: function(result) {
                //                             //location.reload();
                //                         }
                //                     });

                //                     break;
                //                 }
                //             }
                //             if (city) {
                //                 $(".select_city_home #select2-city_name-container").text(city);
                //                 $(".logo_city_name").text(city);

                //                     $.ajax({
                //                         url: baseUrl + '/setCityinSession',
                //                         type: "POST"
                //                         , data: {
                //                             city_name: city , _token: '{{csrf_token()}}'
                //                         }
                //                         , dataType: 'json'
                //                         , success: function(result) {
                //                             //location.reload();
                //                         }
                //                     });
                //             }
                //         }
                //     } else {
                //         $(".select_city_home #select2-city_name-container").text(session_city);
                //         $(".logo_city_name").text(session_city);
                //     }
                // });

                geocoder.geocode({ location: latlng }, function (results, status) {

                    const sessionCity = @json(session()->get('filter_city'));

                    // If city already exists in session
                    if (sessionCity && sessionCity !== 'Not found') {
                        $(".select_city_home #select2-city_name-container, .logo_city_name").text(sessionCity);
                        return;
                    }
                    // Validate geocoder response
                    if (status !== google.maps.GeocoderStatus.OK || !results?.length) {
                        return;
                    }

                    let city = '';
                    // Find city from plus_code
                    for (const result of results.slice(0, 3)) {
                        if (result.plus_code?.compound_code) {
                            city = result.plus_code.compound_code
                                .split(',')[0]
                                ?.split(' ')
                                ?.slice(1)
                                ?.join(' ')
                                ?.trim();

                            if (city) break;
                        }
                    }
                    if (!city) return;
                    // Update UI
                    $(".select_city_home #select2-city_name-container, .logo_city_name").text(city);
                    // Save city in session
                    $.ajax({
                        url: `${baseUrl}/setCityinSession`,
                        type: 'POST',
                        data: {
                            city_name: city,
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: 'json'
                    });
                });

                setTimeout(function () {
                    callAjax(positionInfo1, positionInfo2);
                }, 2000);

                function callAjax(lati, long) {
                    var form = $("form#latlongform");
                    $.ajax({
                        url: form.attr("action"),
                        type: "get",
                        data: { lati, long },
                        success: function (response) {
                        },
                    });
                }
            },
            function (error) {
                //console.error("Geolocation error:", error);
                //toastr.error("You have denied access to location. Please allow location access or select your city for better experience.");
                $.ajax({
                        url: `${baseUrl}/setCityinSession`,
                        type: 'POST',
                        data: {
                            city_name: 'Varberg',
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: 'json'
                    });
            },
            { enableHighAccuracy: true } // Enable high accuracy
        );
    } else {
        alert("Sorry, your browser does not support HTML5 geolocation.");
    }
}
window.onload = showPosition;
<?php } ?>

function initializeGoogleMaps() {
    if (typeof showPosition === 'function') {
        showPosition();
    }
    if (typeof initAutocomplete === 'function') {
        initAutocomplete();
    }
}

    $(document).ready(function() {

        $(document).on('click', '#mm-navbarDropdown', function (e) {
            e.preventDefault();
            $(this).next('.dropdown-menu').toggleClass('show');
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('#mm-navbarDropdown, .dropdown-menu').length) {
                $('.dropdown-menu').removeClass('show');
            }
        });

        $(document).on('click', '.dropdown-toggle', function () {
            $(this).toggleClass('active');
        });


        $('#profile_pic').on('change', function() {
            var file = this.files[0];

            if (!file) {
                alert("No file selected!");
                return;
            }

            var formData = new FormData();
            formData.append('profile_pic', file);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            console.log("CSRF Token:", $('meta[name="csrf-token"]').attr('content')); // Debugging
            console.log("FormData contains:", formData.get("profile_pic")); // Debugging

            $.ajax({
                url: "{{ route('profile.upload') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === "success") {
                        toastr.success(response.message);
                        setTimeout(
                        function()
                        {
                            window.location.reload();
                        }, 2000);

                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.message; // Laravel validation errors
                        var errorMsg = "";
                        $.each(errors, function(key, value) {
                            errorMsg += value[0] + "\n"; // Get first error message for each field
                        });
                        toastr.error(errorMsg);
                    } else {
                        toastr.error("Something went wrong!");
                    }
                }
            });
        });

    });

    function loadFacebookSdk() {
        if (document.getElementById('facebook-jssdk')) {
            return;
        }
        var script = document.createElement('script');
        script.id = 'facebook-jssdk';
        script.src = 'https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.10&appId=1094630054423850';
        document.head.appendChild(script);
    }
    document.addEventListener('cookie-consent:category-enabled', function (event) {
        if (event.detail.category === 'marketing') {
            loadFacebookSdk();
        }
    });
    if (window.CookieConsent && window.CookieConsent.has('marketing')) {
        loadFacebookSdk();
    }
    function fb_share(dynamic_link, dynamic_title) {
        var app_id = '1094630054423850';
        var pageURL = "https://www.facebook.com/dialog/feed?app_id=" + app_id + "&link=" + dynamic_link;
        var w = 600;
        var h = 400;
        var left = (screen.width / 2) - (w / 2);
        var top = (screen.height / 2) - (h / 2);
        window.open(pageURL, dynamic_title, 'toolbar=no, location=no, directories=no, status=no, menubar=yes, scrollbar=no, resizeable=no, cpoyhistory=no, width=' + 800 + ', height=' + 650 + ', top=' + top + ', left=' + left)
        return false;
    }

    function googleTranslateElementInit() {
        const pageLanguage = '{{ app()->getLocale() }}';
        const googleTranslateCookie = document.cookie.split(';')
            .map(cookie => cookie.trim())
            .find(cookie => cookie.indexOf('googtrans=') === 0);
        const savedTranslation = googleTranslateCookie
            ? decodeURIComponent(googleTranslateCookie.substring('googtrans='.length))
            : null;
        if (pageLanguage === 'sv' && (!savedTranslation || savedTranslation === '/sv/sv')) {
            document.cookie = 'googtrans=/en/sv; Path=/; SameSite=Lax';
        }

        const translateOptions = {
            pageLanguage: pageLanguage,
            includedLanguages: 'fr,es,sv,da,no,fi,de,en',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            multilanguagePage: true,
            autoDisplay: false,
        };

        const isDesktop = window.innerWidth > 768;
        const targetElement = isDesktop
            ? (document.getElementById('google_translate_element') || document.getElementById('google_translate_element_home'))
            : (document.getElementById('google_translate_element_mobile') || document.getElementById('google_translate_element_home'));

        if (targetElement) {
            new google.translate.TranslateElement(translateOptions, targetElement.id);
        }

        window.addEventListener('resize', () => {
            const isDesktop = window.innerWidth > 768;
            const desktopElement = document.getElementById('google_translate_element');
            const mobileElement = document.getElementById('google_translate_element_mobile');
            if (desktopElement) {
                desktopElement.style.display = isDesktop ? 'block' : 'none';
            }
            if (mobileElement) {
                mobileElement.style.display = isDesktop ? 'none' : 'block';
            }
        });
    }

</script>
<script data-consent-category="functional">CookieConsent.loadScript('https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit', 'functional');</script>


<script type="text/javascript" @if(Request::is('/')) defer @endif>
    var baseUrl = "{{URL::to('/')}}";
    $(document).ready(function() {

        $("#loader").fadeOut("slow");
        var $categorySelect = $('#cat_list');
        if ($categorySelect.length) {
            if ($categorySelect.next('.nice-select').length) {
                $categorySelect.niceSelect('destroy');
            }
            $categorySelect.select2({ width: '100%' });
        }

        $('.sk_fade').on('click', function() {
            $('.AJloader').show();
            setTimeout(
            function() {
                $('.loader').show();
            }, 1000);
        });
        $('.sk_fade_only').on('click', function() {
            $('.AJloader').show();
        });

        $('#staticBackdrop').modal('show');


        setTimeout(function() {
            $('#tree_structure').on("click", function() {
                $('#tree_structure_v').toggle();
                $('.tree-stuc .collapse').removeClass('show');
            });
        }, 2000);

        if (window.matchMedia("(max-width: 1200px)").matches) {
            $("#mm-google_translate_element").attr("id", "google_translate_element");
        }

        $.ajax({
            url: "{{ route('load.tree.structure.listings') }}",
            type: 'GET',
            success: function(response) {
                $('#tree_structure_listings').html(response);

                $('#tree_structure2').on("click", function() {
                    $('#tree_structure_v2').toggle();
                    $('.tree-stuc .collapse').removeClass('show');
                });

                setTimeout(
                function()
                {
                    $('#tagsname').select2({
                        placeholder: "Search tags"
                    });
                }, 2000);
            }
        });

        $.ajax({
            url: "{{ route('load.tree.structure.shop') }}",
            type: 'GET',
            success: function(response) {
                $('#tree_structure_shop').html(response);

            }
        });

        $('#map').addClass('notranslate');

        $('[data-toggle="tooltip"]').tooltip();
        if('{{ $expired_plan }}' == 1){
            toastr.error("The auto-payment mode for your plan has been deactivated because there has been a change in the plan's price. Please purchase the updated plan to reactivate the auto-payment mode.")
        }
        setTimeout(function(){
            $("div.alert-success").remove();
        }, 5000 ); // 5 secs

        $('#signup_p').on('click', function (){
            $('.login_p').hide();
            $('.register_p').show();
        });

        $('#signin_p').on('click', function (){
            $('.login_p').show();
            $('.register_p').hide();
        });

        AOS.init();

        setTimeout(function() {
            var googtransCookie = $.cookie('googtrans');
            if (googtransCookie) {
                var arr = googtransCookie.split('/');
                $.ajax({
                    url: '{{url("change-language")}}/' + arr[2]
                    , success: function(response) { }
                });
            }
        }, 1000);

        setTimeout( function(){
            $('.VIpgJd-ZVi9od-xl07Ob-lTBxed').contents().unwrap();
        }, 1000);
        $('#google_translate_element2').on("click", function () {

            $("iframe").contents().find(".goog-te-menu2-item div, .goog-te-menu2-item:link div, .goog-te-menu2-item:visited div, .goog-te-menu2-item:active div") //, .goog-te-menu2 *
            .css({
                'color': '#544F4B',
                'background-color': '#e3e3ff',
                'font-family': '"Open Sans",Helvetica,Arial,sans-serif'
            });

            $("iframe").contents().find(".goog-te-menu2-item div").hover(function () {
                $(this).css('background-color', '#17548d').find('span.text').css('color', '#e3e3ff');
            }, function () {
                $(this).css('background-color', '#e3e3ff').find('span.text').css('color', '#544F4B');
            });

            // Change Google's default blue border
            $("iframe").contents().find('.goog-te-menu2').css('border', '1px solid #17548d');
            $("iframe").contents().find('.goog-te-menu2').css('background-color', '#e3e3ff');
            // Change the iframe's box shadow
            $(".goog-te-menu-frame").css({
                '-moz-box-shadow': '0 3px 8px 2px #666666',
                '-webkit-box-shadow': '0 3px 8px 2px #666',
                'box-shadow': '0 3px 8px 2px #666'
            });
        });
    });
    // End document ready

    function charCount(textvalue, id, maxlenght) {
        var len = 0;
        len = textvalue.length
        if (len > maxlenght) {
            return false;
        } else if (len > 0) {
            if ($(".errorshortcontent").length >= 1) {
                $('.errorshortcontent').remove();
            }
            $("#" + id).after("<span class='text-danger errorshortcontent'>" + (maxlenght - len) + "/" + (maxlenght) + " characters left! </span>");
        } else {
            if ($(".errorshortcontent").length >= 1) {
                $('.errorshortcontent').remove();
            }
            $("#" + id).after("<span class='text-danger errorshortcontent'>" + (maxlenght - len) + "/" + (maxlenght) + " characters left! </span>");
        }
    }

    window.addEventListener("pageshow", function(event) {
        var historyTraversal = event.persisted || (typeof window.performance != "undefined" && window.performance.navigation.type === 2);
        if (historyTraversal) {
            window.location.reload();
        }
    });
    function loginAlert() {
        toastr.error('You will need to login first')
    }
    function getCookie(cookieName) {
        return $.cookie(cookieName);
    }
    function showAjaxModal(url, header) {
        // SHOWING AJAX PRELOADER IMAGE
        jQuery('#modal_ajax .modal-body').html('<div style="text-align:center;margin-top:200px;"><img src="assets/client/images/bg-pattern-light.svg" /></div>');
        jQuery('#modal_ajax .modal-title').html('...');
        // LOADING THE AJAX MODAL
        jQuery('#modal_ajax').modal('show', {
            backdrop: 'true'
        });
        $.ajax({
            url: url
            , success: function(response) {
                jQuery('#modal_ajax .modal-body').html(response);
                jQuery('#modal_ajax .modal-title').html(header);
            }
        });
    }

    /* for auto-search in listing name and tags */
    var route = "{{ url('autocomplete-search') }}";
    var token = "{{ csrf_token() }}";

        var path = "{{ route('autocomplete') }}";
        $('#search').typeahead({
            source: function(query, process) {
                return $.get(path, {
                    query: query
                }, function(data) {
                    return process(data);
                });
            }
            , minLength: 4
        });

        $('#searchquerylisting').typeahead({

            source: function (query, process) {
                 $('#AJloader').show();
                 console.log("Query:", query);
                 console.log("Route:", route);
                return $.get(route, {
                    query: query, _token:token, type:"listings"
                }, function (data) {
                    $('#AJloader').hide();
                    return process(data);

                });
            }
        });

        $('#search_string').typeahead({
            source: function (query, process) {
                return $.get(route, {
                    query: query, _token:token, type:"product"
                }, function (data) {
                    return process(data);
                });
            }
        });

        function getchangeTheSessionData(selcity) {
            $('#AJloader').show();
            var selobj = selcity.value;
            $.ajax({
                url: baseUrl + '/setCityinSession',
                type: "POST"
                , data: {
                    city_name: selobj , _token: '{{csrf_token()}}'
                }
                , dataType: 'json'
                , success: function(result) {
                    $('#AJloader').hide(); location.reload();
                }
            });
        }
        function getchangeTheSessionDataHome(selcity) {

            $('#AJloader').show();
            var selobj = selcity.value;
            $.ajax({
                url: baseUrl + '/setCityinSession',
                type: "POST"
                , data: {
                    city_name: selobj , _token: '{{csrf_token()}}'
                }
                , dataType: 'json'
                , success: function(result) {
                    $('#AJloader').hide();
                    //location.reload();
                    window.location.href = "{{ url('/') }}";
                }
            });
        }

        function updateSessionDistance(distance) {
            $('#AJloader').show();
            var selobj = distance.value;
            if(selobj == 0){
                $('#AJloader').hide();
                toastr.error('Please select distance.')
                return false;
            }
            $.ajax({
                url: baseUrl + '/updateDistanceSessionData',
                type: "POST"
                , data: {
                    distance: selobj
                    , _token: '{{csrf_token()}}'
                }
                , dataType: 'json'
                , success: function(result) {
                    $('#AJloader').hide();
                    location.reload();
                }
            });
        }



        $('.pop_home_btn').on('click', function() {
            setTimeout(function() {

                $.getJSON('https://api.db-ip.com/v2/free/self', function(data) {
                    //console.log(JSON.stringify(data.countryCode, null, 2));
                    let countryCode = JSON.stringify(data.countryCode, null, 2);

                    var googtrans_hold = $.cookie("googtrans2");
                    var googtrans = $.cookie("googtrans");
                    if(countryCode == '"IN"'){ //India
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/en", { expires: 90, path: '/' });
                        }
                    }else if(countryCode == '"ES"'){ //Spain
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/es", { expires: 90, path: '/' });
                        }
                    }else if(countryCode == '"SE"'){ //Sweden
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/sv", { expires: 90, path: '/' });
                        }
                    }else if(countryCode == '"NO"'){ //Norway
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/no", { expires: 90, path: '/' });
                        }
                    }else if(countryCode == '"DE"'){ //Germany
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/de", { expires: 90, path: '/' });
                        }
                    }else if(countryCode == '"FR"'){ //France
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/fr", { expires: 90, path: '/' });
                        }
                    }else if(countryCode == '"FI"'){ //Finland
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/fi", { expires: 90, path: '/' });
                        }
                    }else if(countryCode == '"DK"'){ //Denmark
                        if (googtrans_hold !== undefined) {
                            $.cookie("googtrans", googtrans_hold, { expires: 90, path: '/' });
                        } else if (googtrans === undefined) {
                            $.cookie("googtrans", "/en/da", { expires: 90, path: '/' });
                        }
                    }else{
                        $.cookie("googtrans", "/en/sv", { expires: 90, path: '/' });
                    }
                });

                <?php if($is_rydholms == 0){ ?>
                   location.reload();
                <?php }else{ ?>
                    window.open('https://tolocal.shop/listings/details/rydholms-dammodehus', '_self');
                <?php } ?>
                //changeLanguage(cookieValue);
                $('#staticBackdrop').modal('hide');
            }, 500);

        });

        $('#google_translate_element, #google_translate_element_mobile, #google_translate_element_home').on("click", function () {
            $('#map').addClass('notranslate');
            setTimeout(function () {

                <?php if($is_rydholms == 0){ ?>
                location.reload();
                <?php } ?>
                // Get the "googtrans" cookie value
                var googTransCookie = $.cookie("googtrans");
                if (googTransCookie) {
                    // Extract the selected language from the cookie
                    var selectedLanguage = googTransCookie.split('/')[2]; // e.g., "sv", "es", etc.
                    // Map languages to custom paths or logic
                    var languageMap = {
                        "sv": "/sv/sv",
                        "es": "/en/es",
                        "fr": "/en/fr",
                        "da": "/en/da",
                        "no": "/en/no",
                        "fi": "/en/fi",
                        "de": "/en/de"
                    };
                    // Get the mapped language or default to English
                    var cookieLanguage = languageMap[selectedLanguage] || "/en/en";
                    // Set a new cookie with the mapped value
                    $.cookie("googtrans2", cookieLanguage, { expires: 90, path: '/' });
                    // Perform additional actions based on the selected language
                    changeLanguage(selectedLanguage);
                } else {
                    //alert("Language not selected or cookie not set.");
                }
            }, 3000); // Delay for the translate widget to update the cookie
        });

        $('#mm-google_translate_element').on("click", function () {
            $('#map').addClass('notranslate');
            setTimeout(function() {
                location.reload();
                var cookieValue = $.cookie("googtrans").split('/')[2];
                var languageMap = {
                    "sv": "/sv/sv",
                    "es": "/en/es",
                    "fr": "/en/fr",
                    "da": "/en/da",
                    "no": "/en/no",
                    "fi": "/en/fi",
                    "de": "/en/de"
                };
                var cookieLanguage = languageMap[cookieValue] || "/en/sv";
                $.cookie("googtrans2", cookieLanguage, { expires: 90, path: '/' });
                changeLanguage(cookieValue);
            }, 3000);
        });

    function more_category() {
        $.ajax({
            url: "footer_more_category/"
            , success: function(response) {
                $('#loader').show();
                setInterval(function() {
                    $('#loader').hide();
                    $('#footer_category').html(response);
                }, 1000);
            }
        });
    }

    <?php
        $firstSlug = request()->segment(1);
        $secondSlug = request()->segment(2);
        $product_detail = $firstSlug.'_'.$secondSlug;
        if($product_detail == 'product_detail'){
    ?>
    $(function() {
        $("#exzoom").exzoom({
            // thumbnail nav options
            "navWidth": 60
            , "navHeight": 60
            , "navItemNum": 4
            , "navItemMargin": 7
            , "navBorder": 1
            , "autoPlay": true
            , "autoPlayTimeout": 90000
        , });
    });
    <?php } ?>

    function changeLanguage(lang) {
        window.location = '{{url("change-language")}}/' + lang;
    }
    function changeCurrency(currencyCode) {
        window.location = '{{url("change-currency")}}/' + currencyCode;
    }
    function confirm_modal(delete_url) {
        jQuery('#alert-modal').modal('show', {
            backdrop: 'static'
        });
        document.getElementById('update_link').setAttribute('href', delete_url);
    }
    function cookieAccept() {
        if (typeof(Storage) !== "undefined") {
            localStorage.setItem("accept_cookie_ToLocal.shop", true);
            localStorage.setItem("accept_cookie_time_ToLocal.shop", "09/24/2021");
            $('#cookieConsentContainer').fadeOut(1200);
        }
    }

    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    $(window).scroll(function(){
        if ($(this).scrollTop() > 50) {
        $('.filter_sub_blue_header ').addClass('newClass');
        $('.is_sticky').addClass('header_s');
        } else {
        $('.filter_sub_blue_header ').removeClass('newClass');
        $('.is_sticky').removeClass('header_s');
        }
    });

</script>
