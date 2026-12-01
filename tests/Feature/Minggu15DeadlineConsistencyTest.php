<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Minggu15DeadlineConsistencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_konsistensi_status_terlambat_antar_halaman_saat_deadline_diubah(): void
    {
        Storage::fake('local');

        $dosen = User::factory()->dosen()->create();
        $studentOnTime = User::factory()->mahasiswa()->create(['name' => 'Budi TepatWaktu']);
        $studentLate = User::factory()->mahasiswa()->create(['name' => 'Ani Terlambat']);
        $course = Course::factory()->create(['lecturer_id' => $dosen->id]);
        $course->students()->attach([$studentOnTime->id, $studentLate->id], ['enrolled_at' => now()]);

        // Buat tugas dengan deadline besok dan allow_late = true
        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $dosen->id,
            'due_at' => now()->addDay(),
            'allow_late' => true,
            'status' => 'published',
        ]);

        // Budi mengumpulkan sebelum deadline -> tercatat is_late = false
        $this->actingAs($studentOnTime)->post("/mahasiswa/assignments/{$assignment->id}/submissions", [
            'file' => UploadedFile::fake()->create('budi.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $submissionOnTime = Submission::where('user_id', $studentOnTime->id)->firstOrFail();
        $this->assertFalse($submissionOnTime->is_late);

        // Dosen memajukan deadline ke 1 jam lalu, lalu Ani mengumpulkan -> tercatat is_late = true
        $assignment->update(['due_at' => now()->subHour()]);

        $this->actingAs($studentLate)->post("/mahasiswa/assignments/{$assignment->id}/submissions", [
            'file' => UploadedFile::fake()->create('ani.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $submissionLate = Submission::where('user_id', $studentLate->id)->firstOrFail();
        $this->assertTrue($submissionLate->is_late);

        // Pastikan di seluruh halaman Budi tetap Tepat Waktu dan Ani tetap Terlambat
        $this->actingAs($dosen)
            ->get(route('dosen.submissions.show', $submissionOnTime))
            ->assertStatus(200)
            ->assertSee('Tepat Waktu')
            ->assertDontSee('Terlambat');

        $this->actingAs($dosen)
            ->get(route('dosen.submissions.show', $submissionLate))
            ->assertStatus(200)
            ->assertSee('Terlambat');

        $indexHtml = $this->actingAs($dosen)
            ->get(route('dosen.assignments.submissions.index', $assignment))
            ->assertStatus(200)
            ->getContent();
        $this->assertStringContainsString('Tepat Waktu', $indexHtml);
        $this->assertStringContainsString('Terlambat', $indexHtml);

        $gradesHtml = $this->actingAs($dosen)
            ->get(route('courses.grades', $course))
            ->assertStatus(200)
            ->getContent();
        $this->assertStringContainsString('Tepat Waktu', $gradesHtml);
        $this->assertStringContainsString('Terlambat', $gradesHtml);
    }

    public function test_halaman_penugasan_menampilkan_waktu_sekarang_dan_atribut_realtime(): void
    {
        $dosen = User::factory()->dosen()->create();
        $student = User::factory()->mahasiswa()->create();
        $course = Course::factory()->create(['lecturer_id' => $dosen->id]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $dosen->id,
            'due_at' => now()->addHours(2),
            'allow_late' => false,
            'status' => 'published',
        ]);

        // Halaman detail penugasan mahasiswa memuat waktu sekarang, badge real-time, dan guard pengumpulan
        $this->actingAs($student)
            ->get(route('mahasiswa.assignments.show', $assignment))
            ->assertStatus(200)
            ->assertSee('Waktu Sekarang')
            ->assertSee('data-server-clock', false)
            ->assertSee('data-deadline-badge', false)
            ->assertSee('data-deadline-countdown', false)
            ->assertSee('data-submission-deadline-guard', false)
            ->assertSee('Masih Terbuka');

        // Halaman daftar penugasan memuat waktu sekarang dan badge real-time
        $this->actingAs($student)
            ->get(route('mahasiswa.courses.assignments.index', $course))
            ->assertStatus(200)
            ->assertSee('Waktu Sekarang')
            ->assertSee('data-server-clock', false)
            ->assertSee('data-deadline-badge', false)
            ->assertSee('Aktif');
    }

    public function test_dosen_dapat_mengatur_opsi_allow_late_saat_buat_dan_edit_tugas(): void
    {
        $dosen = User::factory()->dosen()->create();
        $course = Course::factory()->create(['lecturer_id' => $dosen->id]);

        $this->actingAs($dosen)->post(route('dosen.courses.assignments.store', $course), [
            'title' => 'Tugas Ketat',
            'due_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'description' => 'Tidak boleh telat',
            'allow_late' => '0',
        ])->assertRedirect();

        $assignment = Assignment::where('title', 'Tugas Ketat')->firstOrFail();
        $this->assertFalse($assignment->allow_late);

        $this->actingAs($dosen)->put(route('dosen.assignments.update', $assignment), [
            'title' => 'Tugas Ketat Diperbarui',
            'due_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'description' => 'Boleh telat',
            'allow_late' => '1',
        ])->assertRedirect();

        $this->assertTrue($assignment->fresh()->allow_late);
    }

    public function test_halaman_error_kustom_404_tampil_dengan_benar(): void
    {
        $this->get('/halaman-tidak-ditemukan-uji-404')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('HTTP 404');
    }

    public function test_admin_dapat_menambah_dan_mengubah_user_dengan_role_dosen(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Dr. Dosen Baru',
            'email' => 'dosen.baru@kampuslms.test',
            'nim_nip' => '198801012020011001',
            'password' => 'password123',
            'role' => 'dosen',
        ])->assertRedirect(route('admin.users.index'));

        $createdUser = User::where('email', 'dosen.baru@kampuslms.test')->firstOrFail();
        $this->assertSame('dosen', $createdUser->role);

        $this->actingAs($admin)->put(route('admin.users.update', $createdUser), [
            'name' => 'Dr. Dosen Baru Updated',
            'email' => 'dosen.baru@kampuslms.test',
            'nim_nip' => '198801012020011001',
            'role' => 'admin',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame('admin', $createdUser->fresh()->role);
    }

    public function test_non_admin_ditolak_menambah_user(): void
    {
        $dosen = User::factory()->dosen()->create();

        $this->actingAs($dosen)->post(route('admin.users.store'), [
            'name' => 'User Ilegal',
            'email' => 'ilegal@kampuslms.test',
            'password' => 'password123',
            'role' => 'admin',
        ])->assertStatus(403);

        $this->assertDatabaseMissing('users', ['email' => 'ilegal@kampuslms.test']);
    }
}
