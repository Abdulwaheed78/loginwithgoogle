<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Support\Facades\Log;
use MongoDB\BSON\ObjectId;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            Log::info('Google login started.');

            $googleUser = Socialite::driver('google')
                ->scopes(['openid', 'profile', 'email'])
                ->with(['access_type' => 'offline', 'prompt' => 'consent'])
                ->user();

            Log::info('Google user data: ', [
                'id' => $googleUser->getId(),
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'token' => $googleUser->token,
                'refreshToken' => $googleUser->refreshToken,
                'expiresIn' => $googleUser->expiresIn
            ]);

            $userModel = new User();

            $existingUser = $userModel->findOne(['email' => $googleUser->getEmail()]);
            Log::info('Existing user found: ', ['user' => $existingUser]);

            if ($existingUser) {
                Log::info('Updating existing user...');
                $updateResult = $userModel->update(
                    ['_id' => new ObjectId($existingUser['_id'])],
                    [
                        'name' => $googleUser->getName(),
                        'google_id' => $googleUser->getId(),
                        'google_token' => $googleUser->token,
                        'google_refresh_token' => $googleUser->refreshToken,
                        'token_expires_at' => now()->addSeconds($googleUser->expiresIn),
                    ]
                );
                Log::info('Update result: ', ['matched' => $updateResult->getMatchedCount(), 'modified' => $updateResult->getModifiedCount()]);

                $user = $userModel->findOne(['email' => $googleUser->getEmail()]);
                Log::info('User after update: ', ['user' => $user]);
            } else {
                Log::info('Creating new user...');
                $insertResult = $userModel->create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(uniqid()),
                    'google_id' => $googleUser->getId(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'token_expires_at' => now()->addSeconds($googleUser->expiresIn),
                ]);
                Log::info('Insert result: ', ['insertedId' => $insertResult->getInsertedId()]);

                $user = $userModel->findOne(['_id' => $insertResult->getInsertedId()]);
                Log::info('User after insert: ', ['user' => $user]);
            }

            // Store user in session for now
            session(['user' => $user]);

            return redirect()->intended('/dashboard');
        } catch (\Exception $e) {
            Log::error('Google login error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect('/login')->withErrors('Unable to login using Google. Try again.');
        }
    }

    public function logout(Request $request)
    {
        $request->session()->forget('user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
