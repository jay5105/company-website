<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\BlogSeeder;

class SeedBlogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:blogs {--count=25 : Number of blog posts to create}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the database with sample blog posts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Seeding blog posts...');

        $seeder = new BlogSeeder();
        $seeder->run();

        $this->info('Blog posts seeded successfully!');
        
        return Command::SUCCESS;
    }
} 