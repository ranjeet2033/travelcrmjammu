<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TasksModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_tasks_tabs_filters_and_crud_work(): void
    {
        $user = User::factory()->create(['name' => 'Sneha Sharma']);
        $trip = Trip::create([
            'trip_code' => 'SEM-91001',
            'guest_name' => 'Piyush Dabi',
            'destination' => 'Kashmir',
            'status' => 'new_query',
        ]);

        // Create tasks across Today, Yesterday, Overdue, Upcoming
        $this->actingAs($user)->post(route('crm.tasks.store'), [
            'title' => 'Today Call Customer',
            'description' => 'Confirm itinerary',
            'due_at' => now()->format('Y-m-d\TH:i'),
            'priority' => 'high',
            'trip_id' => $trip->id,
        ])->assertRedirect();

        $todayTask = Task::where('title', 'Today Call Customer')->firstOrFail();

        Task::create([
            'title' => 'Overdue Followup',
            'due_at' => now()->subDays(3),
            'priority' => 'normal',
            'status' => 'pending',
        ]);

        Task::create([
            'title' => 'Upcoming Reminder',
            'due_at' => now()->addDays(2),
            'priority' => 'low',
            'status' => 'pending',
        ]);

        // Tabs & Filters (with sidebar menu)
        $this->actingAs($user)->get(route('crm.tasks.index', ['tab' => 'today']))
            ->assertOk()
            ->assertSee('aria-label="Tasks Menu"', false)
            ->assertSee('Today Call Customer')
            ->assertSee('Piyush Dabi')
            ->assertSee('SEM-91001')
            ->assertDontSee('Upcoming Reminder');

        $this->actingAs($user)->get(route('crm.tasks.index', ['tab' => 'overdue']))
            ->assertOk()
            ->assertSee('Overdue Followup');

        $this->actingAs($user)->get(route('crm.tasks.index', ['tab' => 'upcoming']))
            ->assertOk()
            ->assertSee('Upcoming Reminder');

        $this->actingAs($user)->get(route('crm.tasks.index', ['priority' => 'high']))
            ->assertOk()
            ->assertSee('Today Call Customer')
            ->assertDontSee('Upcoming Reminder');

        // Edit & Toggle completion
        $this->actingAs($user)->put(route('crm.tasks.update', $todayTask), [
            'title' => 'Today Call Updated',
            'priority' => 'normal',
            'trip_id' => $trip->id,
        ])->assertRedirect();

        $this->assertSame('Today Call Updated', $todayTask->fresh()->title);

        $this->actingAs($user)->post(route('crm.tasks.toggle', $todayTask))->assertRedirect();
        $this->assertSame('completed', $todayTask->fresh()->status);

        $this->actingAs($user)->get(route('crm.tasks.index', ['tab' => 'completed']))
            ->assertOk()
            ->assertSee('Today Call Updated');

        // Delete
        $this->actingAs($user)->delete(route('crm.tasks.destroy', $todayTask))->assertRedirect();
        $this->assertDatabaseMissing('tasks', ['id' => $todayTask->id]);
    }
}
