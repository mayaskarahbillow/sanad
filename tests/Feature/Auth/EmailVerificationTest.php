<?php

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    public function test_email_verification_is_disabled(): void
    {
        $this->assertFalse(
            Features::enabled(Features::emailVerification())
        );
    }

    public function test_email_verification_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('verification.notice'));
        $this->assertFalse(Route::has('verification.verify'));
        $this->assertFalse(Route::has('verification.send'));
    }
}