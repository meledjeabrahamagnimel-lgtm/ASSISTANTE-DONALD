<?php

namespace Modules\Core\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Core\Models\AuditLog;
use Tests\TestCase;

class SondesTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_chemins_classiques_n_existent_pas(): void
    {
        foreach (['/admin', '/api/v1/users', '/wp-admin', '/.env', '/phpmyadmin', '/config.php'] as $chemin) {
            $this->get($chemin)->assertNotFound();
        }
    }

    public function test_une_ip_qui_sonde_trop_est_bloquee(): void
    {
        config(['core.sondes.seuil' => 3]);

        foreach (['/admin', '/.env', '/wp-login.php'] as $chemin) {
            $this->get($chemin)->assertNotFound();
        }

        $this->get(route('login'))->assertForbidden();
        $this->assertTrue(AuditLog::query()->where('action', 'securite.ip_bloquee')->exists());
    }

    public function test_les_pages_normales_restent_accessibles(): void
    {
        $this->get(route('login'))->assertOk();
    }
}
