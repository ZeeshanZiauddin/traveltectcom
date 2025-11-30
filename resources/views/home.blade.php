@extends('layouts.app')

@section('content')


    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-6 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1">
                    <img class="img-fluid" src="img/carousel-1.jpg" alt="Image">
                </button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1" aria-label="Slide 2">
                    <img class="img-fluid" src="img/carousel-2.jpg" alt="Image">
                </button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/carousel-1.jpg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-2 text-uppercase text-white mb-4 animated zoomIn">Best Flight Deals From Pakistan
                        </h1>
                        <p>
                            Find affordable flights from Pakistan to all major international and domestic destinations. We
                            specialize in customized travel solutions, including business trips, family vacations, and Umrah
                            packages.
                        </p>
                        <a href="#" class="btn btn-primary py-3 px-4">Book Your Flight</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carousel-2.jpg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-2 text-uppercase text-white mb-4 animated zoomIn">Travel The World With Us</h1>
                        <p>
                            We offer one-stop travel services for flights, hotel bookings, and complete travel packages with
                            guaranteed lowest fares and 24/7 support.
                        </p>
                        <a href="#" class="btn btn-primary py-3 px-4">Explore Destinations</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <style>
        .booking-form {
            position: absolute;
            top: -200px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            width: 100%;
            max-width: 1200px;
            background-color: white;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="container-fluid" style="position: relative">
        <div class="container bg-white booking-form">
            @livewire('booking-form')
        </div>
    </div>


    <!-- About Start -->
    <x-about-hero />
    <!-- About End -->


    <!-- Features Start -->
    <x-features />
    <!-- Features End -->


    <!-- Services Start -->
    <livewire:services-list />

    <!-- Service End -->


    <!-- Testimonial Start -->
    <livewire:testimonials-section />
    <!-- Testimonial End -->



    <!-- Newsletter Start -->
    <livewire:newsletter-form />
    <!-- Newsletter End -->


@endsection