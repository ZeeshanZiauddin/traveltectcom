<div class="container-fluid service pt-6 pb-6">
    <div class="container">
        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <div class="mb-5">
                <h1 class="display-6 text-uppercase mb-2"> Our Travel Services</h1>
                <p class="text-muted">Below is the List of all the services we Offer. Have A look and Book your Flight
                    or Umrah and Hajj Packages Today at Much affordable prices.</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($services as $service)
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid w-100"
                                src="{{ $service->image ? asset('storage/' . $service->image) : asset('img/services/default.jpg') }}"
                                alt="{{ $service->title }}">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">{{ Str::words($service->title, 3, '') }}</h5>
                                <p>{{ Str::limit($service->excerpt, 120) }}</p>
                            </div>
                            <a class="btn btn-light px-3" href="{{ route('service.show', $service->slug) }}">
                                Read More<i class="bi bi-chevron-double-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>