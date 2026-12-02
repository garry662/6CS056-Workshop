<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
class AuthController extends Controller
{
/**
* Show the registration form.
*/
public function showRegister(): View
{
return view('auth.register');
}
/**
* Handle the registration form submission.
*/
public function register(Request $request): RedirectResponse
{
$validated = $request->validate([
'name' => ['required', 'string', 'max:255'],
'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
'password' => ['required', 'confirmed', Password::min(8)],
]);
// Only name, email and password are used.
// 'role' is never taken from the form, so the database default 'user' applies.
$user = User::create([
'name' => $validated['name'],
'email' => $validated['email'],
'password' => $validated['password'], // hashed automatically by the 'hashed' cast
]);
Auth::login($user);
$request->session()->regenerate();
return redirect()
->route('courses.index')
->with('success', "Welcome, {$user->name}! Your account has been created.");
}
/**
* Show the login form.
*/
public function showLogin(): View
{
return view('auth.login');
}
/**
* Handle the login form submission.
*/
public function login(Request $request): RedirectResponse
{
// 1. Validate the submitted credentials
$credentials = $request->validate([
'email' => ['required', 'string', 'email'],
'password' => ['required', 'string'],
]);
// 2. Attempt authentication
if (Auth::attempt($credentials, $request->boolean('remember'))) {
// 3. Regenerate the session (prevents session fixation)
$request->session()->regenerate();
// 4. Redirect to the page they wanted, or the courses list
return redirect()
->intended(route('courses.index'))
->with('success', 'Logged in successfully.');
}
// 5. Generic error: doesn't reveal whether the email exists
return back()
->withErrors(['email' => 'The provided credentials do not match our records.'])
->onlyInput('email');
}
/**
* Log the user out (POST only).
*/
public function logout(Request $request): RedirectResponse
{
Auth::logout();
// Invalidate the old session and regenerate the CSRF token
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect()
->route('login')
->with('success', 'You have been logged out.');
}
}