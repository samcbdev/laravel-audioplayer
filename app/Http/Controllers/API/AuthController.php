<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required | digits:10',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $user = User::where('phone_number', $request->phone_number)->first();

        if($user) {
            return $this->sendError('Validation Error.', ['error' =>'User Account already exists!']);
        }

        $currentDateTime = Carbon::now();
        $otpGeneratedAt = $currentDateTime->format('Y-m-d H:i:s');

        $newDateTime = $currentDateTime->addMinutes(2);
        $otpExpiredAt = $newDateTime->format('Y-m-d H:i:s');

        $input = $request->all();
        $input['country_code'] = '91';
        $input['otp'] = '123456';
        $input['otp_generated_at'] = $otpGeneratedAt;
        $input['otp_expired_at'] = $otpExpiredAt;

        try {
            $user = User::create($input);

            $success['token'] =  $user->createToken('lnaudply')->accessToken;
            $success['otp'] = '123456';
            $success['otp_generated_at'] = $otpGeneratedAt;
            $success['otp_expired_at'] = $otpExpiredAt;

            // $this->sentOtp($input['otp'], $request->phone_number);

            return $this->sendResponse($success, 'OTP Sent successfully.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }

    /**
     * Verify OTP api
     *
     * @return \Illuminate\Http\Response
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required | digits:6',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        if($request->otp == Auth::user()->otp) {
            $user = Auth::user();
            $user->is_otp_verified = 1;
            $user->save();

            return $this->sendResponse($user, 'OTP Verified.');
        } else {
            $user = Auth::user();
            $user->failed_otp_attempts = $user->failed_otp_attempts + 1;
            $user->save();
            return $this->sendError('Validation Error.', ['error' => 'Otp validation failed. Try Again']);
        }
    }

    /**
     * Set Pswd PIN api
     *
     * @return \Illuminate\Http\Response
     */
    public function setPswdPin(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pin' => 'required | digits:4',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $user = Auth::user();
        $user->password = bcrypt($request->pin);
        $user->save();

        return $this->sendResponse($user, 'Pin Updated.');
    }

    /**
     * Fill User Form api
     *
     * @return \Illuminate\Http\Response
     */
    public function fillUserForm(Request $request) //: JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required | min:3 | max:25',
            'gender' => 'required | integer'
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $user = Auth::user();
        $user->name = $request->name;
        $user->gender = $request->gender; // 1 => male, 2 => female, 3 => others
        $user->save();

        return $this->sendResponse($user, 'User Details Updated.');
    }

    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request) //: JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required | max:10',
            'pin' => 'sometimes | digits:4',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        // $user = User::where('phone_number', $request->phone_number)->first();
        if(Auth::attempt(['phone_number' => $request->phone_number, 'password' => $request->pin])){
            $user = Auth::user();
            $success['token'] =  $user->createToken('lnaudply')-> accessToken;
            $success['name'] =  $user->name;

            return $this->sendResponse($success, 'User login successfully.');
        }
        else{
            return $this->sendError('Unauthorised.', ['error'=>'Unauthorised']);
        }
    }

    /**
     * Sent OTP api
     *
     * @return \Illuminate\Http\Response
     */
    public function sentOtp($otp, $phone_number): JsonResponse
    {
        return $this->sendResponse([], 'OTP Sent.');
    }
}
