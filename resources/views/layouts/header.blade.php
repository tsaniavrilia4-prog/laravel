<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Tsani</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<header>
    <h1 style="text-align: center">Website Pribadi Tsani</h1>
<nav>
    <ul>
        <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
            <a href="{{ route('beranda') }}">Beranda</a>
        </li>
        <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
            <a href="{{ route('datadiri') }}">Data Diri</a>
        </li>
        <li class="{{ request()->routeIs('aktivitas') ? 'active' : '' }}">
            <a href="{{ route('aktivitas') }}">Aktivitas</a>
        </li>
        <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
            <a href="{{ route('kontak') }}">Kontak</a>
        </li>
    </ul>
</nav>
<style>
    nav ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 20px;
    }
    nav ul li a {
        text-decoration: none;
        color: black;
    }
    nav ul li.active a {
        font-weight: bold;
        color: blue;
    }
</style><div>
    <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->
</div>
