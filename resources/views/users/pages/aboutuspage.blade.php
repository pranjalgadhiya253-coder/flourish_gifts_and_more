@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
	<p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> About us</p>
</div>
<!-- end nevigation -->
<div class="main_content_section">
	<p class="main_content_title">About Us</p>
	<hr>
	<p class="aboutus_section">Welcome to Flourish Gifts and More, where we believe that the best gifts come from the heart. Our store is dedicated to offering a curated selection of unique and thoughtful products that cater to every occasion and personality. Whether you're celebrating a birthday, an anniversary, a special milestone, or simply want to surprise a loved one, we have something perfect for you.</p>

	<p class="aboutus_section">At Flourish Gifts and More, we pride ourselves on offering an eclectic mix of handcrafted and custom-made items. From stunning macrame products that add a bohemian touch to any space, to personalized gift boxes and hampers filled with handpicked goodies, we ensure every item is thoughtfully curated. Our collection also features a variety of beautiful indoor plants, perfect for brightening up any room, along with a selection of beauty and grooming products to indulge in self-care.</p>

	<p class="aboutus_section">We understand that finding the right gift can be a personal journey, which is why we offer customization options to make each gift even more special. Our goal is to help you express your feelings in a meaningful way, with products that are as unique as the people you are gifting them to.</p>

	<p class="aboutus_section">At Flourish Gifts and More, customer satisfaction is at the heart of everything we do. We are committed to providing an exceptional shopping experience, offering high-quality products, personalized service, and fast, reliable delivery. Whether you're near or far, we are here to help you create lasting memories with the perfect gift.</p>

	<div class="aboutus-space"></div>

	<p class="main_content_title">Store Services</p>
	<hr>
	<div class="shop_services_section">
		<div class="shop_service">
			<div class="icon_circle"><i class="fa-solid fa-headset"></i></div>
			<h3>Customer Support & Assistance Service</h3>
			<p>Our dedicated team is here to offer personalized assistance, whether you need help choosing the perfect gift or have questions about an order. We provide expert advice and ensure a smooth shopping experience from start to finish. With flexible return and exchange policies, we are committed to ensuring your complete satisfaction with every purchase.</p>
		</div>
		<div class="shop_service">
			<div class="icon_circle"><i class="fa-solid fa-truck"></i></div>
			<h3>Delivery Services</h3>
			<p>We provide fast and reliable delivery, with options ranging from standard to next-day shipping, so your gifts arrive when you need them. Our secure packaging ensures everything is protected during transit, arriving in perfect condition. With tracking available on every order, you can stay informed about your gift’s journey, making your shopping experience even more convenient.</p>
		</div>
		<div class="shop_service">
			<div class="icon_circle"><i class="fa-regular fa-thumbs-up"></i></div>
			<h3>The Highest Quality of Products</h3>
			<p>Our gift shop offers only the highest quality products, carefully selected for their craftsmanship and unique design. From elegant home décor to premium accessories and gourmet treats, each item is chosen for its lasting value and appeal. We are committed to providing gifts that leave a lasting impression, ensuring your thoughtful gesture is matched by exceptional quality.</p>
		</div>
	</div>
</div>	
@endsection