<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimetableEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_displays_the_registration_form(): void
    {
        $response = $this->get('/entries/create');

        $response->assertOk()
            ->assertSee('授業の新規登録')
            ->assertSee('name="day"', false)
            ->assertSee('name="period"', false)
            ->assertSee('name="title"', false)
            ->assertSee('name="room"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_entry_is_created_and_redirected_to_the_list(): void
    {
        $response = $this->post('/entries', [
            'day' => 1,
            'period' => 2,
            'title' => 'プログラミング',
            'room' => 'A101',
        ]);

        $response->assertRedirect('/entries');
        $this->assertDatabaseHas('timetable_entries', [
            'day' => 1,
            'period' => 2,
            'title' => 'プログラミング',
            'room' => 'A101',
        ]);
    }

    public function test_entry_requires_valid_day_and_period_and_rejects_duplicate_slots(): void
    {
        $this->post('/entries', [
            'day' => 1,
            'period' => 2,
            'title' => 'プログラミング',
        ])->assertRedirect('/entries');

        $this->from('/entries/create')->post('/entries', [
            'day' => 1,
            'period' => 2,
            'title' => '別の授業',
        ])->assertSessionHasErrors('period');

        $this->from('/entries/create')->post('/entries', [
            'day' => 6,
            'period' => 7,
            'title' => '範囲外の授業',
        ])->assertSessionHasErrors(['day', 'period']);

        $this->assertDatabaseCount('timetable_entries', 1);
    }
}
