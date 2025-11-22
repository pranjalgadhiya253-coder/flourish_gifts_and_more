@extends('admin.layout.admin-master')

@section('content')
<div id="loader">
  <div class="circle-loader"></div>
</div>
<div class="main-admin-palen-body">
  <div class="sidenev">
    <div class="admin-panel-company-logo">
      <img src="{{ asset('images/logo.png') }}">
    </div>
    <div class="sidenav">
      <ul>
        <li><a href="{{ route('dashboard') }}"><i class="fa-brands fa-intercom" id="tag"></i><p class="menu_list">Dashboard</p></a></li>
        <li><a href="{{ route('popularproduct_crud') }}"><i class="fa fa-cubes" id="tag"></i><p class="menu_list">Popular Products</p></a></li>
        <li><a href="{{ route('blog_crud') }}"><i class="fa-solid fa-blog" id="tag"></i><p class="menu_list">Blogs</p></a></li>
        <li><a href="{{ route('orders_crud') }}"><i class="fa-solid fa-boxes-packing" id="tag"></i><p class="menu_list">Orders</p></a></li>
        <li><a><i class="fa-solid fa-layer-group" id="tag"></i><p class="menu_list" id="flip">Collections</p></a></li>
        <div class="collections-categories" id="panel">
          <div class="admin-categorie-option"><a href="{{ route('macrameproducts_crud') }}"><i class="fa-solid fa-stop"></i><p>Macrame products</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('plants_crud') }}"><i class="fa-solid fa-stop"></i><p>Plants</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('customizedproducts_crud') }}"><i class="fa-solid fa-stop"></i><p>Customized products</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('giftboxhampers_crud') }}"><i class="fa-solid fa-stop"></i><p>Gift box hampers</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('beautyandgrooming_crud') }}"><i class="fa-solid fa-stop"></i><p>Beauty and Grooming</p></a></div>
        </div>
        <li class="logout_i">
          <form method="POST" action="{{ route('admin_logout') }}">
            @csrf
            <i class="fa-solid fa-arrow-right-from-bracket" id="logout_tag"></i>
            <button type="submit" class="menu_logout_button"><p class="menu_list">Logout</p></button>
          </form>
        </li>
      </ul>
    </div>
  </div>
  <div class="main-body">
    <div class="page_path">
      <p class="page_path_name">
        <a href="{{route('orders_crud')}}" style="text-decoration: none;color: #666666;margin-left: 19%;">Orders</a> <i class="fa-solid fa-angle-right"></i> Courier Received Successfully
      </p>
    </div>
    <div class="upper-section">
      <a href="{{route('beautyandgrooming_addnew_form')}}" style="visibility: hidden;"><button type="submit" class="addnew"><i class="fa-solid fa-plus"></i>Add New</button></a>
      <input id="myInput" type="search" class="admin-search" placeholder="search" name="">
      <i class="fa-solid fa-magnifying-glass" id="admin-search_icon"></i>
    </div>

    <div class="crud-table">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>User Name</th>
            <th>Total Amount</th>
            <th>Payment Method</th>
            <th>Payment Status</th>
            <th>Delivery Status</th>
            <th>Received</th>
            <th>Delete</th>
          </tr>
        </thead>
        <tbody id="myTable">
          @foreach ($orders as $i)
          <tr>
            <td>{{ $i->id }}</td>
            <td>{{ $i->register->first_name }} {{ $i->register->last_name }}</td>
            <td>₹{{ $i->total_amount }}</td>
            <td>{{ $i->payment_method }}</td>
            <td>{{ $i->status }}</td>
            <td>
              @if($i->courier)
                {{ $i->courier->status }}
              @endif
            </td>
            <td>
              @if($i->courier->is_received == 1)
                <i class="fa-solid fa-square-check" style="font-size: 22px;color: limegreen;"></i>
              @else
                No
              @endif
            </td>
            <td><a href="{{ route('remove.order', ['id' => $i->id]) }}"><button type="button" class="delete-orders"><i class="fa-regular fa-circle-xmark"></i></button></a></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
