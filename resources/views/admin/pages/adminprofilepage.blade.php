<!DOCTYPE html>
<html lang="en">
@extends('admin.layout.admin-master')
@section('content')
<div class="main-admin-profile-card">
    <div class="profile-card">
        <img src="{{asset('images/admins/'.$data->image)}}" alt="User Image">
        <h2 id="name">{{$data->first_name}} {{$data->last_name}}</h2>
        <p><strong>Email:</strong> <span id="email">{{$data->email}}</span></p>
        <p><strong>Phone:</strong> <span id="phone">{{$data->phone}}</span></p>
        <div class="adminprofile_logout_edit_button">
            <form method="POST" action="{{ route('admin_logout') }}">
                @csrf
                <button type="submit" class="adminprofile_logout_button"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</button>
            </form>
            <a href="{{asset('admin_edit/'.$data->id)}}"><button class="edit-btn"><i class="fa-regular fa-pen-to-square"></i>Edit Profile</button></a>
         </div>
    </div>
</div>
@endsection
