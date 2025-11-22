<header>
	<div class="header">
		
		<div class="welcome-admin">
			<p>welcome! {{ session('first_name') ?? 'Guest' }} &#128075;</p>
		</div>
		<div class="admin-account-section">
			<a href="{{ url('adminprofile/' . session('admin')) }}" style="width:43%;">
			<div class="admin-profile-img">
			<img src="{{ session('adminimage') }}" alt="admin Image" />
			</div>
			</a>
			<div class="admin-profile-name">{{ session('first_name') ?? 'Guest' }}</div>
		</div>
	</div>
</header>