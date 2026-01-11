@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <section class="container py-5">
        <h2 class="text-center mb-4">Contact Us</h2>
        <div class="row">
            <div class="col-md-6">
                <form id="contactForm">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Your name" required minlength="2">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control" placeholder="Write your message" required minlength="10"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Send Message</button>
                </form>
            </div>
            <div class="col-md-6">
                <h5>Visit Us</h5>
                <p>123 Main Street, Manila, Philippines</p>
                <h5>Call Us</h5>
                <p>+63 912 302 4591</p>
                <h5>Email</h5>
                <p>support@corefivegadgets.com</p>
            </div>
        </div>
    </section>

    <div class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1055">
        <div id="successToast" class="toast align-items-center text-bg-success border-0 shadow-lg" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    Message sent successfully! We'll get back to you soon.
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('contactForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(e.target);
                try {
                    const response = await fetch('{{ route("contact.store") }}', {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (response.ok) {
                        e.target.reset();
                        Toast.show('Message sent successfully!');
                    } else {
                        Toast.show('Error sending message');
                    }
                } catch (error) {
                    Toast.show('Error sending message');
                }
            });
        </script>
    @endpush
@endsection
