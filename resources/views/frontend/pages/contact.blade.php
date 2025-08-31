@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Contact Us</h1>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h3>Send Us a Message</h3>
                            <form action="{{ route('contact.submit') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h3>Contact Information</h3>
                            <p><i class="fas fa-map-marker-alt me-2"></i>Best-Store , Damascus, Syria</p>
                            <p><i class="fas fa-phone me-2"></i> 0951579883</p>
                            <p><i class="fas fa-envelope me-2"></i>ourstore@gmail.com</p>
                            <p><i class="fas fa-clock me-2"></i>Saturday - Thursday: 8:00 AM - 6:00 PM</p>
                            
                            <h4 class="mt-4">Follow Us</h4>
                            <div class="social-icons">
                                <a href="#" class="me-3"><i class="fab fa-facebook fa-2x"></i></a>
                                <a href="#" class="me-3"><i class="fab fa-twitter fa-2x"></i></a>
                                <a href="#" class="me-3"><i class="fab fa-instagram fa-2x"></i></a>
                                <a href="#"><i class="fab fa-linkedin fa-2x"></i></a>
                            </div>
                            
                            <div class="mt-4">
                                <h4>Location</h4>
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3325.2!2d36.2559701!3d33.4907794!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.32!3m3!1m2!1s0x0%3A0x0!2zMzPCsDI5JzI2LjgiTiAzNsKwMTUnMjEuNSJF!5e0!3m2!1sen!2s!4v1642000000000!5m2!1sen!2s" allowfullscreen="" loading="lazy"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection