<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_phase_one_seed_data_is_available(): void
    {
        Artisan::call('db:seed');
        $this->assertDatabaseHas('users', ['email' => 'admin@argopuro.com', 'role' => 'ADMIN']);
        $this->assertDatabaseHas('users', ['email' => 'user@argopuro.com', 'role' => 'USER']);
        $this->assertDatabaseHas('jalur_pendakian', ['nama_jalur' => 'Baderan – Bremi']);
        $this->assertDatabaseCount('syarat', 3);
    }
}
