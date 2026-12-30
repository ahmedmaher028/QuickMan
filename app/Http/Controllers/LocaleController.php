<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    /**
     * Persist the selected locale for guests and authenticated users.
     */
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        $supported = array_keys(config('app.supported_locales', ['en' => 'English', 'ar' => 'العربية']));

        abort_unless(in_array($locale, $supported, true), 404);

        $request->session()->put('locale', $locale);

        if ($user = $request->user()) {
            $user->forceFill(['locale' => $locale])->save();
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return redirect()->back();
    }
}
