<x-layout title="{{ $assignment->title }} - KampusLMS">
    @php
        $user = auth()->user();
        $rolePrefix = ($user && $user->role === 'mahasiswa') ? 'mahasiswa' : 'dosen';
        $isPast = $assignment->isPastDeadline();
        $tzShortLabel = match (config('app.timezone', 'Asia/Jakarta')) {
            'Asia/Jakarta', 'Asia/Pontianak' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => now()->format('T'),
        };

        $mySubmission = null;
        if ($user && $user->role === 'mahasiswa') {
            $mySubmission = $assignment->submissions->firstWhere('user_id', $user->id);
        }
    @endphp

    <div class="mb-4 flex gap-2">
        <a href="{{ route($rolePrefix . '.courses.assignments.index', $assignment->course_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Daftar Tugas
        </a>
        <a href="{{ route('courses.show', $assignment->course_id) }}" class="btn btn-secondary" style="background: #94a3b8;">
            <i class="fas fa-book"></i> Mata Kuliah
        </a>
    </div>

    <h1>{{ $assignment->title }}</h1>

    <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 1.5rem;">
        <table style="border: none; margin-top: 0;">
            <tr>
                <td style="padding: 0.4rem 1rem 0.4rem 0; font-weight: 600; width: 180px; border: none; color: #64748b;">Mata Kuliah</td>
                <td style="padding: 0.4rem; border: none; font-weight: 600; color: #0f172a;">
                    {{ $assignment->course->code }} - {{ $assignment->course->name }}
                </td>
            </tr>
            <tr>
                <td style="padding: 0.4rem 1rem 0.4rem 0; font-weight: 600; border: none; color: #64748b;">Dosen Pengampu</td>
                <td style="padding: 0.4rem; border: none;">
                    {{ $assignment->course->lecturer->name ?? 'Belum ditentukan' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 0.4rem 1rem 0.4rem 0; font-weight: 600; border: none; color: #64748b;">Batas Waktu (Deadline)</td>
                <td style="padding: 0.4rem; border: none;">
                    <i class="far fa-clock"></i> {{ $assignment->due_at ? $assignment->due_at->format('d M Y, H:i') . ' ' . $tzShortLabel : 'Tidak ditentukan' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 0.4rem 1rem 0.4rem 0; font-weight: 600; border: none; color: #64748b;">Waktu Sekarang</td>
                <td style="padding: 0.4rem; border: none; color: #0f172a; font-weight: 600;">
                    <i class="fas fa-clock" style="color: #2563eb;"></i>
                    <span data-server-clock>{{ now()->format('d M Y, H:i:s') }} {{ $tzShortLabel }}</span>
                </td>
            </tr>
            <tr>
                <td style="padding: 0.4rem 1rem 0.4rem 0; font-weight: 600; border: none; color: #64748b;">Status Tenggat</td>
                <td style="padding: 0.4rem; border: none;">
                    <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                        <span data-deadline-badge
                              @if($assignment->due_at) data-due-ms="{{ $assignment->due_at->getTimestampMs() }}" @endif
                              data-active-text="Masih Terbuka"
                              data-expired-text="Waktu Pengumpulan Telah Berakhir"
                              style="padding: 0.25rem 0.6rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600; background: {{ $isPast ? '#fee2e2' : '#d1fae5' }}; color: {{ $isPast ? '#991b1b' : '#065f46' }};">
                            {{ $isPast ? 'Waktu Pengumpulan Telah Berakhir' : 'Masih Terbuka' }}
                        </span>
                        @if ($assignment->due_at)
                            <span data-deadline-countdown
                                  data-due-ms="{{ $assignment->due_at->getTimestampMs() }}"
                                  style="font-size: 0.825rem; font-weight: 600; color: {{ $isPast ? '#991b1b' : '#065f46' }};">
                            </span>
                        @endif
                    </div>
                    <div style="font-size: 0.78rem; color: #64748b; margin-top: 0.3rem;">
                        {{ $assignment->allow_late ? 'Pengumpulan terlambat masih diizinkan (ditandai Terlambat).' : 'Pengumpulan otomatis ditutup saat batas waktu berakhir.' }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Instruksi Tugas --}}
    <div style="background: #ffffff; padding: 2rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 2rem; line-height: 1.8;">
        <h3 style="font-size: 1.1rem; color: #0f172a; margin-bottom: 1rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
            <i class="fas fa-file-alt" style="color: #2563eb; margin-right: 0.4rem;"></i> Instruksi & Petunjuk Tugas
        </h3>

        @php
            $instructions = $assignment->instructions ?? $assignment->description;
        @endphp

        @if (!empty($instructions))
            <div style="white-space: pre-wrap; color: #334155; font-size: 1rem;">{!! nl2br(e($instructions)) !!}</div>
        @else
            <p style="color: #94a3b8; font-style: italic;">Tidak ada petunjuk tertulis untuk tugas ini.</p>
        @endif
    </div>

    {{-- Section Dosen: Ringkasan Pengumpulan --}}
    @can('viewAny', [App\Models\Submission::class, $assignment])
        <div style="background: #f1f5f9; padding: 1.5rem; border-radius: 8px; border: 1px solid #cbd5e1; margin-bottom: 1.5rem;">
            <div class="flex flex-between" style="flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="font-size: 1.05rem; color: #0f172a; margin-bottom: 0.25rem;">
                        <i class="fas fa-users" style="color: #2563eb; margin-right: 0.4rem;"></i> Pengumpulan Mahasiswa
                    </h3>
                    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
                        Total <strong>{{ $assignment->submissions->count() }}</strong> berkas tugas telah dikumpulkan.
                    </p>
                </div>
                <a href="{{ route('dosen.assignments.submissions.index', $assignment->id) }}" class="btn btn-primary">
                    <i class="fas fa-list-check"></i> Kelola & Nilai Berkas Masuk
                </a>
            </div>
        </div>

        <div class="flex gap-2 mb-6">
            @can('update', $assignment)
                <a href="{{ route('dosen.assignments.edit', $assignment->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Tugas
                </a>
            @endcan
            @can('delete', $assignment)
                <form action="{{ route('dosen.assignments.destroy', $assignment->id) }}" method="POST" 
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus Tugas
                    </button>
                </form>
            @endcan
        </div>
    @endcan

    {{-- Section Mahasiswa: Pengumpulan Tugas Sendiri --}}
    @if ($user && $user->role === 'mahasiswa' && $assignment->course->students->contains('id', $user->id))
        <div style="background: #f8fafc; padding: 1.75rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-top: 1.5rem;">
            <h3 style="font-size: 1.15rem; color: #0f172a; margin-bottom: 1rem;">
                <i class="fas fa-cloud-upload-alt" style="color: #2563eb; margin-right: 0.4rem;"></i> Status Pengumpulan Tugas Anda
            </h3>

            @if ($mySubmission)
                <div style="background: #ffffff; padding: 1.25rem; border-radius: 6px; border: 1px solid #e2e8f0; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; flex-wrap: wrap; gap: 0.5rem;">
                        <span style="font-size: 0.85rem; font-weight: 600; color: #065f46; background: #d1fae5; padding: 0.25rem 0.6rem; border-radius: 12px;">
                            <i class="fas fa-check-circle"></i> Sudah Mengumpulkan (Final)
                        </span>
                        <span style="color: #64748b; font-size: 0.85rem;">
                            Dikirim pada: {{ $mySubmission->submitted_at ? $mySubmission->submitted_at->format('d M Y, H:i') : '-' }}
                            @if ($mySubmission->is_late)
                                <span style="margin-left: 0.4rem; padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: #fee2e2; color: #991b1b;">
                                    Terlambat
                                </span>
                            @endif
                        </span>
                    </div>

                    @if ($mySubmission->file_path)
                        <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; background: #f8fafc; border-radius: 6px; border: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                            <div style="display: flex; align-items: center; gap: 0.6rem;">
                                <i class="fas {{ $mySubmission->file_icon }}" style="color: #2563eb; font-size: 1.3rem;"></i>
                                <div>
                                    <div style="font-size: 0.9rem; font-weight: 600; color: #334155;">{{ $mySubmission->original_filename ?? basename($mySubmission->file_path) }}</div>
                                    <div style="font-size: 0.78rem; color: #64748b;">Ukuran: {{ $mySubmission->formatted_file_size }}</div>
                                </div>
                            </div>
                            <a href="{{ route('submissions.download', $mySubmission) }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.85rem;">
                                <i class="fas fa-download"></i> Unduh Berkas
                            </a>
                        </div>
                    @endif

                    @if ($mySubmission->content)
                        <p style="font-weight: 600; color: #334155; margin-bottom: 0.25rem; font-size: 0.9rem;">Catatan Pengantar:</p>
                        <div style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 4px; border: 1px solid #e2e8f0; font-size: 0.9rem; white-space: pre-wrap;">{{ $mySubmission->content }}</div>
                    @endif

                    @if ($mySubmission->grade)
                        <div style="margin-top: 1rem; padding: 1rem; background: #ecfdf5; border-radius: 6px; border: 1px solid #a7f3d0;">
                            <strong style="color: #065f46; font-size: 1rem;">Nilai: {{ $mySubmission->grade->score }} / 100</strong>
                            @if ($mySubmission->grade->feedback)
                                <p style="color: #065f46; margin-top: 0.25rem; font-size: 0.9rem;">
                                    Catatan Dosen: {{ $mySubmission->grade->feedback }}
                                </p>
                            @endif
                        </div>
                    @else
                        <p style="margin-top: 0.75rem; font-size: 0.85rem; color: #64748b; font-style: italic;">
                            <i class="fas fa-hourglass-half"></i> Tugas sedang menunggu penilaian dari dosen pengampu.
                        </p>
                    @endif
                </div>
            @else
                <div data-submission-deadline-guard
                     @if($assignment->due_at) data-due-ms="{{ $assignment->due_at->getTimestampMs() }}" @endif
                     data-allow-late="{{ $assignment->allow_late ? '1' : '0' }}">
                    <div data-submission-closed-box
                         style="display: {{ ($isPast && !$assignment->allow_late) ? 'block' : 'none' }}; padding: 1.25rem; background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; color: #991b1b;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.4rem;"></i>
                        Batas waktu pengumpulan tugas telah berakhir dan pengumpulan terlambat tidak diizinkan.
                    </div>

                    <div data-submission-form-box
                         style="display: {{ ($isPast && !$assignment->allow_late) ? 'none' : 'block' }}; background: #ffffff; padding: 1.5rem; border-radius: 6px; border: 1px solid #e2e8f0;">
                        <h4 style="font-size: 1rem; color: #0f172a; margin-bottom: 1rem;">
                            <i class="fas fa-upload" style="color: #2563eb; margin-right: 0.3rem;"></i>
                            Unggah Berkas Tugas
                        </h4>

                        <div data-submission-late-warning
                             style="display: {{ ($isPast && $assignment->allow_late) ? 'block' : 'none' }}; margin-bottom: 1rem; padding: 0.75rem 1rem; background: #fef3c7; border: 1px solid #fde68a; border-radius: 6px; color: #92400e; font-size: 0.85rem;">
                            <i class="fas fa-clock"></i> Tenggat waktu telah lewat. Pengumpulan Anda saat ini akan dicatat sebagai <strong>Terlambat</strong>.
                        </div>

                        <form action="{{ route('mahasiswa.assignments.submissions.store', $assignment->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="form-group mb-3">
                                <label for="file" style="font-weight: 600; color: #334155; margin-bottom: 0.35rem; display: block;">
                                    Pilih Berkas Tugas (PDF, DOC, DOCX - Maks. 5 MB) <span style="color: #ef4444;">*</span>
                                </label>
                                <input type="file" id="file" name="file" class="form-control" accept=".pdf,.doc,.docx" required>
                                @error('file')
                                    <div class="text-error" style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="content" style="font-weight: 600; color: #334155; margin-bottom: 0.35rem; display: block;">
                                    Catatan Tambahan (Opsional)
                                </label>
                                <textarea id="content" name="content" rows="3" class="form-control" placeholder="Tuliskan catatan atau keterangan singkat untuk dosen jika ada...">{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="text-error" style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-paper-plane"></i> Kirim Tugas Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <x-realtime-deadline-script />
</x-layout>
