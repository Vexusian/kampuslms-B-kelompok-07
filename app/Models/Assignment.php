<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Assignment extends Model
{
    use HasFactory; // ⚠️ WAJIB ADA

    protected $fillable = [
        'course_id',
        'created_by',
        'title',
        'instructions',
        'due_at',
        'max_score',
        'allow_late',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'allow_late' => 'boolean',
        ];
    }

    /**
     * Tentukan apakah waktu server saat ini sudah melewati batas waktu pengumpulan.
     */
    public function isPastDeadline(): bool
    {
        return $this->due_at !== null && now()->greaterThan($this->due_at);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function grades(): HasManyThrough
    {
        return $this->hasManyThrough(
            Grade::class,
            Submission::class
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Penanganan cascade penghapusan berkas fisik:
     * Saat Assignment dihapus, database cascadeOnDelete akan menghapus record submissions di DB,
     * sehingga event deleting() pada model Submission tidak otomatis terpicu.
     * Kita memicu penghapusan model dan membersihkan direktori penyimpanan privat secara eksplisit.
     */
    protected static function booted(): void
    {
        static::saved(function (Assignment $assignment) {
            \Illuminate\Support\Facades\Cache::forget('dashboard.stats.admin');
            $lecturerId = $assignment->course?->lecturer_id ?? $assignment->created_by;
            if ($lecturerId) {
                \Illuminate\Support\Facades\Cache::forget("dashboard.stats.dosen.{$lecturerId}");
            }
        });

        static::deleted(function (Assignment $assignment) {
            \Illuminate\Support\Facades\Cache::forget('dashboard.stats.admin');
            $lecturerId = $assignment->course?->lecturer_id ?? $assignment->created_by;
            if ($lecturerId) {
                \Illuminate\Support\Facades\Cache::forget("dashboard.stats.dosen.{$lecturerId}");
            }
        });

        static::deleting(function (Assignment $assignment) {
            $assignment->submissions()->each(function (Submission $submission) {
                $submission->delete();
            });

            \Illuminate\Support\Facades\Storage::disk('local')->deleteDirectory('submissions/' . $assignment->id);
        });
    }
}
