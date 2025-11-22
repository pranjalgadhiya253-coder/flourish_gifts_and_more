@extends('users.layout.master')
@section('content')
<div class="profileupdate-main">
  <div class="profile-nav">
    <a href="{{route('userprofile')}}"><i class="fa-solid fa-arrow-left-long"></i></a>
  </div>
  <form action="{{ route('userprofile_update') }}" method="POST">
    @csrf 
    <h1>Edit Profile</h1>
    <div class="userprofile_edit_label_input">
      <div class="userprofile_edit_labels">
        <label for="first_name">First Name:</label>
        <label for="last_name">Last Name:</label>
        <label for="email">Email:</label>
        <label for="phone">Phone:</label>
        <label for="twitter">Twitter:</label>
        <label for="facebook">facebook:</label>
        <label for="instagram">instagram:</label>
        <label for="linkedin">linkedin:</label>
        <label for="linkedin">Address:</label>
      </div>
      <div class="userprofile_edit_inputs">
        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
        <input type="text" id="twitter" name="twitter" value="{{ old('twitter', $user->twitter) }}">
        <input type="text" id="facebook" name="facebook" value="{{ old('facebook', $user->facebook) }}">
        <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $user->instagram) }}">
        <input type="text" id="linkedin" name="linkedin" value="{{ old('linkedin', $user->linkedin) }}">
        <input type="text" id="address" name="address" value="{{ old('address', $user->address) }}">
      </div>
    </div>
    <div class="userprofile_edit_images">
      <label for="image">Select Image:</label>
      <div class="image-selection">
        <div class="avatar-frame">
          <label>
            <input type="radio" name="image" value="1" {{ $user->image == 1 ? 'checked' : '' }} class="image-option"><br>
            <div class="avatar-img">
              <img src="{{asset('images/userprofile/avatar.png')}}" alt="Image 1" class="image-thumbnail">
            </div>
          </label>
        </div>
        <div class="avatar-frame">
          <label>
            <input type="radio" name="image" value="2" {{ $user->image == 2 ? 'checked' : '' }} class="image-option"><br>
            <div class="avatar-img">
              <img src="{{asset('images/userprofile/avatar1.png')}}" alt="Image 2" class="image-thumbnail">
            </div>
          </label>
        </div>
        <div class="avatar-frame">
          <label>
            <input type="radio" name="image" value="3" {{ $user->image == 3 ? 'checked' : '' }} class="image-option"><br>
            <div class="avatar-img">
              <img src="{{asset('images/userprofile/avatar2.png')}}" alt="Image 3" class="image-thumbnail">
            </div>
          </label>
        </div>
        <div class="avatar-frame">
          <label>
            <input type="radio" name="image" value="4" {{ $user->image == 4 ? 'checked' : '' }} class="image-option"><br>
            <div class="avatar-img">
              <img src="{{asset('images/userprofile/avatar3.png')}}" alt="Image 4" class="image-thumbnail">
            </div>
          </label>
        </div>
        <div class="avatar-frame">
          <label>
            <input type="radio" name="image" value="5" {{ $user->image == 5 ? 'checked' : '' }} class="image-option"><br>
            <div class="avatar-img">
              <img src="{{asset('images/userprofile/avatar4.png')}}" alt="Image 5" class="image-thumbnail">
            </div>
          </label>
        </div>
      </div>
    </div>
    <button type="submit" class="profile-edit-button">Edit</button>
  </form>
</div>
@if(session('success'))
    <div>{{ session('success') }}</div>
@endif
@endsection