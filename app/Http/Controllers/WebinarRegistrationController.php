<?php

namespace App\Http\Controllers;

use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebinarRegistrationController extends Controller
{
    public function store(Request $request, Webinar $webinar): RedirectResponse
    {
        $webinar->registrations()->firstOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        return redirect()->route('webinars.show', $webinar)->with('status', 'Pendaftaran webinar berhasil.');
    }

    public function destroy(WebinarRegistration $webinarRegistration): RedirectResponse
    {
        abort_unless($webinarRegistration->user_id === Auth::id() || Auth::user()?->role === 'admin', 403);

        $webinar = $webinarRegistration->webinar;
        $webinarRegistration->delete();

        return redirect()->route('webinars.show', $webinar)->with('status', 'Pendaftaran webinar dibatalkan.');
    }
}
