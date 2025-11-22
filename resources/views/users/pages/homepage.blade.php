@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>

<!-- start slider -->
<div class="slider-container">
  	<div class="slide active">
    	<img src="https://theme344-gift.myshopify.com/cdn/shop/files/image01_cc14368b-f959-48af-920c-f8d9affd4b2c_2048x840_crop_center.jpg?v=1614289051" alt="Slide 1">
    	<div class="slider-ad">
	  		<p class="slider-title1">GIFTING HAPPINESS</p>
	    	<p class="slider-title2">AN AFFORDABEL GIFT</p>
	    	<p class="slide2-text">Find the perfect gift for any occasion at our Gift Shop. Whether it's a birthday, anniversary, or holiday, our unique selection will make every celebration special.</p>
	    	<a href="{{route('collections')}}"><button class="slider-button">SHOP NOW</button></a>
	    </div>
	</div>
	<div class="slide">
		<img src="https://theme344-gift.myshopify.com/cdn/shop/files/image02_9aa9dd0d-23da-47df-bb7a-2a05d0650d37_2048x840_crop_center.jpg?v=1614289051" alt="Slide 2">
    	<div class="slider-ad">
    		<p class="slider-title1">A TRENDY LUXURY</p>
    		<p class="slider-title2">GIFT COLLECTION</p>
    		<p class="slider-title3">AT BEST QUALITY & PRICE</p>
    		<a href="{{route('collections')}}"><button class="slider-button">SHOP NOW</button></a>
    	</div>
	</div>
	<div class="slide">
	  	<img src="https://theme344-gift.myshopify.com/cdn/shop/files/image03_6d3b8b75-40be-45eb-861e-1cee9871974c_2048x840_crop_top.jpg?v=1614289589" alt="Slide 3">
	    <div class="slider-ad">
			<p class="slider-title1">GIVE THE PERFECT SURPRISE WITH</p>
	    	<p class="slider-title2">AN AFFORDABLE GIFT</p>
	    	<p class="slide2-text">Brighten your loved one's day with a thoughtful yet affordable gift. Whether it's for a birthday, anniversary, or simply to show you care, finding the perfect surprise doesn’t have to be expensive.</p>
	    	<a href="{{route('collections')}}"><button class="slider-button">SHOP NOW</button></a>
    	</div>
	</div>
	<button class="prev" onclick="prevSlide()">&#10094;</button>
	<button class="next" onclick="nextSlide()">&#10095;</button>
</div>
<!-- end slider -->

<div class="section-space"></div>

<!-- start sub collections -->
<div class="sub-collection-section">
	<div class="sub-collection-frame">
		<div class="sub-collection-image">
			<img src="{{asset('images/collections/category5.jpg')}}">
		</div>
		<h2>Gift box hampers</h2>
		<a href="{{route('giftboxhampers')}}"><button class="sub-collection-button">SHOP NOW!</button></a>
		<div class="sub-collection-underline"></div>
	</div>
	<div class="sub-collection-frame">
		<div class="sub-collection-image">
			<img src="{{asset('images/collections/category4.jpg')}}">
		</div>
		<h2>Plants</h2>
		<a href="{{route('plants')}}"><button class="sub-collection-button">SHOP NOW!</button></a>
		<div class="sub-collection-underline"></div>
	</div>
	<div class="sub-collection-frame">
		<div class="sub-collection-image">
			<img src="{{asset('images/collections/category2.jpg')}}">
		</div>
		<h2>Beauty and Grooming</h2>
		<a href="{{route('beautyandgrooming')}}"><button class="sub-collection-button">SHOP NOW!</button></a>
		<div class="sub-collection-underline"></div>
	</div>
</div>
<!-- end sub collections -->

<div class="section-space"></div>

<!-- start why choose us  -->
<div class="why-choose-us">
	<h1 class="section-heading">WHY CHOOSE US</h1>
	<div class="why-choose-us-box">
		<div class="why-choose-us-section">
			<div class="why-choose-us-boxs">
				<div class="box-section">
					<div class="box-section-text">
						<h2>GIFT SELECTION</h2>
						<p>Explore a wide range of thoughtful and unique gifts at our Gift Shop. Find the perfect present for any occasion.</p>
					</div>
					<div class="box-section-img">
						<img src="{{asset('images/w1.png')}}">
					</div>
				</div>
				<div class="box-section">
					<div class="box-section-text">
						<h2>HOLIDAY SPECILAS</h2>
						<p>Celebrate the holidays with our specially curated gift selections, ensuring your festive season is filled with joy and warmth.</p>
					</div>
					<div class="box-section-img">
						<img src="{{asset('images/w2.png')}}">
					</div>
				</div>
			</div>
		</div>
		<div class="why-choose-us-section">
			<img src="{{asset('images/cart-with-gifts.jpg')}}">
		</div>
		<div class="why-choose-us-section">
			<div class="why-choose-us-boxs">
				<div class="box-section">
					<div class="box-section-img">
						<img src="{{asset('images/w4.png')}}">
					</div>
					<div class="box-section-text">
						<h2>CUSTOMIZATION</h2>
						<p>Personalize your gifts with custom options, creating one-of-a-kind presents that truly reflect your sentiments and style.</p>
					</div>
				</div>
				<div class="box-section">
					<div class="box-section-img">
						<img src="{{asset('images/w3.png')}}">
					</div>
					<div class="box-section-text">
						<h2>GIFT CARDS</h2>
						<p>Discover our selection of gift cards, allowing your loved ones to choose their ideal gift from our wide range of offerings.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- end why choose us  -->

<div class="section-space"></div>

<!-- start popular products -->
<div class="propular-products">
	<h1 class="section-heading">POPULAR PRODUCTS</h1>

	<div class="popular-product-main">
    <!-- Buttons above the slider -->
    <div class="arrow-container">
        <button class="arrow left" id="prevBtn">&#10094;</button>
        <button class="arrow right" id="nextBtn">&#10095;</button>
    </div>

    <div class="popular-products-slider">
        <!-- Slider -->
        <div class="slider">
        	@foreach($popular_products as $p)
            <div class="popural-product-slide">
                @if($p->p_type == 'macrame')
                    <a href="{{ url('macrame_details/' . $p->p_id) }}"><img src="{{ asset('images/macrameproducts/'.$p->p_image) }}" alt="{{ $p->p_name }}"></a>
                @elseif($p->p_type == 'plant')
                    <a href="{{url('plant_details/'.$p->p_id)}}"><img src="{{ asset('images/plants/'.$p->p_image) }}" alt="{{ $p->p_name }}"></a>
                @elseif($p->p_type == 'giftbox')
                    <a href="{{url('giftboxhampers_details/'.$p->p_id)}}"><img src="{{ asset('images/giftboxhampers/'.$p->p_image) }}" alt="{{ $p->p_name }}"></a>
                @elseif($p->p_type == 'customized')
                    <a href="{{url('customizedproduct_details/'.$p->p_id)}}"><img src="{{ asset('images/customizedproducts/'.$p->p_image) }}" alt="{{ $p->p_name }}"></a>
                @elseif($p->p_type == 'beauty')
                    <a href="{{url('beautyandgrooming_details/'.$p->p_id)}}"><img src="{{ asset('images/beautyandgrooming/'.$p->p_image) }}" alt="{{ $p->p_name }}"></a>
                @else
                    <img src="{{ asset('images/default/'.$p->p_image) }}" alt="{{ $p->p_name }}">
                @endif
                <div class="slide-info">
                    <div class="product-name">{{$p->p_name}}</div>
                    <div class="price">₹{{$p->p_price}}</div>
                </div>
            </div>
            @endforeach
            </div>
        </div>
    </div>
    </div>

</div>
<!-- end popular products -->

<div class="section-space"></div>

<!-- start banner section -->
<div class="banner-section">
	<div class="main-grid">
		<div class="grid-delivery">
			<img src="{{asset('images/banner_section/best_sellers.jpg')}}">
			<div class="banner-filter">
				<h2 class="banner-heading">DELIVERY</h2>
				<p class="co-line">From our store to your doorstep, we ensure every gift arrives with care, making every occasion even more special</p>
				<ul class="Delivery-points">
					<li><i class="fa-solid fa-gift"></i>Fast and Reliable</li>
					<li><i class="fa-solid fa-gift"></i>Careful Packaging</li>
					<li><i class="fa-solid fa-gift"></i>Secure and Trusted</li>
					<li><i class="fa-solid fa-gift"></i>Eco-Friendly Practices</li>
					<li><i class="fa-solid fa-gift"></i>Customizable Delivery Options</li>
				</ul>
			</div>
		</div>
		<div class="arrival">
			<img src="{{asset('images/banner_section/arrivals.jpg')}}">
			<div class="banner-filter">
				<h2 class="banner-heading">NEW ARRIVALS</h2>
				<ul class="banner-list">
					<li>Macrame keychains</li>
					<li>Anniversary box</li>
					<li>Customized T-Shirt</li>
					<li>Skin care kits</li>
					<!-- <li>New plants</li> -->
				</ul>
			</div>
		</div>
		<div class="mega-sale">
			<img src="{{asset('images/banner_section/banner2.jpg')}}">
			<div class="banner-filter">
				<h2 class="banner-heading">BAST SELLERS</h2>
				<ul class="banner-list">
					<li>Men Grooming Kits</li>
					<li>Women Grooming Kits</li>
					<li>Macrame purses</li>
					<li>Chocolate Gift Hamper</li>
					<!-- <li>Customized Cups</li> -->
				</ul>
			</div>
		</div>
		<div class="best-sellers">
			<img src="{{asset('images/banner_section/banner1.jpg')}}">
			<div class="banner-filter">
				<h2 class="banner-heading">MEGA SALE</h2>
				<p class="coming-soon">Coming<br>Soon!</p>
			</div>
		</div>
	</div>
</div>
<!-- end banner section -->

<div class="section-space"></div>

<!-- start news section -->
<div class="latest-news">
	<h1 class="section-heading">LATEST NEWS</h1>
	<div class="news">
		@foreach ($data as $i)
		<div class="news-box">
			<div class="news-info">
				<div class="news-info-frame">
				<img src="{{asset('images/blogs/'.$i->image)}}">
				<div class="img-opacity"></div>
				</div>
				<p class="news-heading">{{$i->title}}</p>
				<a href="{{ url('blogdetailpage/' . $i->id) }}"><button class="news-button">READ MORE</button></a>
				<div class="news-underline"></div>
			</div>
		</div>
		@endforeach
	</div>
</div>
<!-- end news section -->

<div class="section-space"></div>

<!-- start subscribe section -->
<div class="subscribe-section">
	<p class="subscribe-section-title">SIGN UP</p>
	<h3 class="subscribe-section-subtitle">for Special Offers & New arrivals Newsletters</h3>
	<h3 class="subscribe-section-subtitle">Stay updated with our latest collections and exclusive deals.</h3>
	<a href="{{route('login_form')}}"><button type="submit" class="subscribe-section-button">Sign Up</button></a>
</div>
<!-- end subscribe section -->
@endsection