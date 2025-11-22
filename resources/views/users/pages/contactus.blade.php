@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<!-- start nevigation -->
<div class="page_path">
	<p class="page_path_name"><a href="{{route('home')}}">Home</a> <i class="fa-solid fa-angle-right"></i> Contact US</p>
</div>
<!-- end nevigation -->
<!-- start form -->
<div class="main_content_section">
	<p class="main_content_title">Contact Us</p>
	<hr>
	<p class="contactus_form_subtitle_1">You can contact us any way that is convenient for you. We are available 24/7 via fax, email or telephone. You can also use a quick contact form below or visit our office personally.</p>
	<p class="contactus_form_subtitle_1">Email us with any questions or inquiries or use our contact data. We would be happy to answer your questions.</p>
	<form class="contact_form" action="{{url('contact_store')}}" method="POST" enctype="multipart/form-data">
		@csrf
		<div class="contact_form_info_fields">
			<div class="contact_name_field">
				<label>Name</label>
				<input type="text" name="user_name">
				@error('user_name')
			       <div class="alert alert-danger" id="user_name">*{{ $message }}</div>
			    @enderror
			</div>
			<div class="contact_email_field">
				<label>Email</label>
				<input type="email" name="user_email">
				@error('user_email')
			       <div class="alert alert-danger" id="user_email">*{{ $message }}</div>
			    @enderror
			</div>
			<div class="contact_phone_field">
				<label>Phone</label>
				<input type="tel" name="user_phone">
				@error('user_phone')
			       <div class="alert alert-danger" id="user_phone">*{{ $message }}</div>
			    @enderror
			</div>
		</div>
		<div class="contact_textarea">
			<label>Message</label>
			<textarea name="messages" class="message"></textarea>
			@error('messages')
				<div class="alert alert-danger" id="messages">*{{ $message }}</div>
			@enderror
		</div>
		<input class="contact-submit-button" type="submit" value="SUBMIT">
	</form>
</div>
<!-- end form -->
@endsection