@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
    <p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> Account</p>
</div>
<!-- end nevigation -->
<div class="main_content_section">
    <p class="main_content_title">Account</p>
    <hr>
    <div class="user-profile-main">
        <div class="user-profile-frame">
            <div class="user-profile-image">
                <div class="user-profile-image-frame"></div>
                @if($user->image == 1)
                    <img src="{{ asset('images/userprofile/avatar.png') }}" alt="Avatar 1">
                @elseif($user->image == 2)
                    <img src="{{ asset('images/userprofile/avatar1.png') }}" alt="Avatar 2">
                @elseif($user->image == 3)
                    <img src="{{ asset('images/userprofile/avatar2.png') }}" alt="Avatar 2">
                @elseif($user->image == 4)
                    <img src="{{ asset('images/userprofile/avatar3.png') }}" alt="Avatar 2">
                @elseif($user->image == 5)
                    <img src="{{ asset('images/userprofile/avatar4.png') }}" alt="Avatar 2">    
                @else
                    <!-- Default Image-->
                    <img src="{{ asset('images/userprofile/avatar.png') }}" alt="Default Avatar">
                @endif
            </div>
            <div class="user-profile-details">
                <div class="user-profile-title">
                    <p>Information</p>
                    <a href="{{route('userprofile_edit')}}"><i class="fa-regular fa-pen-to-square"></i></a>
                    <hr>
                </div>
                @if($user)
                <div class="user-profile-info">
                    <div class="user-profile-section">
                        <h2>First name</h2>
                        <hr>
                        <p><span><p>{{ $user->first_name }}</p></span></p>
                    </div>
                    <div class="user-profile-section">
                        <h2>Last name</h2>
                        <hr>
                        <p><span>{{ $user->last_name }}</span></p>
                    </div>
                    <div class="user-profile-section">
                        <h2>Emain ID</h2>
                        <hr>
                        <p>{{ $user->email }}</p>
                    </div>
                    <div class="user-profile-section">
                        <h2>Phone</h2>
                        <hr>
                        <p>{{ $user->phone }}</p>
                    </div>
                    <div class="user-profile-section">
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                    </div>
                    <div class="user-profile-section">
                        <form method="POST" action="{{ route('users_logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </div>
                    @else
                        <p>User not found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection