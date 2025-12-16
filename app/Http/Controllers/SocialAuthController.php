<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception;

class SocialAuthController extends Controller
{
    /**
     * Redirect to provider.
     * $provider: 'google' or 'facebook' etc.
     */
    public function redirectToProvider($provider)
    {
        // For Facebook you may want specific scopes:
        if ($provider === 'facebook') {
            return Socialite::driver('facebook')
                ->scopes(['email', 'public_profile'])
                ->redirect();
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle callback from provider.
     */
    public function handleProviderCallback($provider)
    {
        try {
            // If you used stateless() for Google earlier, you can decide here:
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Unable to login using ' . ucfirst($provider) . '. Please try again.');
        }

        // If provider doesn't give email (rare for Facebook if permission granted), handle carefully
        $email = $socialUser->getEmail();
        $providerId = $socialUser->getId();

        // 1) Try to find existing user by provider + provider_id
        $user = User::where('provider', $provider)
                    ->where('provider_id', $providerId)
                    ->first();

        // 2) If not found, try find by email and link account
        if (! $user && $email) {
            $user = User::where('email', $email)->first();
        }

        // 3) If user still not found, create one
        if (! $user) {
            // If your site is invite-only, stop here and show error
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User ' . Str::random(5),
                'email' => $email,
                'password' => bcrypt(Str::random(24)), // random password
                'provider' => $provider,
                'provider_id' => $providerId,
            ]);

            // Assign default role if using spatie/permission
            if (method_exists($user, 'assignRole')) {
                $user->assignRole('user');
            }
        } else {
            // If found by email but provider fields missing, fill them
            $updated = false;
            if (! $user->provider) {
                $user->provider = $provider;
                $updated = true;
            }
            if (! $user->provider_id) {
                $user->provider_id = $providerId;
                $updated = true;
            }
            if ($updated) $user->save();
        }

        // Log the user in
        Auth::login($user, true);

        // Redirect to intended location
        return redirect()->intended(route('home'));
    }
    // To link an additional provider for logged-in user
    public function redirectToProviderForLink($provider)
    {
        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function handleProviderCallbackForLink($provider)
    {
        $socialUser = Socialite::driver($provider)->stateless()->user();
        $user = auth()->user();

        // Prevent linking if provider_id already linked to another account
        $exists = User::where('provider', $provider)
                    ->where('provider_id', $socialUser->getId())
                    ->where('id', '!=', $user->id)
                    ->exists();

        if ($exists) {
            return back()->with('error', 'This social account is already linked to another user.');
        }

        $user->provider = $provider;
        $user->provider_id = $socialUser->getId();
        $user->save();

        return back()->with('success','Account linked.');
    }

}
