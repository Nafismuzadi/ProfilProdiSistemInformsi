<?php

namespace Tests\Feature;

use App\Filament\Resources\Lecturers\Pages\CreateLecturer;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ScholarModalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.serpapi.key', 'test-key');
        config()->set('services.serpapi.monthly_limit', 100);
        Cache::flush();

        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
    }

    private function payload(): array
    {
        return [
            'author' => [
                'name' => 'Budi Santoso',
                'affiliations' => 'Universitas Contoh',
                'interests' => [['title' => 'Machine Learning']],
            ],
            'cited_by' => [
                'table' => [[
                    'citations' => ['all' => 1234],
                    'h_index' => ['all' => 12],
                    'i10_index' => ['all' => 18],
                ]],
            ],
            'articles' => [
                [
                    'title' => 'Artikel Pertama',
                    'authors' => 'B Santoso',
                    'publication' => 'Jurnal A 1 (1), 1-10, 2024',
                    'year' => '2024',
                    'link' => 'https://scholar.google.com/a',
                ],
                [
                    'title' => 'Artikel Kedua',
                    'authors' => 'B Santoso',
                    'publication' => 'Jurnal B 2 (2), 11-20, 2023',
                    'year' => '2023',
                    'link' => 'https://scholar.google.com/b',
                ],
            ],
        ];
    }

    public function test_modal_opens_and_fills_form(): void
    {
        Http::fake(['serpapi.com/*' => Http::response($this->payload())]);

        $component = Livewire::test(CreateLecturer::class)
            ->fillForm(['scholar_url' => 'https://scholar.google.com/citations?user=ABC123'])
            ->mountAction(TestAction::make('fetchScholar')->schemaComponent('scholar_url'))
            ->assertActionMounted(TestAction::make('fetchScholar')->schemaComponent('scholar_url'));

        $component->fillForm([
            'profile_fields' => ['nama', 'bidang_keahlian', 'bio', 'scholar_url'],
            'articles' => ['0', '1'],
        ])->callMountedAction()->assertHasNoActionErrors();

        $state = $component->get('data');

        $this->assertSame('Budi Santoso', $state['nama']);
        $this->assertSame('Machine Learning', $state['bidang_keahlian']);
        $this->assertSame(1234, $state['scholar_citations']);
        $this->assertSame(12, $state['scholar_h_index']);
        $this->assertSame(18, $state['scholar_i10_index']);
        $this->assertSame('ABC123', $state['scholar_author_id']);
        $this->assertCount(2, $state['pending_publications']);
    }

    public function test_unchecked_fields_are_not_applied(): void
    {
        Http::fake(['serpapi.com/*' => Http::response($this->payload())]);

        $component = Livewire::test(CreateLecturer::class)
            ->fillForm([
                'scholar_url' => 'https://scholar.google.com/citations?user=ABC123',
                'nama' => 'Nama Manual',
            ])
            ->mountAction(TestAction::make('fetchScholar')->schemaComponent('scholar_url'));

        $component->fillForm([
            'profile_fields' => ['bio'],
            'articles' => [],
        ])->callMountedAction();

        $state = $component->get('data');

        $this->assertSame('Nama Manual', $state['nama']);
        $this->assertSame([], $state['pending_publications']);
    }

    public function test_action_hidden_without_api_key(): void
    {
        config()->set('services.serpapi.key', null);

        Livewire::test(CreateLecturer::class)
            ->assertActionHidden(TestAction::make('fetchScholar')->schemaComponent('scholar_url'));
    }
}
