<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        if (in_array($locale, ['id', 'en'])) {
            session()->put('locale', $locale);
            session()->save();
        }
        return redirect()->back(302, [], '/');
    }
}
