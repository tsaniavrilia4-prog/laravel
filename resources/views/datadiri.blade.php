<body>
    @include('layouts.header')
    <div class="container mt-5">
        <h1 class="mb-4">Selamat Datang di Halaman Data Diri</h1>
        <div style="text-align: center; margin: 20px 0;">
            <img src="{{ asset('image/sani1.jpeg') }}" alt="Foto Tsani Avrilia Nadzifa" style="width: 200px; height: auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        </div>
        <p>Perkenalkan, saya Tsani Avrilia Nadzifa. Di halaman ini saya ngumpulin informasi singkat tentang siapa saya, mulai dari latar belakang, pendidikan, sampai hal-hal yang saya suka tekuni. Gampangnya, ini adalah ringkasan kecil tentang saya.</p>
        <p>Tujuannya sederhana, biar kalau ada yang pengen tahu lebih jauh, nggak perlu bingung harus nanya dari mana. Cukup baca data diri ini, udah bisa dapat gambaran singkat tentang saya.</p>
    </div>
        
        @include('layouts.footer')

</body>
