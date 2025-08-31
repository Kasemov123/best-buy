@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">About Us</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="https://th.bing.com/th/id/OIP.X4-YHHWZ_NiA39NoeT4ZNgHaHa?r=0&rs=1&pid=ImgDetMain" alt="About Our Store" class="img-fluid rounded mb-4">
                        </div>
                        <div class="col-md-6">
                            <h2>Our Story</h2>
                            <p>Welcome to our store! We are dedicated to providing the best products and shopping experience for our customers.</p>
                            <p>Founded in 2023, our mission is to deliver high-quality products at competitive prices while ensuring excellent customer service.</p>
                            <p>What sets us apart is our commitment to quality, innovation, and customer satisfaction. We carefully select each product in our inventory to ensure it meets our high standards.</p>
                        </div>
                    </div>
                    
                    <div class="mt-5">
                        <h2>Our Values</h2>
                        <div class="row mt-4">
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-medal fa-3x mb-3 text-primary"></i>
                                        <h4>Quality</h4>
                                        <p>We never compromise on quality and ensure that every product meets the highest standards.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-handshake fa-3x mb-3 text-primary"></i>
                                        <h4>Integrity</h4>
                                        <p>We conduct our business with honesty, transparency, and respect for our customers.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-users fa-3x mb-3 text-primary"></i>
                                        <h4>Customer Focus</h4>
                                        <p>Our customers are at the heart of everything we do, and their satisfaction is our priority.</p>
                                    </div>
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