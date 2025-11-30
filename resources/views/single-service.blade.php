@extends('layouts.app')

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header pt-5 mb-6 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center pt-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="p-5">
                        <h1 class="display-6 text-uppercase text-white mb-3 animated slideInDown">
                            {{ $service->title }}
                        </h1>
                        <nav aria-label="breadcrumb animated slideInDown">
                            <ol class="breadcrumb justify-content-center mb-0">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Services</a></li>
                                <li class="breadcrumb-item text-white" aria-current="page">{{ $service->title }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <div class="container-fluid mb-3 wow fadeIn" data-wow-delay="0.2s">
        <div class="container">
            <div class="row">
                @if($service->image)

                    <div class="d-flex justify-content-center mb-4" style="max-width: 1000px; margin: 0 auto;">
                        <div
                            style="position: relative; width: 100%; padding-top: 42.8571%; overflow: hidden; border-radius: 8px;">
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}"
                                style="position: absolute; top: 50%; left: 50%; width: 100%; height: 100%; object-fit: cover; transform: translate(-50%, -50%);">
                        </div>
                    </div>


                @endif

            </div>

            <div class="col-12">
                <style>
                    /* Scoped styles for service content */
                    .service-content {
                        color: #333;
                        line-height: 1.7;
                        max-width: 800px;
                        margin: 0 auto;
                        padding: 2rem;
                        background-color: #fff;
                        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
                    }

                    .service-content p {
                        margin-bottom: 1.5rem;
                        font-size: 1rem;
                    }

                    .service-content p strong {
                        color: rgb(43, 44, 46);
                        /* Bootstrap primary color for highlights */
                        font-weight: 600;
                    }

                    .service-content ul {
                        list-style: disc inside;
                        margin: 1rem 0 1.5rem 0;
                        padding-left: 1rem;
                    }

                    .service-content ul li {
                        margin-bottom: 0.8rem;
                        font-size: 1rem;
                        position: relative;
                    }

                    .service-content ul li::marker {
                        color: #ce9233;
                        font-weight: bold;
                    }

                    .service-content a {
                        color: #ce9233;
                        text-decoration: underline;
                        transition: color 0.3s;
                    }

                    .service-content a:hover {
                        color: #0056b3;
                        text-decoration: none;
                    }

                    .service-content h1,
                    .service-content h2,
                    .service-content h3,
                    .service-content h4,
                    .service-content h5,
                    .service-content h6 {
                        color: rgb(43, 44, 46);
                        margin-top: 2rem;
                        margin-bottom: 1rem;
                        font-weight: 700;
                    }

                    .service-content strong {
                        font-weight: 600;
                    }

                    /* Optional: Responsive text size */
                    @media (max-width: 768px) {
                        .service-content {
                            padding: 1.5rem;
                        }

                        .service-content p,
                        .service-content ul li {
                            font-size: 0.95rem;
                        }
                    }
                </style>
                <div class="container" style="max-width: 800px">
                    <div class="service-intro">
                        <h1 class="display-6 text-uppercase mb-3 animated slideInDown">{{ $service->long_title }}</h1>
                        <p>{!! $service->excerpt !!}</p>
                    </div>
                </div>
                <div class="service-content">
                    {!! $service->description !!}
                </div>
            </div>
        </div>
    </div>
@endsection