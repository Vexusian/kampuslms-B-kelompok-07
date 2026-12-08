@php
    $unsubmittedCount = (int) ($course->unsubmitted_assignments_count ?? 0);
    $totalAssignmentsCount = (int) ($course->assignments_count ?? 0);
@endphp

<td style="text-align: center;">
    <a href="{{ route('mahasiswa.courses.assignments.index', $course->id) }}"
       title="Lihat daftar tugas mata kuliah ini"
       style="text-decoration: none;">
        @if ($unsubmittedCount > 0)
            <span style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #fee2e2; color: #991b1b;">
                <i class="fas fa-clock"></i> {{ $unsubmittedCount }} Belum Dikumpul
            </span>
        @elseif ($totalAssignmentsCount === 0)
            <span style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #f1f5f9; color: #64748b;">
                Belum ada tugas
            </span>
        @else
            <span style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #d1fae5; color: #065f46;">
                <i class="fas fa-check-circle"></i> 0 (Lengkap)
            </span>
        @endif
    </a>
</td>
