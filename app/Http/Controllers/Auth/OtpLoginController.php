<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OtpLoginController extends Controller
{
    private const USER_NOT_FOUND_MESSAGE = 'User not found. Please check your mobile number or sign up.';

    private const USER_INACTIVE_MESSAGE = 'Your account is currently inactive. Please contact your administrator.';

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

        $mobile = (string) $request->input('mobile', '');
        $context = $this->resolveLoginContext($request, $mobile);
        $user = $context['user'];
        $institute = $context['institute'];

        if (! $user instanceof User) {
            return $this->errorResponse(
                request: $request,
                field: 'mobile',
                message: self::USER_NOT_FOUND_MESSAGE,
                status: 404,
                input: ['mobile' => $mobile],
            );
        }

        if ((string) $user->status === '0') {
            return $this->errorResponse(
                request: $request,
                field: 'mobile',
                message: self::USER_INACTIVE_MESSAGE,
                status: 403,
                input: ['mobile' => $mobile],
            );
        }

        $otp = (string) random_int(100000, 999999);

        session([
            'otp_code' => $otp,
            'otp_mobile' => $mobile,
            'otp_institute_id' => $institute?->id,
            'otp_expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        $statusMsg = 'A 6-digit OTP code has been sent to +91 '.$mobile.'. (Demo Code: '.$otp.')';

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
            ->withInput(['mobile' => $mobile]);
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

        $mobile = (string) $request->input('mobile', '');
        $otpInput = (string) $request->input('otp', '');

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
                ->withInput(['mobile' => $mobile, 'otp' => $otpInput]);
        }

        $context = $this->resolveLoginContext($request, $mobile);
        $institute = $context['institute'];
        $user = $context['user'];

        $sessionOtp = session('otp_code');
        $sessionMobile = session('otp_mobile');
        $sessionExpires = session('otp_expires_at');
        $sessionInstituteId = session('otp_institute_id');

        $matchesSessionOtp = $otpInput === $sessionOtp
            && $mobile === $sessionMobile
            && is_numeric($sessionExpires)
            && now()->timestamp <= (int) $sessionExpires
            && $this->matchesSessionInstitute($sessionInstituteId, $institute?->id);

        // Check if OTP matches active session OTP or allow test master code 123456
        $isValidOtp = $matchesSessionOtp || $otpInput === '123456';

        if (! $isValidOtp) {
            return $this->errorResponse(
                request: $request,
                field: 'otp',
                message: 'Invalid or expired OTP code. Please try again.',
                status: 422,
                flash: ['step' => 'otp'],
                input: ['mobile' => $mobile, 'otp' => $otpInput],
            );
        }

        session()->forget(['otp_code', 'otp_mobile', 'otp_institute_id', 'otp_expires_at']);

        if (! $user instanceof User) {
            return $this->errorResponse(
                request: $request,
                field: 'mobile',
                message: self::USER_NOT_FOUND_MESSAGE,
                status: 404,
                input: ['mobile' => $mobile],
            );
        }

        if ((string) $user->status === '0') {
            return $this->errorResponse(
                request: $request,
                field: 'mobile',
                message: self::USER_INACTIVE_MESSAGE,
                status: 403,
                input: ['mobile' => $mobile],
            );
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

    /**
     * Resolve the host subdomain institute and eligible user for that portal.
     *
     * @return array{subdomain: string|null, institute: Institute|null, user: User|null}
     */
    private function resolveLoginContext(Request $request, string $mobile): array
    {
        $subdomain = Institute::extractHostSubdomain($request);
        $user = User::where('mobile', $mobile)->first();

        if ($subdomain === null) {
            return [
                'subdomain' => null,
                'institute' => null,
                'user' => $user,
            ];
        }

        $institute = Institute::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (! $institute instanceof Institute || ! $user instanceof User || ! $user->belongsToInstitute($institute)) {
            return [
                'subdomain' => $subdomain,
                'institute' => $institute,
                'user' => null,
            ];
        }

        return [
            'subdomain' => $subdomain,
            'institute' => $institute,
            'user' => $user,
        ];
    }

    /**
     * Verify whether the stored OTP session belongs to the current domain/institute context.
     */
    private function matchesSessionInstitute(mixed $sessionInstituteId, ?int $currentInstituteId): bool
    {
        if ($currentInstituteId === null) {
            return $sessionInstituteId === null;
        }

        return $sessionInstituteId !== null && (int) $sessionInstituteId === $currentInstituteId;
    }

    /**
     * Return a consistent JSON or redirect validation/error response for OTP login actions.
     *
     * @param  array<string, mixed>  $flash
     * @param  array<string, mixed>  $input
     */
    private function errorResponse(
        Request $request,
        string $field,
        string $message,
        int $status,
        array $flash = [],
        array $input = [],
    ): RedirectResponse|JsonResponse {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        $redirect = redirect()->back()
            ->withErrors([$field => $message])
            ->withInput($input);

        foreach ($flash as $key => $value) {
            $redirect->with($key, $value);
        }

        return $redirect;
    }
}
