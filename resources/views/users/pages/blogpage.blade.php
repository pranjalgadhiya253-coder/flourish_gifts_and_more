@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
	<p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> <a href="{{route('blogs')}}">Blogs</a></p>
</div>
<!-- end nevigation -->
<div class="main_content_section">
	<div class="blog_main_title_box">
		<div class="blog_content_title">
		<p class="main_content_title">Blogs</p>
		</div>
		<div class="blog_content_search">
		<div class="search-section">
	        <input type="text" name="" placeholder="Search Blog">
	        <i class="fa-solid fa-magnifying-glass"></i>
    	</div>
	    </div>
    </div>
	<hr>
	@foreach ($data as $i)
	<div class="blog_section">
		<img src="{{asset('images/blogs/'.$i->image)}}">
		<div class="blog-info">
			<p class="blog_date" id="formattedDate">{{$i->day_name}}, {{$i->upload_date}}</p>
			<p class="blog_author">{{$i->author}}</p>
			<p class="blog_comments">Comments</p>
		</div>
		<p class="blog_title">{{$i->title}} </p>
		<a href="{{ url('blogdetailpage/' . $i->id) }}"><input class="blog-button" type="submit" value="READ MORE"></a>
	</div>
	@endforeach
</div>	
@endsection
