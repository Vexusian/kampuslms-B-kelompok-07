@include('errors._card', [
    'statusCode' => '419',
    'statusLabel' => 'Page Expired',
    'title' => 'Sesi Halaman Kedaluwarsa',
    'heading' => 'Sesi Halaman Kedaluwarsa',
    'message' => 'Token keamanan formulir sudah kedaluwarsa karena halaman terlalu lama terbuka. Muat ulang halaman lalu coba kirim ulang.',
    'icon' => 'fa-clock-rotate-left',
    'accentBg' => '#fef3c7',
    'accentColor' => '#d97706',
    'showReloadButton' => true,
    'homeUrl' => url('/dashboard'),
    'footerNote' => 'KampusLMS — Perlindungan CSRF untuk mencegah pengiriman formulir tidak sah.',
])
