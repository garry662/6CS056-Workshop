<nav class="navbar">
<a href="{{ url('/') }}" class="brand">Training Institute</a>
<div style="display: flex; align-items: center; gap: 15px;">
{{-- Shown only to logged-in users --}}
@auth
<a href="{{ route('courses.index') }}"
class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
Courses
</a>
<a href="{{ route('students.index') }}"
class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
Students
</a>
<span style="opacity: 0.8;">
{{ auth()->user()->name }}
@if (auth()->user()->isAdmin())
(Admin)
@endif
</span>
{{-- Logout must be a POST form, not a link --}}
<form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
@csrf
<button type="submit"
style="background: none; border: none; color: inherit; font: inherit; cursor: pointer;
padding: 0; text-decoration: underline;">
Log Out
</button>
</form>
@endauth
{{-- Shown only to visitors who are not logged in --}}
@guest
<a href="{{ route('register') }}"
class="{{ request()->routeIs('register') ? 'active' : '' }}">
Register
</a>
<a href="{{ route('login') }}"
class="{{ request()->routeIs('login') ? 'active' : '' }}">
Login
</a>
@endguest
</div>
</nav>