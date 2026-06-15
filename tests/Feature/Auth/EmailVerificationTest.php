<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * La vérification email est désactivée dans ce projet (MustVerifyEmail retiré).
     * Ces tests sont conservés mais marqués comme ignorés.
     */

    public function test_email_verification_screen_can_be_rendered(): void
    {
        $this->markTestSkipped('Vérification email désactivée dans ce projet.');
    }

    public function test_email_can_be_verified(): void
    {
        $this->markTestSkipped('Vérification email désactivée dans ce projet.');
    }

    public function test_email_is_not_verified_with_invalid_hash(): void
    {
        $this->markTestSkipped('Vérification email désactivée dans ce projet.');
    }
}
