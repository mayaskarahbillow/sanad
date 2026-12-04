<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\Admin;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $request = request();

        if ($request->is('admin/*')) {

            Config::set('fortify.guard', 'admin');
            Config::set('fortify.passwords', 'admins');
            Config::set('fortify.home', '/admin/dashboard');
            Config::set('fortify.prefix', 'admin');

            Config::set('auth.defaults.guard', 'admin');

            Config::set(
                'session.cookie',
                config('session.cookie').'_admin'
            );

            Config::set('session.path', '/admin');

            Config::set('fortify.features', array_values(
                array_diff(
                    config('fortify.features'),
                    [Features::registration()]
                )
            ));

        } else {

            Config::set('fortify.guard', 'web');
            Config::set('fortify.passwords', 'users');
            Config::set('fortify.home', '/user/dashboard');
            Config::set('fortify.prefix', 'user');

        }
    }

    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);

        Fortify::updateUserProfileInformationUsing(
            UpdateUserProfileInformation::class
        );

        Fortify::updateUserPasswordsUsing(
            UpdateUserPassword::class
        );

        Fortify::resetUserPasswordsUsing(
            ResetUserPassword::class
        );

        RateLimiter::for('login', function (Request $request) {

            $throttleKey = Str::transliterate(
                Str::lower($request->input(Fortify::username()))
                .'|'.$request->ip()
            );

            return Limit::perMinute(5)->by(
                config('fortify.guard').'|'.$throttleKey
            );
        });

        RateLimiter::for('two-factor', function (Request $request) {

            return Limit::perMinute(5)->by(
                $request->session()->getId()
            );
        });

        if (Config::get('fortify.guard') === 'admin') {

            Fortify::viewPrefix('admin.auth.');

            Fortify::authenticateUsing(function (Request $request) {

                $admin = Admin::where('email', $request->email)
                    ->where('status', 'active')
                    ->first();

                if ($admin && Hash::check(
                    $request->password,
                    $admin->password
                )) {
                    return $admin;
                }

                return null;
            });

        } else {

            Fortify::viewPrefix('auth.');

        }
    }
}