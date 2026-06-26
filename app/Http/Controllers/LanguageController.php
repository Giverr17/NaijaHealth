<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $lang = $request->input('language', 'en');
        session(['language' => $lang]);
        if (auth()->check()) {
            auth()->user()->update(['language_pref' => $lang]);
        }
        return back();

    }
}
