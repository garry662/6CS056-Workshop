<x-layouts.app title="Log In">
<div style="max-width: 420px; margin: 40px auto;">
<h1>Log In</h1>
<form method="POST" action="{{ route('login.store') }}">
@csrf
<div style="margin-bottom: 15px;">
<label for="email">Email</label><br>
<input type="email" id="email" name="email" value="{{ old('email') }}"
required autofocus style="width: 100%; padding: 8px;">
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
<label>
<input type="checkbox" name="remember"> Remember me
</label>
</div>
<button type="submit" style="padding: 10px 20px;">Log In</button>
</form>
<p style="margin-top: 15px;">
Don't have an account? <a href="{{ route('register') }}">Register</a>
</p>
</div>
</x-layouts.app>
