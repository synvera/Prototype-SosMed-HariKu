<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_onboarded) {
            return redirect()->route('home');
        }

        return view('onboarding.index');
    }

    public function complete(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->is_onboarded) {
            $request->validate([
                'accept_terms' => ['accepted'],
            ]);

            $user->update(['is_onboarded' => true]);
        }

        return redirect()->route('home');
    }
}
