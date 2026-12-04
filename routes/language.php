<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$changeLanguage = function (Request $request) {
    $data = $request->validate(['locale' => 'required|in:ar,en']);
    // Shared preference only; admin and user authentication sessions remain separate.
    return back()->withCookie(cookie('sanad_locale', $data['locale'], 60 * 24 * 365, '/'));
};
Route::post('/admin/language', $changeLanguage)->name('admin.language');
Route::post('/user/language', $changeLanguage)->name('user.language');
Route::post('/language', $changeLanguage)->name('language');
