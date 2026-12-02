<x-layouts.app title="Register">
<div style="max-width: 420px; margin: 40px auto;">
<h1>Register</h1>
<form method="POST" action="{{ route('register.store') }}">
@csrf
<div style="margin-bottom: 15px;">
<label for="name">Name</label><br>
<input type="text" id="name" name="name" value="{{ old('name') }}"
required autofocus style="width: 100%; padding: 8px;">
@error('name')
<div style="color: #c0392b; font-size: 0.9em;">{{ $message }}</div>
@enderror
</div>
<div style="margin-bottom: 15px;">
<label for="email">Email</label><br>
<input type="email" id="email" name="email" value="{{ old('email') }}"
required style="width: 100%; padding: 8px;">
@error('email')
<div style="color: #c0392b; font-size: 0.9em;">{{ $message }}</div>
@enderror
</div>
<div style="margin-bottom: 15px;">
<label for="password">Password</label><br>
<input type="password" id="password" name="password"
required style="width: 100%; padding: 8px;">
@error('password')
<div style="color: #c0392b; font-size: 0.9em;">{{ $message }}</div>
@enderror
</div>
<div style="margin-bottom: 15px;">
<label for="password_confirmation">Confirm Password</label><br>
<input type="password" id="password_confirmation" name="password_confirmation"
required style="width: 100%; padding: 8px;">
</div>
<button type="submit" style="padding: 10px 20px;">Register</button>
</form>
<p style="margin-top: 15px;">
Already have an account? <a href="{{ route('login') }}">Log in</a>
</p>
</div>
</x-layouts.app>