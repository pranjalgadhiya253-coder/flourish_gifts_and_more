@extends('admin.layout.admin-master')
@section('content')
<div class="main-admin-palen-body">
  <div class="sidenev">
    <div class="admin-panel-company-logo">
      <img src="{{asset('images/logo.png')}}">
    </div>
    <div class="sidenav">
      <ul>
        <li><a href="{{route('dashboard')}}"><i class="fa-brands fa-intercom" id="tag"></i><p class="menu_list">Dashboard</p></a></li>
        <li><a href="{{route('popularproduct_crud')}}"><i class="fa fa-cubes" id="tag"></i><p class="menu_list">Popular Products</p></a></li>
        <li><a href="{{route('blog_crud')}}"><i class="fa-solid fa-blog" id="tag"></i><p class="menu_list">Blogs</p></a></li>
        <li><a href="{{route('orders_crud')}}"><i class="fa-solid fa-boxes-packing" id="tag"></i><p class="menu_list">Orders</p></a></li>
        <li><a ><i class="fa-solid fa-layer-group" id="tag"></i><p class="menu_list" id="flip">Collections</p></a></li>
        <div class="collections-categories" id="panel">
          <div class="admin-categorie-option"><a href="{{route('macrameproducts_crud')}}" style="text-decoration: none;color: #666666;"><i class="fa-solid fa-stop" ></i><p>Macrame products</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('plants_crud')}}" style="text-decoration: none;color: #666666;"><i class="fa-solid fa-stop" ></i><p>Plants</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('customizedproducts_crud')}}" style="text-decoration: none;color: #666666;"><i class="fa-solid fa-stop" ></i><p>Customized products</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('giftboxhampers_crud')}}" style="text-decoration: none;color: #666666;"><i class="fa-solid fa-stop" ></i><p>Gift box hampers</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('beautyandgrooming_crud')}}" style="text-decoration: none;color: #666666;"><i class="fa-solid fa-stop" ></i><p>Beauty and Grooming</p></a></div>
        </div>
        <li>
          <form method="POST" action="{{ route('admin_logout') }}">
            @csrf
            <i class="fa-solid fa-arrow-right-from-bracket" id="logout_tag"></i><button type="submit" class="menu_logout_button"><p class="menu_list">Logout</p></button>
          </form>
        </li>
      </ul>
    </div>
  </div>
  <div class="main-body">
    <div class="main-add-form-frame">
    <div class="page_path">
      <p class="page_path_name">
        <a href="{{route('blog_crud')}}" style="text-decoration: none;color: #666666;">Blogs</a> <i class="fa-solid fa-angle-right"></i> Update blog details
      </p>
    </div>
    <form class="add-new-product" action="{{url('blog_update')}}" method="POST" enctype="multipart/form-data" >
      @csrf
      <input type="hidden" name="id" value="{{$data->id}}">
      <h2>Update Blog Details</h2>
      <p>Blog Image:</p>
      <input type="file" id="imageInput"  accept="image/*" onchange="displayImage()" name="image">
      <input type="hidden" name="current_image" value="{{$data->image}}">
      <p>Author Name:</p>
      <input type="text" name="author" value="{{$data->author}}">
      @error('author')
        <div class="alert alert-danger" id="author">*{{ $message }}</div>
      @enderror
      <p>Upload Date:</p>
      <input type="text" name="upload_date" value="{{$data->upload_date}}">
      @error('upload_date')
        <div class="alert alert-danger" id="upload_date">*{{ $message }}</div>
      @enderror
      <p>Upload day:</p>
      <input type="text" name="day_name" value="{{$data->day_name}}">
      @error('day_name')
        <div class="alert alert-danger" id="day_name">*{{ $message }}</div>
      @enderror
      <div class="new-product-textarea">
        <p>Blog Title:</p>
        <input type="text" name="title" value="{{$data->title}}" id="blog_title">
        @error('title')
          <div class="alert alert-danger" id="title">*{{ $message }}</div>
        @enderror
        <p>Description:</p>
        <textarea class="textarea" name="description">{{$data->description}}</textarea>
        @error('description')
          <div class="alert alert-danger" id="description">*{{ $message }}</div>
        @enderror
      </div>
      <div id="imageContainer">
        <img id="selectedImage" src="{{asset('images/blogs/'.$data->image)}}" alt="Your selected image will appear here">
      </div>
      <input id="new-product-button" type="submit" value="SUBMIT">
    </form>
  </div>
</div>
@endsection