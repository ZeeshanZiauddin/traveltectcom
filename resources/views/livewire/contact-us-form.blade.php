<div class="bg-white p-5">
    <h2 class="text-uppercase mb-4">Contact Us</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="form-floating">
                    <input type="text" class="form-control border-0 bg-light" wire:model="name" placeholder="Your Name">
                    <label>Your Name</label>
                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-sm-6">
                <div class="form-floating">
                    <input type="email" class="form-control border-0 bg-light" wire:model="email"
                        placeholder="Your Email">
                    <label>Your Email</label>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-sm-6">
                <div class="form-floating">
                    <input type="text" class="form-control border-0 bg-light" wire:model="mobile"
                        placeholder="Your Mobile">
                    <label>Your Mobile</label>
                    @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-sm-6">
                <div class="form-floating">
                    <input type="text" class="form-control border-0 bg-light" wire:model="subject"
                        placeholder="Subject">
                    <label>Subject</label>
                    @error('subject') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-12">
                <div class="form-floating">
                    <textarea class="form-control border-0 bg-light" wire:model="message"
                        placeholder="Leave a message here" style="height: 130px"></textarea>
                    <label>Message</label>
                    @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-12 text-center">
                <button class="btn btn-primary w-100 py-3" type="submit">Submit Now</button>
            </div>
        </div>
    </form>
</div>