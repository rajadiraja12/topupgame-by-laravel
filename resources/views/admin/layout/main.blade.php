@include('admin.layout.nav')
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Top Up Game</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.1/dist/flowbite.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
  <style>
    /* CSS untuk loading */
    .slider-container {
            background-color: black;
            max-width: 900px; /* Atur lebar maksimum slider */
            margin: 0 auto; /* Pusatkan slider */
            padding: 20px 20px; /* Tambahkan padding di kiri dan kanan */
    }
    .ban {
        background-color: black;
    }
    .product-card {
            position: relative;
            overflow: hidden; /* Sembunyikan bagian yang melampaui batas */
            border-radius: 0.5rem; /* Sudut melengkung */
            transition: transform 0.3s; /* Transisi saat hover */
        }

        .product-card:hover {
            transform: scale(1.05); /* Perbesar saat hover */
        }

        .product-image {
            transition: filter 0.3s; /* Transisi saat hover */
        }

        .product-card:hover .product-image {
            filter: blur(5px); /* Blur gambar saat hover */
        }

        .product-info {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5); /* Latar belakang semi-transparan */
            color: white; /* Warna teks */
            opacity: 0; /* Sembunyikan info secara default */
            transition: opacity 0.3s; /* Transisi saat hover */
        }

        .product-card:hover .product-info {
            opacity: 1; /* Tampilkan info saat hover */
        }
        .card {
            transition: transform 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card.selected {
            border: 2px solid #3b82f6; /* Border biru untuk kartu yang dipilih */
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.5); /* Bayangan untuk kartu yang dipilih */
        }
</style>
 </head>
 <body class="bg-gray-800 dark:bg-gray-800">
  <!-- Navbar -->
  @yield('nav')
  <!-- Hero Section -->
  <div class="container mx-auto">
    <div class="md:mx-20 mt-20">
    @yield('container')
    </div>
  </div>
  <br>
  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-8">
    <div class="container mx-auto px-4">
      <div class="md:mx-20">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <h2 class="text-lg font-bold">Pembayaran Online</h2>
                <p class="text-sm">Kami menerima berbagai metode pembayaran online yang aman dan cepat, termasuk e-wallet, kartu kredit, dan transfer bank.</p>
            </div>
            <div class="flex space-x-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/eb/Logo_ovo_purple.svg/1200px-Logo_ovo_purple.svg.png" alt="OVO" class="h-5">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/1200px-Gopay_logo.svg.png" alt="GoPay" class="h-5">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/1200px-Logo_dana_blue.svg.png" alt="DANA" class="h-5">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/LinkAja.svg/1200px-LinkAja.svg.png" alt="LinkAja" class="h-10">
            </div>
        </div>
      </div>
    </div>
  </footer>
  <script>
    function toggleMenu() {
        var menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.1/dist/flowbite.min.js"></script>
 </body>
</html>
