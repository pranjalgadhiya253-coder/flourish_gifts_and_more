@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
	<p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> Collections</p>
</div>
<!-- end nevigation -->

<!-- start collection section -->
<div class="main_content_section">
	<p class="main_content_title">Collections</p>
	<hr>
	<div class="colllection_section">
		<a href="{{route('macrameproducts')}}">
			<div class="category_box">
				<img src="{{asset('images/collections/category3.jpg')}}" class="category_img">
				<div class="category_filter">
					<p>Macrame products</p>
				</div>
			</div>
		</a>

		<a href="{{route('plants')}}">
			<div class="category_box">
				<img src="{{asset('images/collections/category4.jpg')}}" class="category_img">
				<div class="category_filter">
					<p>Plants</p>
				</div>
			</div>
		</a>

		<a href="{{route('customizedproducts')}}">
			<div class="category_box">
				<img src="{{asset('images/collections/category1.jpg')}}" class="category_img">
				<div class="category_filter">
					<p>Customized products</p>
				</div>
			</div>
		</a>

		<a href="{{route('giftboxhampers')}}">
			<div class="category_box">
				<img src="{{asset('images/collections/category5.jpg')}}" class="category_img">
				<div class="category_filter">
					<p>Gift box hampers</p>
				</div>
			</div>
		</a>

		<a href="{{route('beautyandgrooming')}}">
			<div class="category_box">
				<img src="{{asset('images/collections/category2.jpg')}}" class="category_img">
				<div class="category_filter">
					<p>Beauty and Grooming</p>
				</div>
			</div>
		</a>

	</div>
</div>
<!-- end collection section -->
@endsection