<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserActivityLog;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        $rules = [
            'first_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'last_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'account_type' => ['required', 'string', 'in:homeowner,supplier,contractor,engineer,architect,quantity_surveyor,developer,interior_designer'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['string', 'in:doors,tiles,roofing,cement,plumbing,electrical,paint,furniture,pop,smart_home,security_doors,granite'],
        ];

        // Make company name required for business accounts
        $businessRoles = User::getBusinessRoles();
        if (in_array($data['account_type'] ?? '', $businessRoles)) {
            $rules['company_name'][] = 'required';
            $rules['company_name'][] = 'min:2';
        }

        return Validator::make($data, $rules);
    }

    protected function create(array $data)
    {
        try {
            DB::beginTransaction();
            
            // Generate unique user ID
            $userId = 'BW-' . strtoupper(Str::random(4)) . '-' . date('Y') . '-' . rand(1000, 9999);
            
            // Generate verification code
            $verificationCode = rand(100000, 999999);
            
            // Prepare user data
            $userData = [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'full_name' => $data['first_name'] . ' ' . $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'role' => $data['account_type'],
                'company_name' => $data['company_name'] ?? null,
                'user_id' => $userId,
                'is_active' => true,
                'is_verified' => false,
                'verification_method' => 'email',
                'verification_code' => $verificationCode,
                'interests' => $data['interests'] ?? [],
                'registration_ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ];
            
            // Remove any null values that might cause issues
            $userData = array_filter($userData, function($value) {
                return $value !== null;
            });
            
            // Create user
            $user = User::create($userData);
            
            // Create user profile
            try {
                if (class_exists('App\Models\UserProfile')) {
                    UserProfile::create([
                        'user_id' => $user->id,
                        'role' => $data['account_type'],
                        'company' => $data['company_name'] ?? null,
                        'phone' => $data['phone'] ?? null,
                        'timezone' => 'Africa/Lagos',
                        'preferences' => [
                            'notifications' => true,
                            'email_alerts' => true,
                            'market_updates' => true,
                            'newsletter' => false,
                        ],
                    ]);
                }
            } catch (\Exception $e) {
                Log::warning('Could not create user profile: ' . $e->getMessage());
            }
            
            // Send Welcome Email
            try {
                if (class_exists('App\Notifications\WelcomeEmail')) {
                    $user->notify(new \App\Notifications\WelcomeEmail());
                    Log::info("Welcome email sent to: {$user->email}");
                }
            } catch (\Exception $e) {
                Log::error("Failed to send welcome email to {$user->email}: " . $e->getMessage());
            }
            
            // Log registration activity
            try {
                if (class_exists('App\Models\UserActivityLog')) {
                    UserActivityLog::create([
                        'user_id' => $user->id,
                        'action' => 'register',
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'metadata' => [
                            'role' => $data['account_type'],
                            'company' => $data['company_name'] ?? null,
                            'interests' => $data['interests'] ?? [],
                        ],
                    ]);
                }
            } catch (\Exception $e) {
                Log::warning('Could not log registration activity: ' . $e->getMessage());
            }
            
            DB::commit();
            
            Log::info("New user registered: {$user->email} (User ID: {$userId}, Role: {$data['account_type']})");
            
            return $user;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Registration failed: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());
            throw $e;
        }
    }

    /**
     * The user has been registered.
     * Redirect to role-specific dashboard.
     */
    protected function registered(Request $request, $user)
    {
        // Flash success message
        session()->flash('success', 'Welcome to BuildWise! Your account has been created successfully.');
        
        // Redirect to role-specific dashboard
        return RouteServiceProvider::redirectToDashboard();
    }

    public function showRegistrationForm()
    {
        $roles = User::getRoleOptions();
        $businessRoles = User::getBusinessRoles();
        $roleIcons = [];
        $roleDescriptions = [];
        
        foreach ($roles as $key => $label) {
            $roleIcons[$key] = User::getRoleIcon($key);
            $roleDescriptions[$key] = User::getRoleDescription($key);
        }
        
        return view('auth.register', compact('roles', 'businessRoles', 'roleIcons', 'roleDescriptions'));
    }
}