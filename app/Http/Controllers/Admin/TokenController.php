<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Laravel\Sanctum\PersonalAccessToken;

class TokenController extends Controller
{
    public function revoke(PersonalAccessToken $token)
    {
        $token->delete();
        return back()->with('success', 'Token revoked.');
    }
}