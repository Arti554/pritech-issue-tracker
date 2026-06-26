<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create some tags first
        $tags = Tag::factory()->count(8)->create();

        // Create projects with issues
        Project::factory()
            ->count(5)
            ->create()
            ->each(function ($project) use ($tags) {
                $issues = Issue::factory()
                    ->count(rand(3, 7))
                    ->create(['project_id' => $project->id]);

                foreach ($issues as $issue) {
                    // Attach 1-3 random tags to each issue
                    $issue->tags()->attach(
                        $tags->random(rand(1, 3))->pluck('id')->toArray()
                    );

                    // Add 0-4 comments per issue
                    Comment::factory()
                        ->count(rand(0, 4))
                        ->create(['issue_id' => $issue->id]);
                }
            });
    }
}