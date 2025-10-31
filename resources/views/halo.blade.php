<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halo Blade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Pengantar Laravel Blade Template</h1>
        <p>
            Blade adalah template engine yang disediakan oleh Laravel untuk memudahkan pembuatan tampilan.
            Blade memungkinkan Anda menggunakan sintaks PHP yang sederhana dan fitur seperti inheritance.
        </p>
        <ul>
            <li>Menggunakan sintaks untuk directive seperti dll.</li>
            <li>Mendukung layout dan section untuk mengatur struktur halaman.</li>
            <li>Mudah untuk integrasi dengan data dari controller.</li>
        </ul>
        <p>
            Contoh penggunaan Blade:
        </p>
        <pre>
            Halo, {{ $nama}}
            @if($status)
                Status aktif;
            @else
                Status tidak aktif;
            @endif
        </pre>

        <p>
            Untuk informasi lebih lanjut, kunjungi 
            <a href="https://laravel.com/docs/blade" target="_blank">Laravel Blade Documentation</a>.
        </p>
    </div>
</body>
</html>