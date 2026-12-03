<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CommunityService;
use App\Models\Lecturer;
use App\Models\Publication;
use App\Models\Research;

class HomeController extends Controller
{
    public function __invoke()
    {
        $publishedLecturer = fn ($query) => $query->where('is_published', true);

        $stats = [
            'dosen' => Lecturer::published()->count(),
            'guru_besar' => Lecturer::published()->where('jabatan_fungsional', 'Guru Besar')->count(),
            'publikasi' => Publication::whereHas('lecturer', $publishedLecturer)->count(),
            'penelitian' => Research::whereHas('lecturer', $publishedLecturer)->count(),
        ];

        $publikasi = Publication::with('lecturer')
            ->whereHas('lecturer', $publishedLecturer)
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $penelitian = Research::with('lecturer')
            ->whereHas('lecturer', $publishedLecturer)
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $pengabdian = CommunityService::with('lecturer')
            ->whereHas('lecturer', $publishedLecturer)
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $bidang = Lecturer::published()
            ->whereNotNull('bidang_keahlian')
            ->where('bidang_keahlian', '!=', '')
            ->distinct()
            ->orderBy('bidang_keahlian')
            ->pluck('bidang_keahlian');

        $years = range(now()->year - 5, now()->year);

        $series = [
            'dosen' => collect($years)->map(fn (int $year): int => Lecturer::published()
                ->whereYear('tanggal_bergabung', '<=', $year)->count())->all(),
            'guru_besar' => collect($years)->map(fn (int $year): int => Lecturer::published()
                ->where('jabatan_fungsional', 'Guru Besar')
                ->whereYear('tanggal_bergabung', '<=', $year)->count())->all(),
            'publikasi' => collect($years)->map(fn (int $year): int => Publication::whereHas('lecturer', $publishedLecturer)
                ->where('tahun', $year)->count())->all(),
            'penelitian' => collect($years)->map(fn (int $year): int => Research::whereHas('lecturer', $publishedLecturer)
                ->where('tahun', $year)->count())->all(),
        ];

        return view('site.home', compact('stats', 'series', 'years', 'publikasi', 'penelitian', 'pengabdian', 'bidang'));
    }
}
