@extends('layouts.app')

@section('content')

<!-- shop section -->
<section class="shop_section layout_padding">
    <div class="container">

        <div class="heading_container heading_center">
            <h2>Latest Products</h2>
        </div>

        <div class="row">

            <!-- Product 1 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p1.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Ring</h6>
                            <h6>Price <span>$200</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p2.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Watch</h6>
                            <h6>Price <span>$300</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p3.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Teddy Bear</h6>
                            <h6>Price <span>$110</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p4.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Flower Bouquet</h6>
                            <h6>Price <span>$45</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

            <!-- Product 5 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p5.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Teddy Bear</h6>
                            <h6>Price <span>$95</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

            <!-- Product 6 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p6.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Flower Bouquet</h6>
                            <h6>Price <span>$70</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

            <!-- Product 7 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p7.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Watch</h6>
                            <h6>Price <span>$400</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

            <!-- Product 8 -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box">
                    <a href="#">
                        <div class="img-box">
                            <img src="{{ asset('images/p8.png') }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h6>Ring</h6>
                            <h6>Price <span>$450</span></h6>
                        </div>
                        <div class="new"><span>New</span></div>
                    </a>
                </div>
            </div>

        </div>

        <div class="btn-box">
            <a href="#">View All Products</a>
        </div>

    </div>
</section>
<!-- end shop section -->

@endsection
