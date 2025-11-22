@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
	<p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> <a href="{{route('blogs')}}">Blogs</a> <i class="fa-solid fa-angle-right"></i> Blog Details</p>
</div>
<!-- end nevigation -->
<div class="main_content_section">
	<p class="main_content_title">Blog Details</p>
	<hr>
	<div class="blog_section">
		<img src="{{asset('images/blogs/'.$data->image)}}">
		<div class="blog-info">
			<p class="blog_date">{{$data->day_name}}, {{$data->upload_date}}</p>
			<p class="blog_author">{{$data->author}}</p>
			<p class="blog_comments">Comments</p>
		</div>
		<p class="blog_title">{{$data->title}} </p>
		<p class="blog_description">{{$data->description}}</p>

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
			    	<a href="{{ route('comments.show', ['product_id' => $data->id, 'product_type' => 'blog']) }}">
					    <button class="leave-more-comment">Read more Comments</button>
					</a>
		    	</div>
		<h2 class="leave-comment-blog">Leave a Comment</h2>
		<form class="leave-product-comment" action="{{ route('comment.store') }}" method="POST">
		 	@csrf
		    <div class="product-comment-box">
		    	<input type="hidden" name="product_type" value="blog">
		    	<input type="hidden" name="product_id" value="{{$data->id}}">
		    	<input type="text" name="username" placeholder="Name" value="{{old('username') }}">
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
@endsection
