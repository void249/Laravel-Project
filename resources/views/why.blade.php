@extends('layouts.app')

@section('content')

<!-- why section -->
<section class="why_section layout_padding">
    <div class="container">

        <div class="heading_container heading_center">
            <h2>Why Shop With Us</h2>
        </div>

        <div class="row">

            <!-- Box 1 -->
            <div class="col-md-4">
                <div class="box">
                    <div class="img-box">
                        <img src="{{ asset('images/fast-delivery.png') }}" alt="Fast Delivery" class="img-fluid">
                    </div>
                    <div class="detail-box">
                        <h5>Fast Delivery</h5>
                        <p>variations of passages of Lorem Ipsum available</p>
                    </div>
                </div>
            </div>

            <!-- Box 2 -->
            <div class="col-md-4">
                <div class="box">
                    <div class="img-box">
                        <img src="{{ asset('images/free-shipping.png') }}" alt="Free Shipping" class="img-fluid">
                    </div>
                    <div class="detail-box">
                        <h5>Free Shipping</h5>
                        <p>variations of passages of Lorem Ipsum available</p>
                    </div>
                </div>
            </div>

            <!-- Box 3 -->
            <div class="col-md-4">
                <div class="box">
                    <div class="img-box">
                        <img src="{{ asset('images/best-quality.png') }}" alt="Best Quality" class="img-fluid">
                    </div>
                    <div class="detail-box">
                        <h5>Best Quality</h5>
                        <p>variations of passages of Lorem Ipsum available</p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- end why section -->

@endsection
