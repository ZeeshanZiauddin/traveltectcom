<div class="container-fluid bg-primary text-white d-none d-lg-flex wow fadeIn" data-wow-delay="0.1s">

    <div class="container py-3 dark-bg">
        <div class="d-flex align-items-center">
            <a href="{{ route('home') }}">
                <img src="{{asset('logo-white.png')}}" style="width: 150px" alt="">
            </a>
            <div class="ms-auto d-flex align-items-center">
                @if($address)
                    <small class="ms-4"><i class="fa fa-map-marker-alt me-3"></i>{{ $address }}</small>
                @endif
                @if($email)
                    <small class="ms-4"><a href="tel:{{ $email }}"><i
                                class="fa fa-envelope me-3"></i>{{ $email }}</a></small>
                @endif
                @if($phone)
                    <small class="ms-4"><a href="tel:{{ $phone }}"><i
                                class="fa fa-phone-alt me-3"></i>+{{ $phone }}</a></small>
                @endif

                <div class="ms-3 d-flex">
                    @if(!empty($socials['facebook']))
                        <a class="icon-btn-pill ms-2" href="{{ $socials['facebook'] }}"><i
                                class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($socials['instagram']))
                        <a class="icon-btn-pill ms-2" href="{{ $socials['instagram'] }}"><i
                                class="fab fa-instagram"></i></a>
                    @endif
                    @if(!empty($socials['linkedin']))
                        <a class="icon-btn-pill ms-2" href="{{ $socials['linkedin'] }}"><i
                                class="fab fa-linkedin-in"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>