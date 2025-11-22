@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
	<p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> <a href="{{route('macrameproducts')}}">Products</a> <i class="fa-solid fa-angle-right"></i> {{$data->name}}</p>
</div>
<!-- end nevigation -->
<div class="product_details_section">
	<div class="product-container">
		<div class="product_img_section">
			<img src="{{asset('images/macrameproducts/'.$data->image)}}" alt="Image">
		</div>
		<div class="product_content">
			<p class="product_price"><i class="fa-solid fa-indian-rupee-sign"></i>{{$data->price}}</p>
			<p class="product_name">{{$data->name}}</p>
			<div class="product_rating">
				<i class="fa-solid fa-star"></i>
				<i class="fa-solid fa-star"></i>
				<i class="fa-solid fa-star"></i>
				<i class="fa-solid fa-star"></i>
				<i class="fa-regular fa-star"></i>
			</div>
			<p class="product_description">{{$data->details}}</p>
			@if($data->pieces_in_stock == 0)
				<p class="pieces-outofstock">out of stock</p>
			@else
			<form action="{{ route('cart.add') }}" method="POST" enctype="multipart/form-data">
			    @csrf
			    <input type="hidden" name="product_id" value="{{ $data->id }}">
			    <input type="hidden" name="user_id" value="{{ session('user') }}"> <!-- Store user_id in session -->
			    <input type="hidden" name="product_type" value="macrame"> <!-- Type like 'macrame', 'giftbox', etc. -->
			    <input type="hidden" name="brand_name" value="{{ $data->brand }}">
			    <input type="hidden" name="product_image" value="{{ $data->image }}">
			    <input type="hidden" name="product_name" value="{{ $data->name }}">
			    <input type="hidden" name="product_price" value="{{ $data->price }}">
				<div class="custom-name-title">
			    	<p>Type the name you want on the product:</p>
			    	<input type="text" name="custom_name" class="add-custom-name" placeholder="Enter your custom name">
				</div>
			    <button type="submit" class="btn btn-primary" id="addtocart">Add to Cart</button>
			</form>
			@endif
			<div class="categories">
				<h4>Categories:</h4>
				<p>{{$data->categories}}</p>
			</div>
			<div class="categories">
				<h4>Tags:</h4>
				<p>{{$data->tags}}</p>
			</div>
		</div>
	</div>
	<div class="product_info_section">
		<input type="radio" id="tab1" name="tab" class="tab">
		<input type="radio" id="tab2" name="tab" class="tab">
		<input type="radio" id="tab3" name="tab" class="tab" checked>

		<label for="tab1" class="tab-label">description</label>
		<label for="tab2" class="tab-label">additional information</label>
		<label for="tab3" class="tab-label">reviews</label>

		<div class="product_info_content">
		    <div class="tab-content tab1">
		    	<p>{{$data->description}}</p>
		    </div>
		    <div class="tab-content tab2">
		    	<div class="additional_info">
		    		<div class="tab-content-heading">
		    			<h3>Brand:</h3>
		    			<h3>Material:</h3>
		    			<h3>Closure:</h3>
		    		</div>
		    		<div class="tab-content-info">
		    			<p>{{$data->brand}}</p>
		    			<p>{{$data->material}}</p>
		    			<p>{{$data->closure}}</p>
		    		</div>
		    	</div>
		    </div>
		    <div class="tab-content tab3">
		    	<div class="product-comments">
			    	@if($comments->isEmpty())
					    <p>No comments available for this product.</p>
					@else
					    @foreach($comments as $comment)
					        <div class="product-comments">
					            <h3>{{ $comment->username }}</h3>
					            <p>{{ $comment->comments }}</p>
					        </div>
					    @endforeach
					@endif
			    	<a href="{{ route('comments.show', ['product_id' => $data->id, 'product_type' => 'macrame']) }}">
					    <button class="leave-more-comment">Read more Comments</button>
					</a>
		    	</div>
		    	<h2 class="leave-comment-product">Leave a Comment</h2>
		    	<form class="leave-product-comment" action="{{ route('comment.store') }}" method="POST">
		    		@csrf
		    		<div class="product-comment-box">
		    			<input type="hidden" name="product_type" value="macrame">
		    			<input type="hidden" name="product_id" value="{{$data->id}}">
		    			<input type="text" name="username" placeholder="Name" value="{{ old('username') }}">
		    			@error('username')
					    <div class="alert alert-danger" id="user name">*{{ $message }}</div>
					    @enderror
		    			<input type="email" name="useremail" placeholder="Email" value="{{ old('useremail') }}">
		    			@error('useremail')
					    <div class="alert alert-danger" id="useremail">*{{ $message }}</div>
					    @enderror
		    		</div>
		    		<textarea class="product-comment-textarea" placeholder="Comment" name="comments" value="{{ old('comments') }}"></textarea>
		    		@error('comments')
					<div class="alert alert-danger" id="comments">*{{ $message }}</div>
					@enderror
		    		<input class="comment-submit-button" type="submit" value="SUBMIT">
		    	</form>
		    </div>
		 </div>
	</div>	
</div>	
@endsection