@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
	<p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> <a href="{{route('collections')}}">Collections</a> <i class="fa-solid fa-angle-right"></i> <a href="{{route('customizedproducts')}}">Customized products</a></p>
</div>
<!-- end nevigation -->
<div class="main_content_section">
	<div class="main_content_heading">
		<h1 class="caterogy_title">Customized products</h1>
		<img class="caterogy_title_divider" src="{{asset('images/divider.png')}}">
	</div>
    <div class="search-section">
        <input type="text" name="" placeholder="Search Customized Products">
        <i class="fa-solid fa-magnifying-glass"></i>
    </div>
	<div class="product_section">
		@foreach ($data as $i)
		<a href="{{url('customizedproduct_details/'.$i->id)}}">
			<div class="product_box">
				@if($i->pieces_in_stock == 0)
                    <div class="out-of-stock">OUT OF STOCK</div>
                @endif
				<img src="{{asset('images/customizedproducts/'.$i->image)}}" alt="Image">
                <div class="slide-info">
                	<div class="product-name">{{$i->name}}</div>
                    <div class="price">₹{{$i->price}}</div>
                </div>				
			</div>
		</a>
		@endforeach
	</div>
</div>
@endsection