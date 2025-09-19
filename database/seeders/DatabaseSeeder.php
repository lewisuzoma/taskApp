<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskList;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin and regular users
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create sample tasks by admin
        $tasks = Task::factory(5)->create(['created_by' => $admin->id]);

        // Each user gets a few lists under random tasks
        foreach ([$admin, $user] as $u) {
            foreach ($tasks->random(3) as $task) {
                TaskList::factory()->create([
                    'task_id' => $task->id,
                    'user_id' => $u->id,
                ]);
            }
        }
    }
}
