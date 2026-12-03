<?php

namespace App\Console\Commands;

use App\Services\Scholar\ScholarException;
use App\Services\Scholar\ScholarService;
use Illuminate\Console\Command;

class ScholarCheck extends Command
{
    protected $signature = 'scholar:check {url? : URL atau author ID Google Scholar} {--force : Lewati cache}';

    protected $description = 'Cek SERPAPI_KEY dan tarik data Google Scholar untuk verifikasi';

    public function handle(ScholarService $service): int
    {
        if (blank(config('services.serpapi.key'))) {
            $this->error('SERPAPI_KEY masih kosong di .env');
            $this->line('Daftar di https://serpapi.com/manage-api-key lalu isi:');
            $this->line('  SERPAPI_KEY=xxxx');

            return self::FAILURE;
        }

        $url = $this->argument('url') ?? 'https://scholar.google.com/citations?user=YzM0Q2sAAAAJ';

        $this->line('Kuota tersisa bulan ini: '.$service->remainingQuota());

        try {
            $profile = $service->fetch($url, force: (bool) $this->option('force'));
        } catch (ScholarException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info('OK — data berhasil diambil');
        $this->table(['Field', 'Nilai'], [
            ['Author ID', $profile->authorId],
            ['Nama', $profile->name],
            ['Afiliasi', $profile->affiliations ?? '—'],
            ['Bidang', $profile->interestsLabel() ?? '—'],
            ['Sitasi', $profile->citations ?? '—'],
            ['h-index', $profile->hIndex ?? '—'],
            ['i10-index', $profile->i10Index ?? '—'],
            ['Artikel', count($profile->articles)],
        ]);

        $this->line('Kuota tersisa setelah request: '.$service->remainingQuota());

        return self::SUCCESS;
    }
}
