<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Provides fast pre-authentication for k6 load tests.
 * Only active in local/staging environments.
 */
class LoadTestController extends Controller
{
    public function session(Request $request, int $userId)
    {
        abort_unless(
            app()->environment(['local', 'staging']) &&
            hash_equals(
                (string) config('app.loadtest_secret', ''),
                (string) $request->header('X-LoadTest-Secret', '')
            ),
            403
        );

        $email = 'loadtest' . str_pad($userId, 3, '0', STR_PAD_LEFT) . '@staging.test';
        $user = User::where('email', $email)->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'user_id'    => $user->id,
            'csrf_token' => $request->session()->token(),
        ]);
        // Laravel automatically sends Set-Cookie for the session
    }
}
