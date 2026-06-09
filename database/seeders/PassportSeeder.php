<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\ClientRepository;

class PassportSeeder extends Seeder
{
    /**
     * Ensure a Passport personal access client exists for the "users" provider.
     *
     * migrate:fresh drops the oauth_clients table, so this keeps token issuing
     * (createToken) working after a fresh rebuild without a manual artisan command.
     */
    public function run(): void
    {
        $hasPersonalClient = DB::table('oauth_clients')
            ->where('grant_types', 'like', '%personal_access%')
            ->exists();

        if ($hasPersonalClient) {
            return;
        }

        app(ClientRepository::class)->createPersonalAccessGrantClient(
            'Personal Access Client',
            'users'
        );
    }
}
