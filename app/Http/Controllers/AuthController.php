<?php
namespace App\Http\Controllers;
use App\Mail\OtpMail;
use App\Models\SiteLog;
use App\Models\User;
use Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function authPage(){
        return Inertia::render('Auth/Login');
    }
    public function handleIdentifier(Request $request){
        $request->validate([
            'identifier' => [
                'required',
                function ($attribute, $value, $fail){
                    $isEmail = filter_var($value, FILTER_VALIDATE_EMAIL);
                    $isPhone = preg_match("/^09\d{9}$/", $value);
                    if (!($isEmail || $isPhone)) {
                        $fail('لطفا یک ایمیل یا موبایل معتبر وارد کنید');
                    }
                }
            ]
        ]);
        try{
            $otp = random_int(1000,9999);
        }
        catch(\Throwable $e){
            $otp = mt_rand(1000,9999);
        }
        $request->session()->put([
            'otp' => Hash::make($otp),
            'otp_expire' => now()->addSeconds(180),
            'otp_sent_at' => now(),
            'identifier' => $request['identifier']
        ]);
        if(filter_var($request['identifier'], FILTER_VALIDATE_EMAIL)){
            try{
                Mail::to($request['identifier'])->queue(new OtpMail($otp));
            }
            catch(\Exception $e){
                Log::error('otp mail error: '.$e->getMessage());
                return redirect()->back()->with(['mail-error' => 'ارسال ایمیل با خطا مواجه شد']);
            }
        }
        return redirect()->route('otp-page');
    }
    public function otpPage(Request $request){
        $otpExpire = $request->session()->get('otp_expire');
        $otpSendAt = $request->session()->get('otp_sent_at');
        return Inertia::render('Auth/LoginOtp', [
            'otp_expire' => $otpExpire,
            'otp_sent_at' => $otpSendAt
        ]);
    }
    public function verifyOtp(Request $request){
        $otp_input = $request->otp;
        $validator = Validator::make(['otp' => $otp_input],[
            'otp' => 'required|digits:4'
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }
        $otp_hash = $request->session()->get('otp');
        $otp_expire = $request->session()->get('otp_expire');
        $identifier = $request->session()->get('identifier');
        if (!$otp_expire || now()->gt($otp_expire)){
            return back()->withErrors(['otp'=>'رمز یکبار مصرف منقضی شده است']);
        }
        $limitKey = 'otp:'.$request->ip();
        if(RateLimiter::tooManyAttempts($limitKey,5)){
            return redirect()->back()->withErrors(['otp' =>"تعداد تلاش‌های ورود شما از حد مجاز فراتر رفته است دقایقی دیگر تلاش کنید"]);
        }
        if(!Hash::check($otp_input, $otp_hash)){
            RateLimiter::hit($limitKey,300);
            return redirect()->back()->withErrors(['otp'=>'رمز یکبار مصرف اشتباه می‌باشد']);
        }
        $request->session()->forget(['otp', 'otp_expire']);
        $has_exist = User::where('email', $identifier)->orWhere('mobile',$identifier)->first();
        if(!$has_exist){
            $user = User::create([
                'email' => filter_var($identifier,FILTER_VALIDATE_EMAIL) ? $identifier : null,
                'mobile' => preg_match("/^09\d{9}$/", $identifier) ? $identifier : null,
                'last_ip' => $request->ip(),
                'last_user_agent' => $request->userAgent(),
            ]);
            SiteLog::create([
                'user_id' => $user->id,
                'action' => 'ایجاد حساب کاربری',
                'action_detail' => 'ایجاد حساب از طریق رمز یکبار مصرف',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }
        else{
            $user = $has_exist;
            SiteLog::create([
                'user_id' => $user->id,
                'action' => 'ورود',
                'action_detail' => 'ورود به حساب از طریق رمز یکبار مصرف',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }
        Auth::guard('web')->login($user);
        RateLimiter::clear($limitKey);
        $request->session()->forget(['identifier','otp_sent_at']);
        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }
    public function resendOtp(Request $request){
        $sentAt = $request->session()->get('otp_sent_at');
        if ($sentAt && $sentAt->diffInSeconds(now()) < 180) {
            return back()->withErrors([
                'otp' => 'هنوز امکان ارسال مجدد رمز یکبار مصرف وجود ندارد'
            ]);
        }
        $request->session()->forget(['otp','otp_expire','otp_sent_at']);
        $identifier = $request->session()->get('identifier');
        if(!$identifier){
            return redirect()->route('auth-page');
        }
        try{
            $otp = random_int(1000,9999);
        }
        catch(\Throwable $e){
            $otp = mt_rand(1000,9999);
        }
        $request->session()->put([
            'otp' => Hash::make($otp),
            'otp_expire' => now()->addSeconds(180),
            'otp_sent_at' => now()
        ]);
        try {
            Mail::to($identifier)->queue(new OtpMail($otp));
        }
        catch (\Exception $e) {
            Log::error($e->getMessage());
            return back()->withErrors([
                'otp' => 'ارسال کد با خطا مواجه شد'
            ]);
        }
        return redirect()->route('otp-page');
    }
    public function loginPasswordPage(Request $request){
        return Inertia::render('Auth/LoginPassword', []);
    }
    public function verifyPassword(Request $request){
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8|max:128',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $validated = $validator->validated();
        $identifier = $request->session()->get('identifier');
        if(!$identifier){return redirect()->route('auth-page');}
        $identifier_field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $limitKey = Str::lower($identifier_field).':'.$identifier.':'.$request->ip();
        if(RateLimiter::tooManyAttempts($limitKey,3)){
            $seconds = RateLimiter::availableIn($limitKey);
            return redirect()->back()->withErrors(['general' => "به دلیل تلاش‌های ناموفق،باید $seconds ثانیه صبر کنید"]);
        }
        RateLimiter::hit($limitKey,300);
        $response = Auth::guard('web')->attempt([
            $identifier_field => $identifier,
            'password' => $validated['password']
        ]);
        if($response){
            RateLimiter::clear($limitKey);
            SiteLog::create([
                'user_id' => Auth::id(),
                'action' => 'ورود با رمز کاربری',
                'action_detail' => 'ورود به حساب کاربری از طریق رمز عبور',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            $request->session()->forget(['identifier','otp','otp_expire','otp_sent_at']);
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }
        else{
            return redirect()->back()->withErrors(['general'=> 'اطلاعات وارد شده معتبر نمی‌باشد']);
        }
    }
    public function forgotPassword(Request $request){
        $email = $request->session()->get('identifier');
        if(!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)){
            return redirect()->back()->with(['error'=> 'از معتبر بودن ایمیل اطمینان حاصل کنید']);
        }
        $status = Password::sendResetLink([
            'email' => $email
        ]);
        return $status === Password::RESET_LINK_SENT
            ? back()->with(['success' => __($status)])
            : back()->with(['error' => __($status)]);
    }
    public function showResetPassword(Request $request,$token){
        return Inertia::render('Auth/ForgotReset', ['token' => $token]);
    }
    public function resetPassword(Request $request){
        $email = $request->session()->get('identifier');
        if(!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)){
            return redirect()->back()->withErrors(['email'=> 'از معتبر بودن ایمیل اطمینان حاصل کنید']);
        }
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'password' => 'required|min:8|max:255|confirmed'
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }
        $input = $request->only(['token', 'password', 'password_confirmation']);
        $input['email'] = $email;
        $status = Password::reset(
            $input,
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
                SiteLog::create([
                    'user_id' => $user->id,
                    'action' => 'بازنشانی رمز کاربری',
                    'action_detail' => 'کاربر رمز خود را بازنشانی کرد',
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }
        );
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login-password-page')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
    public function logout(Request $request){
        $user_id = Auth::id();
        Auth::guard('web')->logout();
        SiteLog::create([
            'user_id' => $user_id,
            'action' => 'خروج از حساب کاربری',
            'action_detail' => 'کاربر از حساب خود خارج شد',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
