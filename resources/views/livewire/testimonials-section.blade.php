<div class="container-fluid pt-6 pb-6">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 600px;">
            <h1 class="display-6 text-uppercase mb-5">What They’re Talking About Our Travel Services</h1>
        </div>

        <div class="row g-5 align-items-center">

            <!-- Left Side Avatars (Dynamic) -->
            <div class="col-lg-5">
                <div class="testimonial-img">
                    <div class="animated flip infinite">
                        <img class="img-fluid" src="img/testimonial-1.jpg" alt="">
                    </div>
                    <div class="animated flip infinite">
                        <img class="img-fluid" src="img/testimonial-2.jpg" alt="">
                    </div>
                    <div class="animated flip infinite">
                        <img class="img-fluid" src="img/testimonial-3.jpg" alt="">
                    </div>
                    <div class="animated flip infinite">
                        <img class="img-fluid" src="img/testimonial-4.jpg" alt="">
                    </div>
                </div>
            </div>

            <!-- Right Side Carousel -->
            <div class="col-lg-7">
                <div class="owl-carousel testimonial-carousel">

                    @foreach ($testimonials as $item)
                        <div class="testimonial-item">
                            <div class="d-flex align-items-center mb-4">
                                <img class="img-fluid rounded-circle" width="60" src="{{ $item->avatar }}" alt="">

                                <div class="ms-3">
                                    <div class="mb-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $item->rating)
                                                {{-- Filled star --}}
                                                <x-heroicon-s-star class="text-primary" width="20" />
                                            @else
                                                {{-- Empty star --}}
                                                <x-heroicon-o-star class="text-primary" width="20" />
                                            @endif
                                        @endfor

                                    </div>
                                    <h5 class="text-uppercase">{{ $item->name }}</h5>
                                    <span>{{ $item->profession }}</span>
                                </div>
                            </div>

                            <p class="fs-5">{{ $item->review }}</p>
                        </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</div>