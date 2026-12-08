<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\DataExchangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataExchangeController extends Controller
{
    public function __construct(
        protected DataExchangeService $dataExchangeService
    ) {}

    /**
     * Ekspor data mahasiswa (CSV atau XLSX).
     */
    public function exportStudents(Request $request): StreamedResponse
    {
        return $this->dataExchangeService->exportStudents(
            $request->query('format', 'csv')
        );
    }

    /**
     * Unduh template impor data mahasiswa (CSV atau XLSX).
     */
    public function studentTemplate(Request $request): StreamedResponse
    {
        return $this->dataExchangeService->studentTemplate(
            $request->query('format', 'csv')
        );
    }

    /**
     * Impor data mahasiswa dari berkas CSV atau XLSX.
     */
    public function importStudents(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:2048'],
        ], [
            'file.required' => 'Silakan pilih berkas CSV atau XLSX terlebih dahulu.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.mimes' => 'Format berkas harus berupa CSV atau XLSX.',
            'file.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $result = $this->dataExchangeService->importStudents(
            $request->file('file'),
            auth()->id()
        );

        if (isset($result['file_error'])) {
            return back()->with('error', $result['file_error']);
        }

        $message = "Impor data mahasiswa selesai. Berhasil: {$result['success']}, Gagal: {$result['error']}.";

        return back()->with($result['error'] === 0 ? 'success' : 'warning', $message);
    }

    /**
     * Ekspor rekapitulasi nilai mata kuliah (CSV atau XLSX).
     */
    public function exportGrades(Course $course, Request $request): StreamedResponse
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && ($user->role !== 'dosen' || $course->lecturer_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengekspor nilai kelas ini.');
        }

        return $this->dataExchangeService->exportGrades(
            $course,
            $request->query('format', 'csv')
        );
    }

    /**
     * Unduh template impor nilai (CSV atau XLSX).
     */
    public function gradesTemplate(Course $course, Request $request): StreamedResponse
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && ($user->role !== 'dosen' || $course->lecturer_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $this->dataExchangeService->gradesTemplate(
            $course,
            $request->query('format', 'csv')
        );
    }

    /**
     * Impor nilai mata kuliah dari berkas CSV atau XLSX.
     */
    public function importGrades(Request $request, Course $course): RedirectResponse
    {
        $user = auth()->user();
        if ($user->role !== 'dosen' || $course->lecturer_id !== $user->id) {
            abort(403, 'Hanya dosen pengampu mata kuliah ini yang berhak mengimpor nilai.');
        }

        if ($course->status === 'archived') {
            return back()->with('error', 'Mata kuliah telah diarsipkan. Pengubahan nilai dikunci.');
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:2048'],
        ], [
            'file.required' => 'Silakan pilih berkas CSV atau XLSX terlebih dahulu.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.mimes' => 'Format berkas harus berupa CSV atau XLSX.',
            'file.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $result = $this->dataExchangeService->importGrades(
            $course,
            $request->file('file'),
            $user
        );

        if (isset($result['file_error'])) {
            return back()->with('error', $result['file_error']);
        }

        $message = "Impor nilai selesai. Berhasil: {$result['success']}, Gagal: {$result['error']}.";

        return back()->with($result['error'] === 0 ? 'success' : 'warning', $message);
    }
}
