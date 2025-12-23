<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Twilio\Rest\Client;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/login'; // redirect after OTP verification

    public function __construct()
    {
        $this->middleware('guest');
    }

    // Validator for registration form
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'mobile_number' => ['required', 'digits:10', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    // Create user but don't log in
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile' => $data['mobile_number'],
            'password' => Hash::make($data['password']),
            'is_verified' => false,
            'office_id' => 0,
            'role' => 'staff'
        ]);
    }

    // Override default register logic
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        $otp = rand(100000, 999999);

        session([
            'otp' => $otp,
            'otp_user_id' => $user->id,
        ]);

        // Send OTP via Twilio
        try {
            $mobile = '7356679209';
            $twilio = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
            $twilio->messages->create(
                '+91' . $mobile,
                [
                    'from' => env('TWILIO_PHONE_NUMBER'),
                    'body' => 'Your OTP is: ' . $otp,
                ]
            );
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['mobile' => 'Failed to send OTP: ' . $e->getMessage()]);
        }

        return redirect()->route('verify.otp');
    }

    // Show OTP input form
    public function showOtpForm()
    {
        return view('auth.verify_otp');
    }

    // Verify OTP and activate account
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        if ($request->otp == Session::get('otp')) {
            $user = User::find(Session::get('otp_user_id'));

            if ($user) {
                $user->is_verified = true;
                $user->save();

                Session::forget(['otp', 'otp_user_id']);
                session()->flash('success', 'Your account has been successfully verified!');
                return redirect()->route('login');
            }
        }

        return back()->withErrors(['otp' => 'Invalid OTP.']);
    }
}
