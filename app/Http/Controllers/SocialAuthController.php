<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToProvider($provider)
    {
        $providers = ['google', 'github'];
        
        if (!in_array($provider, $providers)) {
            return redirect('/login')->with('error', 'Provider not supported');
        }

        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback($provider)
    {
        try {
            $user = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Failed to authenticate with ' . $provider);
        }

        $authUser = $this->findOrCreateUser($user, $provider);

        Auth::login($authUser, true);

        if ($authUser->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('catalog');
    }

    protected function findOrCreateUser($socialUser, $provider)
    {
        $user = User::where('oauth_provider', $provider)
            ->where('oauth_id', $socialUser->getId())
            ->first();

        if ($user) {
            return $user;
        }

        // Check if email already exists
        $existingUser = User::where('email', $socialUser->getEmail())->first();
        
        if ($existingUser) {
            $existingUser->update([
                'oauth_provider' => $provider,
                'oauth_id' => $socialUser->getId(),
            ]);
            return $existingUser;
        }

        // Create new user
        return User::create([
            'name' => $socialUser->getName(),
            'email' => $socialUser->getEmail(),
            'oauth_provider' => $provider,
            'oauth_id' => $socialUser->getId(),
            'role' => 'user',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
