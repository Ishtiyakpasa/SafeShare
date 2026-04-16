<?php

namespace App\Http\Controllers;

use App\Models\Secret;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class SecretController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'secret' => 'required|string',
            'passphrase' => 'nullable|string|min:4',
        ]);

        $token = Str::random(32);

        $isOneTime = $request->type === 'one_time';

        Secret::create([
            'token' => $token,
            'encrypted_secret' => Crypt::encryptString($request->secret),
            'expires_at' => !$isOneTime ? now()->addMinutes($request->expiry_minutes ?? 10): null,
            'is_one_time' => $isOneTime,
            'passphrase_hash' => $request->passphrase ? Hash::make($request->passphrase) : null,
        ]);

        return redirect('/secret/result/' . $token);
    }

    public function show($token)
    {
        $secret = Secret::where('token', $token)->first();

        if (!$secret) {
            return response()->view('invalid', ['reason' => 'not_found'], 404);
        }

        if ($secret->expires_at && now()->gt($secret->expires_at)) {
            $secret->delete();
            return response()->view('invalid', ['reason' => 'expired'], 410);
        }

        if ($secret->passphrase_hash) {
            return view('password', compact('token'));
        }

        return $this->reveal($secret);
    }

    public function unlock(Request $request, $token)
    {
        $secret = Secret::where('token', $token)->first();

        if (!$secret) {
            return response()->view('invalid', ['reason' => 'not_found'], 404);
        }

        if (!Hash::check($request->passphrase, $secret->passphrase_hash)) {
            return back()->with('error', 'Wrong password');
        }

        return $this->reveal($secret);
    }

    private function reveal($secret)
    {
        $decrypted = Crypt::decryptString($secret->encrypted_secret);

        if ($secret->is_one_time) {
            $secret->delete();
        } else {
            $secret->update(['viewed_at' => now()]);
        }

        return view('secret', compact('decrypted'));
    }

    public function result($token)
    {
        $link = url('/s/' . $token);

        return view('result', compact('link'));
    }
}