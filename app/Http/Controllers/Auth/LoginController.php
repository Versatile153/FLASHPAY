<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserActivityLog;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Validate the user login request.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);
    }

    /**
     * Get the needed authorization credentials from the request.
     */
    protected function credentials(Request $request)
    {
        $login = $request->input('login');
        
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            return ['email' => $login, 'password' => $request->input('password')];
        } else {
            return ['phone' => $login, 'password' => $request->input('password')];
        }
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // Check if user exists
        $login = $request->input('login');
        $user = null;
        
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $login)->first();
        } else {
            $user = User::where('phone', $login)->first();
        }
        
        // Check if user exists
        if (!$user) {
            return redirect()->back()
                ->withErrors(['login' => 'No account found with this email or phone number.'])
                ->withInput($request->except('password'));
        }
        
        // Check if user is active
        if (!$user->is_active) {
            $this->logActivity($user, 'login_failed', ['reason' => 'Account deactivated']);
            return redirect()->back()
                ->withErrors(['login' => 'Your account is deactivated. Please contact support.'])
                ->withInput($request->except('password'));
        }

        // Attempt login
        if ($this->guard()->attempt($this->credentials($request), $request->filled('remember'))) {
            $user = Auth::user();
            $this->logActivity($user, 'login_success');
            $user->update(['last_login_at' => now()]);
            
            // Clear login attempts
            $this->clearLoginAttempts($request);
            
            // Regenerate session
            $request->session()->regenerate();
            
            // Redirect to role-specific dashboard
            return RouteServiceProvider::redirectToDashboard();
        }

        // Login failed
        if ($user) {
            $this->logActivity($user, 'login_failed', ['reason' => 'Invalid credentials']);
        }
        
        $this->incrementLoginAttempts($request);
        
        return redirect()->back()
            ->withErrors(['login' => 'These credentials do not match our records.'])
            ->withInput($request->except('password'));
    }

    /**
     * Get the failed login response instance.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        return redirect()->back()
            ->withErrors(['login' => 'These credentials do not match our records.'])
            ->withInput($request->except('password'));
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $this->logActivity(Auth::user(), 'logout');
        }
        
        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home');
    }

    /**
     * The user has been authenticated.
     */
    protected function authenticated(Request $request, $user)
    {
        // Update last login
        $user->update(['last_login_at' => now()]);
        
        // Log activity
        $this->logActivity($user, 'login_success');
        
        // Redirect to role-specific dashboard
        return RouteServiceProvider::redirectToDashboard();
    }

    /**
     * Log user activity.
     */
    protected function logActivity($user, $action, $metadata = null)
    {
        if (!$user) return;
        
        try {
            if (class_exists('App\Models\UserActivityLog')) {
                UserActivityLog::create([
                    'user_id' => $user->id,
                    'action' => $action,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'metadata' => $metadata,
                ]);
            }
        } catch (\Exception $e) {
            // Silent fail for activity logging
            Log::warning('Activity logging failed: ' . $e->getMessage());
        }
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }
}