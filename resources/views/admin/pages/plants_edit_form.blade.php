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
        <div class="collections-categories" id="sub_menupanel">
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
        <a href="{{route('plants_crud')}}" style="text-decoration: none;color: #666666;">Plants</a> <i class="fa-solid fa-angle-right"></i> Update product details
      </p>
    </div>
    <form class="add-new-product" action="{{url('plants_update')}}" method="POST" enctype="multipart/form-data" >
      @csrf
      <input type="hidden" name="id" value="{{$data->id}}">
      <h2>Update Product Details</h2>
      <p>Product Image:</p>
      <input type="file" id="imageInput"  accept="image/*" onchange="displayImage()" name="image">
      <input type="hidden" name="current_image" value="{{$data->image}}">
      <p>Product Name:</p>
      <input type="text" name="name" value="{{$data->name}}">
      @error('name')
        <div class="alert alert-danger" id="name">*{{ $message }}</div>
      @enderror
      <p>Product Price:</p>
      <input type="text" name="price" value="{{$data->price}}">
      @error('price')
        <div class="alert alert-danger" id="price">*{{ $message }}</div>
      @enderror
      <p>Product Categories:</p>
      <input type="text" name="categories" value="{{$data->categories}}">
      @error('categories')
        <div class="alert alert-danger" id="categories">*{{ $message }}</div>
      @enderror
      <div class="new-product-textarea">
        <p>Product Details:</p>
        <textarea class="textarea" name="details">{{$data->details}}</textarea>
        @error('details')
          <div class="alert alert-danger" id="details">*{{ $message }}</div>
        @enderror
        <p>Product Description:</p>
        <textarea class="textarea" name="description">{{$data->description}}</textarea>
        @error('description')
          <div class="alert alert-danger" id="description">*{{ $message }}</div>
        @enderror
      </div>
      <p>Pieces in Stock:</p>
      <input type="number" id="pieces_in_stock" name="pieces_in_stock" value="{{$data->pieces_in_stock}}" min="0">
      @error('pieces_in_stock')
        <div class="alert alert-danger" id="pieces_in_stock">*{{ $message }}</div>
      @enderror
      <div class="new-product-extra">
        <div class="inputs">
          <p>Product Tags:</p>
          <input type="text" name="tags" id="extra-input" value="{{$data->tags}}">
          @error('tags')
          <div class="alert alert-danger" id="tags">*{{ $message }}</div>
          @enderror
          <p>Bloom Time:</p>
          <input type="text" name="bloom_time" id="extra-input" value="{{$data->bloom_time}}">
          @error('bloom_time')
          <div class="alert alert-danger" id="bloom_time">*{{ $message }}</div>
          @enderror
        </div>
        <div class="inputs">
          <p>Product Maintenance:</p>
          <input type="text" name="maintenance" id="extra-input" value="{{$data->maintenance}}">
          @error('maintenance')
          <div class="alert alert-danger" id="maintenance">*{{ $message }}</div>
          @enderror
          <p>Product Fragrance:</p>
          <input type="text" name="fragrance" id="extra-input" value="{{$data->fragrance}}">
          @error('fragrance')
          <div class="alert alert-danger" id="fragrance">*{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div id="imageContainer">
        <img id="selectedImage" src="{{asset('images/plants/'.$data->image)}}" alt="Your selected image will appear here">
      </div>
      <input id="new-product-button" type="submit" value="SUBMIT">
    </form>
  </div>
</div>
@endsection