<?php

namespace App\Http\Controllers;

use App\Models\Household;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HouseholdController extends Controller
{
    public function show(Request $request)
    {
        $household = Household::with('members')->find($request->user()->household_id);

        return view('household', ['household' => $household]);
    }

    public function store(Request $request)
    {
        abort_if($request->user()->household_id, 403);
        $data = $request->validate(['name' => 'required|string|max:100']);

        $household = Household::create($data + ['invite_code' => Str::upper(Str::random(8))]);
        $this->assign($request, $household);

        return redirect()->route('household.show');
    }

    public function join(Request $request)
    {
        abort_if($request->user()->household_id, 403);
        $data = $request->validate(['invite_code' => 'required|string']);

        $household = Household::where('invite_code', Str::upper(trim($data['invite_code'])))->first();

        if (! $household) {
            return back()->withErrors(['invite_code' => __('No household has this code.')]);
        }
        $this->assign($request, $household);

        return redirect()->route('household.show');
    }

    private function assign(Request $request, Household $household): void
    {
        $user = $request->user();
        $user->household_id = $household->id;
        $user->save();
    }
}
