<?php
namespace Database\Factories;

use App\Models\TaskList;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskListFactory extends Factory
{
    protected $model = TaskList::class;
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'notes' => $this->faker->optional()->paragraph(),
            'completed' => $this->faker->boolean(25),
        ];
    }
}
