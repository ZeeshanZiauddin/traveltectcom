<!-- Newsletter Start -->
<div class="container-fluid newsletter bg-primary py-6">
    <div class="container">
        <div class="row g-5 align-items-center">

            <!-- Text + Form -->
            <div class="col-lg-6">
                <h1 class="display-6 text-uppercase text-white mb-4">
                    Subscribe for Latest Travel Deals
                </h1>

                <p class="text-white mb-4">
                    Sign up to receive exclusive flight discounts, travel tips, and package offers directly in your
                    inbox.
                </p>

                @if (session()->has('success'))
                    <div class="alert alert-success py-2">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="position-relative">
                    <input type="text" class="form-control border-0 w-100 py-3 ps-4 pe-5" placeholder="Your email"
                        wire:model.defer="email">

                    <button wire:click="subscribe"
                        class="btn btn-dark py-2 px-4 position-absolute top-0 end-0 mt-2 me-2">
                        Subscribe
                    </button>
                </div>

                @error('email')
                    <small class="text-warning">{{ $message }}</small>
                @enderror
            </div>

            <!-- Image -->
            <div class="col-lg-6">
                <img class="img-fluid" src="/img/newsletter-plane.png" alt="">
            </div>

        </div>
    </div>
</div>
<!-- Newsletter End -->