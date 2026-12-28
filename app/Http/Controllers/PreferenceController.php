<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreferenceController extends Controller
{
    public function edit(Request $request)
    {
        $pref = DB::table('reminder_preferences')->where('user_id', $request->user()->id)->first();

        return view('preferences', ['lead' => $pref->lead_days ?? 7, 'method' => $pref->method ?? 'email']);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'lead_days' => 'required|integer|min:0|max:60',
            'method' => 'required|in:email,browser',
        ]);
        DB::table('reminder_preferences')->updateOrInsert(['user_id' => $request->user()->id], $data);

        return redirect()->route('dashboard');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => 'required|url:https|max:2000',
            'keys.p256dh' => 'required|string|max:255',
            'keys.auth' => 'required|string|max:255',
        ]);
        DB::table('push_subscriptions')->updateOrInsert(
            ['endpoint_hash' => hash('sha256', $data['endpoint'])],
            [
                'user_id' => $request->user()->id,
                'endpoint' => $data['endpoint'],
                'p256dh' => $data['keys']['p256dh'],
                'auth' => $data['keys']['auth'],
            ]
        );

        return response()->noContent();
    }
}
