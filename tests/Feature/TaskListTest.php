<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use App\Models\TaskList;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskListTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_crud_their_lists()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create();

        $token = $user->createToken('test')->plainTextToken;

        // create
        $create = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/lists', [
                'task_id' => $task->id,
                'title' => 'My list',
                'notes' => 'notes'
            ]);
        $create->assertStatus(201)->assertJsonPath('data.title','My list');

        $listId = $create->json('data.id');

        // update
        $update = $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson("/api/lists/{$listId}", [
                'title'=>'Updated title',
                'completed'=>true
            ]);
        $update->assertStatus(200)->assertJsonPath('data.title','Updated title');

        // delete
        $del = $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson("/api/lists/{$listId}");
        $del->assertStatus(200)->assertJson(['message'=>'List deleted']);
    }

    public function test_user_cannot_modify_other_users_list()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $task = Task::factory()->create();
        $list = TaskList::factory()->create(['user_id'=>$user1->id, 'task_id'=>$task->id]);

        $token = $user2->createToken('t')->plainTextToken;
        $response = $this->withHeader('Authorization','Bearer '.$token)
            ->putJson("/api/lists/{$list->id}", ['title'=>'hack']);
        $response->assertStatus(403);
    }
}
