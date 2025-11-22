@extends('admin.layout.admin-master')
@section('content')
<div id="loader">
  <div class="circle-loader"></div>
</div>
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
          <div class="admin-categorie-option"><a href="{{route('macrameproducts_crud')}}"><i class="fa-solid fa-stop" ></i><p>Macrame products</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('plants_crud')}}"><i class="fa-solid fa-stop" ></i><p>Plants</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('customizedproducts_crud')}}"><i class="fa-solid fa-stop" ></i><p>Customized products</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('giftboxhampers_crud')}}"><i class="fa-solid fa-stop" ></i><p>Gift box hampers</p></a></div>
          <div class="admin-categorie-option"><a href="{{route('beautyandgrooming_crud')}}"><i class="fa-solid fa-stop" ></i><p>Beauty and Grooming</p></a></div>
        </div>
        <li class="logout_i">
          <form method="POST" action="{{ route('admin_logout') }}">
            @csrf
            <i class="fa-solid fa-arrow-right-from-bracket" id="logout_tag"></i><button type="submit" class="menu_logout_button"><p class="menu_list">Logout</p></button>
          </form>
        </li>
      </ul>
    </div>
  </div>
  <div class="main-body">
    <div class="upper-section">
      <a href="{{route('plants_addnew_form')}}" style="visibility: hidden;"><button type="submit" class="addnew"><i class="fa-solid fa-plus"></i>Add New</button></a>
      <input id="myInput" type="search" class="admin-search" placeholder="search" name="">
      <i class="fa-solid fa-magnifying-glass" id="admin-search_icon"></i>
    </div>
    <div class="crud-table">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Options</th>
          </tr>
        </thead>
        <tbody id="myTable">
          @php
            $counter = 1; 
          @endphp
          @foreach($data as $i)
          <tr>
            <td>{{ $counter }}</td>
            <td>@if($i->p_type == 'macrame')
                    <a href="{{ url('macrame_details/' . $i->p_id) }}"><img src="{{ asset('images/macrameproducts/'.$i->p_image) }}" alt="{{ $i->p_name }}"></a>
                @elseif($i->p_type == 'plant')
                    <a href="{{url('plant_details/'.$i->p_id)}}"><img src="{{ asset('images/plants/'.$i->p_image) }}" alt="{{ $i->p_name }}"></a>
                @elseif($i->p_type == 'giftbox')
                    <a href="{{url('giftboxhampers_details/'.$i->p_id)}}"><img src="{{ asset('images/giftboxhampers/'.$i->p_image) }}" alt="{{ $i->p_name }}"></a>
                @elseif($i->p_type == 'customized')
                    <a href="{{url('customizedproduct_details/'.$i->p_id)}}"><img src="{{ asset('images/customizedproducts/'.$i->p_image) }}" alt="{{ $i->p_name }}"></a>
                @elseif($i->p_type == 'beauty')
                    <a href="{{url('beautyandgrooming_details/'.$i->p_id)}}"><img src="{{ asset('images/beautyandgrooming/'.$i->p_image) }}" alt="{{ $i->p_name }}"></a>
                @else
                    <img src="{{ asset('images/default/'.$i->p_image) }}" alt="{{ $i->p_name }}">
                @endif</td>
            <td>{{$i->p_name}}</td>
            <td>₹{{$i->p_price}}</td>
            <td class="options">
              <a href="{{asset('popularproduct_delete/'.$i->id)}}"><button type="button" class="btn btn-danger">Remove</button></a>
            </td>
          </tr>
          @php
            $counter++; 
          @endphp
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection