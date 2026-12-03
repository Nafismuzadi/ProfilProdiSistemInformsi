<?php

namespace Tests\Feature;

use App\Models\Lecturer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LecturerProfileScholarTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_shows_scholar_metrics(): void
    {
        $lecturer = Lecturer::factory()->create([
            'is_published' => true,
            'scholar_citations' => 1234,
            'scholar_h_index' => 12,
            'scholar_i10_index' => 18,
            'scholar_synced_at' => now(),
        ]);

        $this->get(route('lecturers.show', ['slug' => $lecturer->slug, 'tab' => 'profil']))
            ->assertOk()
            ->assertSee('1.234')
            ->assertSee('h-index')
            ->assertSee('i10-index');
    }

    public function test_profile_page_hides_metrics_when_absent(): void
    {
        $lecturer = Lecturer::factory()->create([
            'is_published' => true,
            'scholar_citations' => null,
            'scholar_h_index' => null,
        ]);

        $this->get(route('lecturers.show', ['slug' => $lecturer->slug, 'tab' => 'profil']))
            ->assertOk()
            ->assertDontSee('i10-index');
    }
}
