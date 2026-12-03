<?php

namespace App\Models;

use App\Support\MediaDisk;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Lecturer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nidn',
        'nip',
        'nama',
        'gelar_depan',
        'gelar_belakang',
        'slug',
        'foto_path',
        'cv_path',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'email_kampus',
        'email_pribadi',
        'no_hp',
        'alamat',
        'jabatan_fungsional',
        'pangkat_golongan',
        'pendidikan_terakhir',
        'bidang_keahlian',
        'status',
        'tanggal_bergabung',
        'bio',
        'scholar_url',
        'scholar_author_id',
        'scholar_citations',
        'scholar_h_index',
        'scholar_i10_index',
        'scholar_synced_at',
        'scopus_id',
        'orcid_id',
        'sinta_id',
        'linkedin_url',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_bergabung' => 'date',
            'scholar_synced_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Lecturer $lecturer) {
            if (blank($lecturer->slug)) {
                $lecturer->slug = static::uniqueSlug($lecturer->nama);
            }
        });

        static::updating(function (Lecturer $lecturer) {
            if ($lecturer->isDirty('nama') && ! $lecturer->isDirty('slug')) {
                $lecturer->slug = static::uniqueSlug($lecturer->nama, $lecturer->id);
            }
        });
    }

    public static function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'dosen';
        $slug = $base;
        $counter = 2;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    public function getNamaLengkapAttribute(): string
    {
        $nama = trim(($this->gelar_depan ? $this->gelar_depan.' ' : '').$this->nama);

        return $this->gelar_belakang ? $nama.', '.$this->gelar_belakang : $nama;
    }

    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->nama)) ?: [];
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials ?: 'DS';
    }

    public function fotoUrl(): ?string
    {
        if (blank($this->foto_path)) {
            return null;
        }

        return Str::startsWith($this->foto_path, ['http://', 'https://'])
            ? $this->foto_path
            : Storage::disk(MediaDisk::name())->url($this->foto_path);
    }

    public function cvUrl(): ?string
    {
        if (blank($this->cv_path)) {
            return null;
        }

        return Str::startsWith($this->cv_path, ['http://', 'https://'])
            ? $this->cv_path
            : Storage::disk(MediaDisk::name())->url($this->cv_path);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->orderByDesc('tahun_selesai')->orderBy('sort_order');
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class)->orderByDesc('tahun');
    }

    public function researches(): HasMany
    {
        return $this->hasMany(Research::class)->orderByDesc('tahun');
    }

    public function communityServices(): HasMany
    {
        return $this->hasMany(CommunityService::class)->orderByDesc('tahun');
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class)->orderByDesc('tahun');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->orderBy('nama');
    }

    public function awards(): HasMany
    {
        return $this->hasMany(Award::class)->orderByDesc('tahun');
    }

    /**
     * Terapkan profil Scholar ke kolom dosen. Hanya field yang aman ditimpa.
     */
    public function applyScholarProfile(\App\Services\Scholar\ScholarProfile $profile): void
    {
        $this->forceFill([
            'scholar_author_id' => $profile->authorId,
            'scholar_citations' => $profile->citations,
            'scholar_h_index' => $profile->hIndex,
            'scholar_i10_index' => $profile->i10Index,
            'scholar_synced_at' => now(),
        ])->save();
    }

    /**
     * Tambah publikasi baru dari Scholar. Dedupe by judul+tahun.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @return int jumlah baris yang benar-benar ditambahkan
     */
    public function syncScholarPublications(array $rows): int
    {
        if ($rows === []) {
            return 0;
        }

        $existing = $this->publications()
            ->get(['judul', 'tahun'])
            ->map(fn (Publication $p) => mb_strtolower($p->judul).'|'.$p->tahun)
            ->all();

        $insert = [];

        foreach ($rows as $row) {
            $key = mb_strtolower((string) $row['judul']).'|'.($row['tahun'] ?? '');

            if (in_array($key, $existing, true)) {
                continue;
            }

            $existing[] = $key;
            $insert[] = $row;
        }

        if ($insert !== []) {
            $this->publications()->createMany($insert);
        }

        return count($insert);
    }
}
