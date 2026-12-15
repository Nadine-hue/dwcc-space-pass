<?php
namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterStudentRequest;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View { return view('auth.login'); }
    public function login(LoginRequest $request, RateLimiter $limiter): RedirectResponse
    {
        $email = strtolower(trim($request->string('email')->toString()));
        $key = 'login:'.Str::transliterate($email).'|'.$request->ip();
        if ($limiter->tooManyAttempts($key, 5)) return back()->withErrors(['email'=>'Too many attempts. Try again shortly.'])->onlyInput('email');
        if (! Auth::attempt(['email'=>$email,'password'=>$request->string('password')->toString(),'active'=>true], $request->boolean('remember'))) {
            $limiter->hit($key, 60); return back()->withErrors(['email'=>'These credentials are not valid or the account is inactive.'])->onlyInput('email');
        }
        $limiter->clear($key); $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }
    public function logout(Request $request): RedirectResponse { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login')->with('status','You have been signed out.'); }
    public function showRegister(): View { return view('auth.register', ['departments'=>Department::where('active',true)->orderBy('name')->get()]); }
    public function register(RegisterStudentRequest $request): RedirectResponse
    {
        $student = Role::where('code','student')->firstOrFail();
        $user = DB::transaction(fn () => User::create(['name'=>$request->string('name')->trim()->toString(),'email'=>$request->string('email')->toString(),'password'=>$request->string('password')->toString(),'role_id'=>$student->id,'department_id'=>$request->integer('department_id'),'active'=>true]));
        event(new Registered($user));
        Auth::login($user); $request->session()->regenerate();
        return redirect()->route('verification.notice');
    }
}
