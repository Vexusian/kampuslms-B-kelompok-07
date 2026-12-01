@include('errors._card', [
    'statusCode' => '404',
    'statusLabel' => 'Not Found',
    'title' => 'Halaman Tidak Ditemukan',
    'heading' => 'Halaman Tidak Ditemukan',
    'message' => 'Halaman atau data yang Anda cari tidak tersedia, sudah dipindahkan, atau URL yang dimasukkan kurang tepat.',
    'icon' => 'fa-compass',
    'accentBg' => '#e0f2fe',
    'accentColor' => '#0284c7',
    'homeUrl' => url('/dashboard'),
    'footerNote' => 'KampusLMS — Periksa kembali tautan yang Anda buka atau kembali ke dashboard.',
])
