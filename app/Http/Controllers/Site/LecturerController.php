<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index(Request $request)
    {
        $query = Lecturer::published()
            ->withCount(['publications', 'researches']);

        $keyword = trim((string) $request->query('q'));

        if ($keyword !== '') {
            $query->where(function ($sub) use ($keyword) {
                $sub->whereLike('nama', "%{$keyword}%", caseSensitive: false)
                    ->orWhereLike('nidn', "%{$keyword}%", caseSensitive: false)
                    ->orWhereLike('bidang_keahlian', "%{$keyword}%", caseSensitive: false);
            });
        }

        if ($jabatan = $request->query('jabatan')) {
            $query->where('jabatan_fungsional', $jabatan);
        }

        if ($bidang = $request->query('bidang')) {
            $query->where('bidang_keahlian', $bidang);
        }

        match ($request->query('sort')) {
            'nama' => $query->orderBy('nama'),
            'publikasi' => $query->orderByDesc('publications_count')->orderBy('nama'),
            default => $query->orderBy('nama'),
        };

        $lecturers = $query->paginate(12)->withQueryString();

        $jabatanList = Lecturer::published()
            ->whereNotNull('jabatan_fungsional')
            ->distinct()
            ->orderBy('jabatan_fungsional')
            ->pluck('jabatan_fungsional');

        $bidangList = Lecturer::published()
            ->whereNotNull('bidang_keahlian')
            ->distinct()
            ->orderBy('bidang_keahlian')
            ->pluck('bidang_keahlian');

        return view('site.lecturers.index', compact('lecturers', 'jabatanList', 'bidangList', 'keyword'));
    }

    public function show(string $slug)
    {
        $lecturer = Lecturer::published()
            ->where('slug', $slug)
            ->with([
                'educations',
                'publications',
                'researches',
                'communityServices',
                'certifications',
                'courses',
                'awards',
            ])
            ->firstOrFail();

        $tabs = [
            'profil' => 'Profil',
            'pendidikan' => 'Pendidikan',
            'publikasi' => 'Publikasi',
            'penelitian' => 'Penelitian',
            'pengabdian' => 'Pengabdian',
            'sertifikasi' => 'Sertifikasi',
            'mata-kuliah' => 'Mata Kuliah',
            'penghargaan' => 'Penghargaan',
        ];

        $tab = (string) request()->query('tab', 'profil');

        if (! array_key_exists($tab, $tabs)) {
            $tab = 'profil';
        }

        return view('site.lecturers.show', compact('lecturer', 'tabs', 'tab'));
    }
}
