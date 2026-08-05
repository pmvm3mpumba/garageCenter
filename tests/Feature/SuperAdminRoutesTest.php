<?php

namespace Tests\Feature;

use Tests\TestCase;

class SuperAdminRoutesTest extends TestCase
{
    public function test_super_admin_pages_render(): void
    {
        $this->get('/super-admin/dashboard')->assertStatus(200);
        $this->get('/super-admin/garages')->assertStatus(200);
        $this->get('/super-admin/plans')->assertStatus(200);
        $this->get('/super-admin/deposits')->assertStatus(200);
    }
}
