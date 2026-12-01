@php
    $tzName = config('app.timezone', 'Asia/Jakarta');
    $tzShortLabel = match ($tzName) {
        'Asia/Jakarta', 'Asia/Pontianak' => 'WIB',
        'Asia/Makassar' => 'WITA',
        'Asia/Jayapura' => 'WIT',
        default => now()->format('T'),
    };
@endphp

<script>
(function () {
    if (window.__kampusLmsDeadlineTickerInitialized) {
        return;
    }
    window.__kampusLmsDeadlineTickerInitialized = true;

    const serverNowAtRenderMs = {{ now()->getTimestampMs() }};
    const perfStartMs = (typeof performance !== 'undefined' && performance.now) ? performance.now() : Date.now();
    const usePerf = (typeof performance !== 'undefined' && performance.now);
    const appTimeZone = @json($tzName);
    const tzLabel = @json($tzShortLabel);

    const monthShortId = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function getServerNowMs() {
        const elapsed = usePerf ? (performance.now() - perfStartMs) : (Date.now() - perfStartMs);
        return serverNowAtRenderMs + elapsed;
    }

    function formatServerDateTime(ms) {
        const date = new Date(ms);
        try {
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: appTimeZone,
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).formatToParts(date);

            const map = {};
            parts.forEach(p => { map[p.type] = p.value; });
            const monthIdx = Math.max(0, Math.min(11, parseInt(map.month, 10) - 1));
            const hour = map.hour === '24' ? '00' : map.hour;
            return `${map.day} ${monthShortId[monthIdx]} ${map.year}, ${hour}:${map.minute}:${map.second} ${tzLabel}`;
        } catch (e) {
            return date.toLocaleString('id-ID') + ' ' + tzLabel;
        }
    }

    function formatDuration(diffMs) {
        const totalSeconds = Math.floor(Math.abs(diffMs) / 1000);
        const days = Math.floor(totalSeconds / 86400);
        const hours = Math.floor((totalSeconds % 86400) / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;

        const pad = (n) => String(n).padStart(2, '0');
        if (days > 0) {
            return `${days}h ${pad(hours)}j ${pad(minutes)}m ${pad(seconds)}d`;
        }
        return `${pad(hours)}j ${pad(minutes)}m ${pad(seconds)}d`;
    }

    function tick() {
        const nowMs = getServerNowMs();
        const formattedNow = formatServerDateTime(nowMs);

        document.querySelectorAll('[data-server-clock]').forEach(el => {
            el.textContent = formattedNow;
        });

        document.querySelectorAll('[data-deadline-badge]').forEach(el => {
            const dueMsRaw = el.getAttribute('data-due-ms');
            if (!dueMsRaw) {
                return;
            }
            const dueMs = Number(dueMsRaw);
            const isPast = nowMs > dueMs;
            const activeText = el.getAttribute('data-active-text') || 'Aktif';
            const expiredText = el.getAttribute('data-expired-text') || 'Berakhir';

            if (isPast) {
                el.style.background = '#fee2e2';
                el.style.color = '#991b1b';
                el.textContent = expiredText;
            } else {
                el.style.background = '#d1fae5';
                el.style.color = '#065f46';
                el.textContent = activeText;
            }
        });

        document.querySelectorAll('[data-deadline-countdown]').forEach(el => {
            const dueMsRaw = el.getAttribute('data-due-ms');
            if (!dueMsRaw) {
                return;
            }
            const dueMs = Number(dueMsRaw);
            const diff = dueMs - nowMs;

            if (diff >= 0) {
                el.style.color = '#065f46';
                el.textContent = 'Sisa waktu: ' + formatDuration(diff);
            } else {
                el.style.color = '#991b1b';
                el.textContent = 'Lewat: ' + formatDuration(diff);
            }
        });

        document.querySelectorAll('[data-submission-deadline-guard]').forEach(guard => {
            const dueMsRaw = guard.getAttribute('data-due-ms');
            if (!dueMsRaw) {
                return;
            }
            const dueMs = Number(dueMsRaw);
            const allowLate = guard.getAttribute('data-allow-late') === '1';
            const isPast = nowMs > dueMs;

            const closedBox = guard.querySelector('[data-submission-closed-box]');
            const formBox = guard.querySelector('[data-submission-form-box]');
            const lateWarning = guard.querySelector('[data-submission-late-warning]');

            if (isPast && !allowLate) {
                if (closedBox) closedBox.style.display = 'block';
                if (formBox) formBox.style.display = 'none';
                if (lateWarning) lateWarning.style.display = 'none';
            } else if (isPast && allowLate) {
                if (closedBox) closedBox.style.display = 'none';
                if (formBox) formBox.style.display = 'block';
                if (lateWarning) lateWarning.style.display = 'block';
            } else {
                if (closedBox) closedBox.style.display = 'none';
                if (formBox) formBox.style.display = 'block';
                if (lateWarning) lateWarning.style.display = 'none';
            }
        });
    }

    tick();
    setInterval(tick, 1000);
})();
</script>
