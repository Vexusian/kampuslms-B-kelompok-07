<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevisionGradeValidationAndCourseTasksTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_melihat_kolom_jumlah_tugas_belum_dikumpul_di_daftar_mata_kuliah_dan_dashboard(): void
    {
        $dosen = User::factory()->dosen()->create();
        $student = User::factory()->mahasiswa()->create();

        $coursePartial = Course::factory()->create([
            'lecturer_id' => $dosen->id,
            'code' => 'IF201',
            'name' => 'Pemrograman Web',
            'status' => 'active',
        ]);
        $courseComplete = Course::factory()->create([
            'lecturer_id' => $dosen->id,
            'code' => 'IF202',
            'name' => 'Basis Data',
            'status' => 'active',
        ]);
        $courseNoTask = Course::factory()->create([
            'lecturer_id' => $dosen->id,
            'code' => 'IF203',
            'name' => 'Etika Profesi',
            'status' => 'active',
        ]);

        $student->courses()->attach([
            $coursePartial->id => ['enrolled_at' => now()],
            $courseComplete->id => ['enrolled_at' => now()],
            $courseNoTask->id => ['enrolled_at' => now()],
        ]);

        // Pemrograman Web: 3 tugas, baru dikumpul 1 -> sisa 2
        $a1 = Assignment::factory()->create(['course_id' => $coursePartial->id]);
        Assignment::factory()->count(2)->create(['course_id' => $coursePartial->id]);
        Submission::factory()->create([
            'assignment_id' => $a1->id,
            'user_id' => $student->id,
        ]);

        // Basis Data: 1 tugas, sudah dikumpul 1 -> 0 (Lengkap)
        $b1 = Assignment::factory()->create(['course_id' => $courseComplete->id]);
        Submission::factory()->create([
            'assignment_id' => $b1->id,
            'user_id' => $student->id,
        ]);

        // Halaman /courses
        $coursesResponse = $this->actingAs($student)->get(route('courses.index'));
        $coursesResponse->assertStatus(200);
        $coursesResponse->assertSee('Tugas Belum Dikumpul');
        $coursesResponse->assertSee('2 Belum Dikumpul');
        $coursesResponse->assertSee('0 (Lengkap)');
        $coursesResponse->assertSee('Belum ada tugas');

        // Halaman /dashboard
        $dashboardResponse = $this->actingAs($student)->get(route('dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Tugas Belum Dikumpul');
        $dashboardResponse->assertSee('2 Belum Dikumpul');
        $dashboardResponse->assertSee('0 (Lengkap)');
        $dashboardResponse->assertSee('Belum ada tugas');

        // Pastikan dosen tidak melihat kolom khusus mahasiswa tersebut
        $dosenResponse = $this->actingAs($dosen)->get(route('courses.index'));
        $dosenResponse->assertStatus(200);
        $dosenResponse->assertDontSee('Tugas Belum Dikumpul');
    }
}
