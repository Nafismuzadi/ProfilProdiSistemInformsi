<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Models\SiteSetting;

class StudyProgramController extends Controller
{
    public function __invoke()
    {
        $settings = SiteSetting::query()->pluck('value', 'key');

        $stats = [
            'dosen' => Lecturer::published()->count(),
            'guru_besar' => Lecturer::published()->where('jabatan_fungsional', 'Guru Besar')->count(),
            'bidang' => Lecturer::published()->whereNotNull('bidang_keahlian')->distinct()->count('bidang_keahlian'),
        ];

        return view('site.prodi', compact('settings', 'stats'));
    }
}
