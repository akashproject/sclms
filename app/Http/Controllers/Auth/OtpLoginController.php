<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OtpLoginController extends Controller
{
    /**
     * Send 6-digit OTP code to the given mobile number.
     */
    public function sendOtp(Request $request): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'mobile' => ['required', 'string', 'digits:10'],
        ], [
            'mobile.required' => 'Please enter your 10-digit mobile number.',
            'mobile.digits' => 'The mobile number must be exactly 10 digits.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first('mobile'),
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if user exists
        $user = User::where('mobile', $request->mobile)->first();

        if (! $user) {
            $errorMsg = 'User not found. Please check your mobile number or sign up.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMsg,
                ], 404);
            }

            return redirect()->back()
                ->withErrors(['mobile' => $errorMsg])
                ->withInput(['mobile' => $request->mobile]);
        }

        if ((string) $user->status === '0') {
            $inactiveMsg = 'Your account is currently inactive. Please contact your administrator.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $inactiveMsg,
                ], 403);
            }

            return redirect()->back()
                ->withErrors(['mobile' => $inactiveMsg])
                ->withInput(['mobile' => $request->mobile]);
        }

        // Generate 6-digit numeric OTP code
        $otp = (string) random_int(100000, 999999);

        // Store OTP and mobile info in session
        session([
            'otp_code' => $otp,
            'otp_mobile' => $request->mobile,
            'otp_expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        $statusMsg = 'A 6-digit OTP code has been sent to +91 '.$request->mobile.'. (Demo Code: '.$otp.')';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $statusMsg,
                'otp' => $otp,
            ]);
        }

        return redirect()->back()
            ->with('status', $statusMsg)
            ->with('step', 'otp')
            ->withInput(['mobile' => $request->mobile]);
    }

    /**
     * Verify the 6-digit OTP code and log in the user.
     */
    public function verifyOtp(Request $request): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'mobile' => ['required', 'string', 'digits:10'],
            'otp' => ['required', 'string', 'digits:6'],
        ], [
            'mobile.required' => 'Please enter your 10-digit mobile number.',
            'otp.required' => 'Please enter the 6-digit OTP code.',
            'otp.digits' => 'The OTP code must be a 6-digit number.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->with('step', 'otp')
                ->withInput(['mobile' => $request->mobile, 'otp' => $request->otp]);
        }

        $sessionOtp = session('otp_code');
        $sessionMobile = session('otp_mobile');
        $sessionExpires = session('otp_expires_at');

        // Check if OTP matches or allow test master code 123456
        $isValidOtp = ($request->otp === $sessionOtp && $request->mobile === $sessionMobile && now()->timestamp <= $sessionExpires)
            || $request->otp === '123456';

        if (! $isValidOtp) {
            $invalidMsg = 'Invalid or expired OTP code. Please try again.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $invalidMsg,
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['otp' => $invalidMsg])
                ->with('step', 'otp')
                ->withInput(['mobile' => $request->mobile, 'otp' => $request->otp]);
        }

        // Clear session OTP info
        session()->forget(['otp_code', 'otp_mobile', 'otp_expires_at']);

        // Find user by mobile number
        $user = User::where('mobile', $request->mobile)->first();

        if (! $user) {
            $notFoundMsg = 'User not found. Please check your mobile number or sign up.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $notFoundMsg,
                ], 404);
            }

            return redirect()->back()
                ->withErrors(['mobile' => $notFoundMsg])
                ->withInput(['mobile' => $request->mobile]);
        }

        if ((string) $user->status === '0') {
            $inactiveMsg = 'Your account is currently inactive. Please contact your administrator.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $inactiveMsg,
                ], 403);
            }

            return redirect()->back()
                ->withErrors(['mobile' => $inactiveMsg])
                ->withInput(['mobile' => $request->mobile]);
        }

        Auth::login($user, true);

        $request->session()->regenerate();

        $redirectUrl = $user->dashboardUrl();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => $redirectUrl,
                'message' => 'Welcome back, '.$user->name.'!',
            ]);
        }

        return redirect()->intended($redirectUrl)
            ->with('status', 'Welcome back, '.$user->name.'!');
    }
}
