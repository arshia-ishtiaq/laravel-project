<?php

namespace Database\Seeders;

use App\Models\Desk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $supervisor = User::create([
            'name'     => 'Supervisor',
            'email'    => 'supervisor@stoneacre.test',
            'password' => Hash::make('password'),
            'role'     => 'supervisor',
        ]);

        $desks = [
            'Sales'     => 'sales.agent@stoneacre.test',
            'Service'   => 'service.agent@stoneacre.test',
            'Bodyshop'  => 'bodyshop.agent@stoneacre.test',
        ];

        foreach ($desks as $deskName => $agentEmail) {
            $desk = Desk::create(['name' => $deskName]);

            $agent = User::create([
                'name'     => $deskName . ' Agent',
                'email'    => $agentEmail,
                'password' => Hash::make('password'),
                'role'     => 'agent',
            ]);

            $desk->users()->attach($agent->id);
        }
    }
}
