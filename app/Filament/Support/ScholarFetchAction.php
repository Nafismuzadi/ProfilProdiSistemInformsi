<?php

namespace App\Filament\Support;

use App\Services\Scholar\ScholarException;
use App\Services\Scholar\ScholarProfile;
use App\Services\Scholar\ScholarService;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\HtmlString;

class ScholarFetchAction
{
    public static function make(): Action
    {
        return Action::make('fetchScholar')
            ->label('Ambil')
            ->icon('heroicon-o-arrow-down-tray')
            ->modalHeading('Preview Data Google Scholar')
            ->modalDescription('Centang data yang ingin diterapkan. Data yang tidak dicentang tidak akan mengubah form.')
            ->modalSubmitActionLabel('Terapkan ke form')
            ->modalWidth('4xl')
            ->visible(fn (): bool => filled(config('services.serpapi.key')))
            ->schema(function (Get $get): array {
                $profile = self::resolve($get('scholar_url'));

                if ($profile === null) {
                    return [];
                }

                return [
                    Placeholder::make('scholar_identity')
                        ->hiddenLabel()
                        ->content(new HtmlString(
                            '<div class="text-sm font-semibold">'.e($profile->name).'</div>'
                            .'<div class="text-xs text-gray-500">'.e($profile->affiliations ?? '—').'</div>'
                            .'<div class="mt-1 text-xs">'.e($profile->metricsLabel()).'</div>'
                        )),

                    CheckboxList::make('profile_fields')
                        ->label('Data Profil')
                        ->options(array_filter([
                            'nama' => 'Nama: '.$profile->name,
                            'bidang_keahlian' => 'Bidang Keahlian: '.($profile->interestsLabel() ?? '—'),
                            'bio' => 'Bio: '.$profile->metricsLabel(),
                            'scholar_url' => 'URL Scholar: '.$profile->scholarUrl(),
                        ]))
                        ->default(array_keys(array_filter([
                            'nama' => filled($profile->name),
                            'bidang_keahlian' => $profile->interestsLabel() !== null,
                            'bio' => true,
                            'scholar_url' => true,
                        ])))
                        ->required(),

                    CheckboxList::make('articles')
                        ->label('Publikasi ('.count($profile->articles).' artikel ditemukan)')
                        ->options(self::articleOptions($profile))
                        ->default(array_keys(self::articleOptions($profile)))
                        ->columns(1)
                        ->visible($profile->articles !== []),
                ];
            })
            ->action(function (Get $get, Set $set, array $data) {
                $profile = self::resolve($get('scholar_url'));

                if ($profile === null) {
                    return;
                }

                $selected = $data['profile_fields'] ?? [];

                if (in_array('nama', $selected, true) && filled($profile->name)) {
                    $set('nama', $profile->name);
                }

                if (in_array('bidang_keahlian', $selected, true) && $profile->interestsLabel() !== null) {
                    $set('bidang_keahlian', $profile->interestsLabel());
                }

                if (in_array('bio', $selected, true)) {
                    $set('bio', $profile->metricsLabel());
                }

                if (in_array('scholar_url', $selected, true)) {
                    $set('scholar_url', $profile->scholarUrl());
                }

                $set('scholar_author_id', $profile->authorId);
                $set('scholar_citations', $profile->citations);
                $set('scholar_h_index', $profile->hIndex);
                $set('scholar_i10_index', $profile->i10Index);
                $set('scholar_synced_at', now());

                // CheckboxList mengembalikan key numerik sebagai int, jadi samakan tipe.
                $chosen = array_map('strval', $data['articles'] ?? []);
                $rows = array_values(array_filter(
                    $profile->toPublicationRows(),
                    fn (array $row, int $index) => in_array((string) $index, $chosen, true),
                    ARRAY_FILTER_USE_BOTH,
                ));

                $set('pending_publications', $rows);

                Notification::make()
                    ->title('Data Scholar diterapkan ke form')
                    ->body(count($rows).' publikasi akan disimpan saat form disimpan.')
                    ->success()
                    ->send();
            });
    }

    private static function resolve(?string $url): ?ScholarProfile
    {
        if (blank($url)) {
            Notification::make()
                ->title('Isi URL Google Scholar terlebih dahulu')
                ->warning()
                ->send();

            return null;
        }

        try {
            return app(ScholarService::class)->fetch($url);
        } catch (ScholarException $e) {
            Notification::make()
                ->title('Gagal mengambil data Scholar')
                ->body($e->getMessage())
                ->danger()
                ->send();

            return null;
        }
    }

    /**
     * @return array<string, string>
     */
    private static function articleOptions(ScholarProfile $profile): array
    {
        $options = [];

        foreach ($profile->toPublicationRows() as $index => $row) {
            $label = $row['judul'];

            if ($row['tahun'] !== null) {
                $label .= ' ('.$row['tahun'].')';
            }

            $options[(string) $index] = $label;
        }

        return $options;
    }
}
