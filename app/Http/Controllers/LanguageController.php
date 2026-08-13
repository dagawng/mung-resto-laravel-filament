<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(string $lang, Request $request): RedirectResponse
    {
        if (in_array($lang, ['en', 'my'], true)) {
            session(['locale' => $lang]);
        }

        return redirect()->back();
    }
}
