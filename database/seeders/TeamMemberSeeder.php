<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('site.management', []) as $index => $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                [
                    'designation' => $member['role'],
                    'description' => $member['bio'] ?? null,
                    'image' => $member['image'] ?? null,
                    'sort_order' => $index,
                ],
            );
        }
    }
}
