<?php

namespace App\Filament\Resources\Lecturers\Tables;

use App\Models\Lecturer;
use App\Services\Scholar\ScholarException;
use App\Services\Scholar\ScholarService;
use App\Support\MediaDisk;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class LecturersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto_path')
                    ->label('Foto')
                    ->disk(MediaDisk::name())
                    ->imageSize(40)
                    ->circular()
                    ->extraImgAttributes(['class' => 'lecturer-thumb']),

                TextColumn::make('nama')
                    ->label('Nama Dosen')
                    ->formatStateUsing(fn (Lecturer $record): string => $record->nama_lengkap)
                    ->searchable(['nama', 'gelar_depan', 'gelar_belakang'])
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('nidn')
                    ->label('NIDN')
                    ->searchable()
                    ->fontFamily('mono'),

                TextColumn::make('jabatan_fungsional')
                    ->label('Jabatan')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Guru Besar' => 'warning',
                        'Lektor Kepala' => 'success',
                        'Lektor' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('bidang_keahlian')
                    ->label('Bidang Keahlian')
                    ->searchable()
                    ->toggleable()
                    ->hiddenFrom('md'),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ucfirst($state ?? '-'))
                    ->color(fn (?string $state): string => $state === 'aktif' ? 'success' : 'warning'),

                TextColumn::make('publications_count')
                    ->label('Publikasi')
                    ->counts('publications')
                    ->badge()
                    ->color('info')
                    ->hiddenFrom('md'),

                TextColumn::make('updated_at')
                    ->label('Diubah')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('jabatan_fungsional')
                    ->label('Jabatan Fungsional')
                    ->options([
                        'Asisten Ahli' => 'Asisten Ahli',
                        'Lektor' => 'Lektor',
                        'Lektor Kepala' => 'Lektor Kepala',
                        'Guru Besar' => 'Guru Besar',
                    ]),

                SelectFilter::make('bidang_keahlian')
                    ->label('Bidang Keahlian')
                    ->options(fn (): array => Lecturer::query()
                        ->whereNotNull('bidang_keahlian')
                        ->distinct()
                        ->orderBy('bidang_keahlian')
                        ->pluck('bidang_keahlian', 'bidang_keahlian')
                        ->all()),

                SelectFilter::make('status')
                    ->options([
                        'aktif' => 'Aktif',
                        'tugas belajar' => 'Tugas Belajar',
                        'pensiun' => 'Pensiun',
                        'nonaktif' => 'Nonaktif',
                    ]),

                TrashedFilter::make(),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                Action::make('lihat')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Lecturer $record): string => route('lecturers.show', $record->slug))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('syncScholar')
                        ->label('Sinkron Google Scholar')
                        ->icon('heroicon-o-arrow-path')
                        ->requiresConfirmation()
                        ->modalDescription('Maksimal 10 dosen per sinkron. Hanya publikasi baru yang ditambahkan; data lama tidak diubah.')
                        ->action(function (Collection $records): void {
                            $selected = $records->filter(fn (Lecturer $r) => filled($r->scholar_url));

                            if ($selected->count() > 10) {
                                Notification::make()
                                    ->title('Maksimal 10 dosen per sinkron')
                                    ->body('Pilih lebih sedikit. Kuota SerpAPI terbatas.')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            $service = app(ScholarService::class);
                            $ok = 0;
                            $failed = 0;

                            foreach ($selected as $lecturer) {
                                try {
                                    $profile = $service->fetch($lecturer->scholar_url);
                                    $lecturer->applyScholarProfile($profile);
                                    $lecturer->syncScholarPublications($profile->toPublicationRows());
                                    $ok++;
                                } catch (ScholarException $e) {
                                    $failed++;
                                    Log::warning('Sinkron Scholar gagal', [
                                        'lecturer_id' => $lecturer->id,
                                        'message' => $e->getMessage(),
                                    ]);
                                }
                            }

                            Notification::make()
                                ->title("Sinkron selesai: {$ok} berhasil, {$failed} gagal")
                                ->body($failed > 0 ? 'Lihat laravel.log untuk detail kegagalan.' : null)
                                ->status($failed > 0 ? 'warning' : 'success')
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('nama')
            ->paginated([10, 25, 50])
            ->stackedOnMobile()
            ->emptyStateHeading('Belum ada data dosen')
            ->emptyStateDescription('Tambahkan dosen pertama melalui tombol di atas.');
    }
}
