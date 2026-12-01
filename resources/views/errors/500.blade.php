@include('errors._card', [
    'statusCode' => '500',
    'statusLabel' => 'Internal Server Error',
    'title' => 'Terjadi Kesalahan Server',
    'heading' => 'Terjadi Kesalahan pada Server',
    'message' => 'Permintaan Anda belum dapat diproses saat ini karena kendala internal sistem. Silakan coba kembali beberapa saat lagi.',
    'icon' => 'fa-server',
    'accentBg' => '#fee2e2',
    'accentColor' => '#dc2626',
    'showReloadButton' => true,
    'homeUrl' => '/dashboard',
    'footerNote' => 'KampusLMS — Detail kesalahan dicatat secara internal dan tidak ditampilkan ke pengguna.',
])
