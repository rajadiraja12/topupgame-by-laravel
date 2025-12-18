@extends('layout.main')
@section('container')

<div class="ban rounded-lg mb-5">
<div class="slider-container mt-10">
    <div id="gallery" class="rw-full h-auto rounded-lg" data-carousel="slide">
        <!-- Carousel wrapper -->
        <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
            <!-- Item 1 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="https://esportsworldcup.com/assets/mlbb_x_ewc_main_f1a558ee9e.jpg" class="w-full h-auto rounded-lg" alt="Image 1">
            </div>
            <!-- Item 2 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                <img src="https://en.moonton.com/upload/image/20240312/3b83bae518d721364f9b57fe7a02084a.png" class="absolute block max-w-full h-auto" alt="Image 2">
            </div>
            <!-- Item 3 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="https://sp-ao.shortpixel.ai/client/to_webp,q_glossy,ret_img/https://famesters.com/wp-content/uploads/2023/07/1-2.png" class="absolute block max-w-full h-auto" alt="Image 3">
            </div>
        </div>
        <!-- Slider controls -->
        <button type="button" class="absolute top-10 left-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white focus:outline-none">
                <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                </svg>
                <span class="sr-only">Previous</span>
            </span>
        </button>
        <button type="button" class="absolute top-10 right-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white focus:outline-none">
                <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                <span class="sr-only">Next</span>
            </span>
        </button>
    </div>
</div>
</div>
<center>
<h1 class="mb-4 text-4xl font-extrabold leading-none tracking-tight text-white md:text-5xl lg:text-6xl dark:text-white">R-King Shop</h1>
<p class="mb-6 text-lg font-normal text-white lg:text-xl sm:px-16 xl:px-48 dark:text-gray-400">Top Up game terpercaya, Cepat dan bisa melakukan transaksi dimana saja menggunakan apa saja.</p>
</center>
<br>
<div class="text-sm font-medium text-center text-white border-b border-white dark:text-blue-400 dark:border-blue-700">
    <ul class="flex flex-wrap -mb-px">
        <li class="me-2">
            <a href="#" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-blue-600 hover:border-blue-900 dark:hover:text-gray-300">Games</a>
        </li>
    </ul>
</div>
<br>
<div class=" grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @foreach ($game as $g)
    <a href="{{ route('game-product', $g->game) }}">
    <div class="product-card">
        <img src="{{ asset('post/'.$g->tumbnail) }}" alt="Product 1" class="product-image w-full h-64 object-cover">
        <div class="product-info">
            <center>
            <h2 class="text-lg font-bold">{{ $g->game }}</h2>
            <p class="text-sm">{{ $g->description }}</p>
            </center>
        </div>
    </div>
    </a>
    @endforeach
</div>

@endsection