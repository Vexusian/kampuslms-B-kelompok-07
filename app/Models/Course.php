<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'sks',
        'status',
        'lecturer_id',
    ];

    protected function casts(): array
    {
        return [
            'sks' => 'integer',
        ];
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Muat jumlah total tugas dan jumlah tugas yang belum dikumpulkan oleh mahasiswa tertentu.
     */
    public function scopeWithStudentAssignmentSummary(Builder $query, User $student): Builder
    {
        return $query->withCount([
            'assignments',
            'assignments as unsubmitted_assignments_count' => function ($assignmentQuery) use ($student) {
                $assignmentQuery->whereDoesntHave('submissions', function ($submissionQuery) use ($student) {
                    $submissionQuery->where('user_id', $student->id);
                });
            },
        ]);
    }

    /**
     * Penanganan cascade penghapusan berkas fisik:
     * Saat Course dihapus, database cascadeOnDelete akan menghapus record di DB,
     * sehingga event deleting() pada Material tidak otomatis terpicu di level DB.
     * Kita memicu penghapusan model dan pembersihan direktori berkas secara eksplisit.
     */
    protected static function booted(): void
    {
        static::saved(function (Course $course) {
            \Illuminate\Support\Facades\Cache::forget('dashboard.stats.admin');
            if ($course->lecturer_id) {
                \Illuminate\Support\Facades\Cache::forget("dashboard.stats.dosen.{$course->lecturer_id}");
            }
        });

        static::deleted(function (Course $course) {
            \Illuminate\Support\Facades\Cache::forget('dashboard.stats.admin');
            if ($course->lecturer_id) {
                \Illuminate\Support\Facades\Cache::forget("dashboard.stats.dosen.{$course->lecturer_id}");
            }
        });

        static::deleting(function (Course $course) {
            $course->materials()->each(function (Material $material) {
                $material->delete();
            });

            \Illuminate\Support\Facades\Storage::disk('local')->deleteDirectory('materials/' . $course->id);

            $course->assignments()->each(function (Assignment $assignment) {
                $assignment->delete();
            });
        });
    }
}
