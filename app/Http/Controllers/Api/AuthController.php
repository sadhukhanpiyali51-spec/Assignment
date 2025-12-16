<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\LoginRequest;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $user = User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
        ]);
        if (method_exists($user,'assignRole')) $user->assignRole('user');
        $token = $user->createToken('mobile-token')->plainTextToken;
        return response()->json(['user'=>new \App\Http\Resources\UserResource($user),'token'=>$token],201);
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email',$data['email'])->first();
        if (!$user || !Hash::check($data['password'],$user)) {
            return response()->json(['message'=>'Invalid credentials'],422);
        }
        $token = $user->createToken('mobile-token')->plainTextToken;
        return response()->json(['user'=>new \App\Http\Resources\UserResource($user),'token'=>$token]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'Logged out']);
    }

    public function socialLogin(Request $request, $provider)
    {
        $request->validate(['provider_token'=>'required|string','email'=>'nullable|email']);
        try {
            $socialUser = \Laravel\Socialite\Facades\Socialite::driver($provider)->stateless()->userFromToken($request->provider_token);
        } catch (\Throwable $e) {
            return response()->json(['message'=>'Invalid provider token'],422);
        }
        $email = $socialUser->getEmail() ?? $request->email;
        if (!$email) return response()->json(['message'=>'Email required'],422);
        $user = User::firstOrCreate(['email'=>$email],['name'=>$socialUser->getName() ?? 'SocialUser','password'=>Hash::make(uniqid())]);
        if (method_exists($user,'assignRole') && !$user->hasAnyRole(['admin','user'])) $user->assignRole('user');
        $token = $user->createToken('mobile-token')->plainTextToken;
        return response()->json(['user'=>new \App\Http\Resources\UserResource($user),'token'=>$token]);
    }
}
