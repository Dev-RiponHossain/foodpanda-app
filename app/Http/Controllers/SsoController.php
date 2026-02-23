<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Str;

class SsoController extends Controller
{
    public function login(Request $request)
    {
        $token = $request->get('token');

        if (!$token) {
            return redirect('/login')->with('error', 'Invalid SSO request.');
        }

        // Ecommerce DB থেকে token verify করো
        $ssoToken = DB::connection('ecommerce')->table('sso_tokens')
            ->where('token', $token)
            ->where('expires_at', '>', now())
            ->first();

        if (!$ssoToken) {
            return redirect('/login')->with('error', 'SSO Token expired or invalid.');
        }

        // User খোঁজো বা তৈরি করো
        $user = User::firstOrCreate(
            ['email' => $ssoToken->email],
            [
                'name'     => $ssoToken->name,
                'password' => bcrypt(Str::random(16)),
            ]
        );

        // Login করাও
        Auth::login($user);

        // Token delete করো (one-time use)
        DB::connection('ecommerce')->table('sso_tokens')
            ->where('token', $token)
            ->delete();

        return redirect('/dashboard');
    }
}