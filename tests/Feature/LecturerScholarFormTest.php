<?php

namespace Tests\Feature;

use App\Filament\Resources\Lecturers\Pages\CreateLecturer;
use App\Filament\Resources\Lecturers\Pages\EditLecturer;
use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LecturerScholarFormTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_create_page_renders_with_scholar_action(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateLecturer::class)
            ->assertOk()
            ->assertFormFieldExists('scholar_url');
    }

    public function test_pending_publications_are_saved_on_create(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateLecturer::class)
            ->fillForm([
                'nidn' => '0123456789',
                'nama' => 'Budi Santoso',
                'pending_publications' => [[
                    'judul' => 'Penerapan ML',
                    'penulis' => 'B Santoso',
                    'jurnal' => 'Jurnal Ilmu Komputer',
                    'tahun' => 2024,
                    'jenis' => null,
                    'doi' => null,
                    'url' => 'https://scholar.google.com/x',
                    'indeks' => 'Google Scholar',
                ]],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $lecturer = Lecturer::where('nidn', '0123456789')->firstOrFail();

        $this->assertSame(1, $lecturer->publications()->count());
        $this->assertSame('Penerapan ML', $lecturer->publications()->first()->judul);
    }

    public function test_duplicate_publications_are_not_added_twice(): void
    {
        $lecturer = Lecturer::factory()->create(['nidn' => '9999999999']);
        $lecturer->publications()->create([
            'judul' => 'Penerapan ML',
            'tahun' => 2024,
        ]);

        $added = $lecturer->syncScholarPublications([[
            'judul' => 'Penerapan ML',
            'penulis' => null,
            'jurnal' => null,
            'tahun' => 2024,
            'jenis' => null,
            'doi' => null,
            'url' => null,
            'indeks' => 'Google Scholar',
        ]]);

        $this->assertSame(0, $added);
        $this->assertSame(1, $lecturer->publications()->count());
    }

    public function test_edit_page_renders(): void
    {
        $this->actingAs($this->admin());

        $lecturer = Lecturer::factory()->create();

        Livewire::test(EditLecturer::class, ['record' => $lecturer->getRouteKey()])
            ->assertOk()
            ->assertFormFieldExists('scholar_url');
    }
}
