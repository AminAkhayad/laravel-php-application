<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="icon" href="{{ asset('img/icons/logo.png') }}" type="image/png">
    <script src="https://lottie.host/fecaddd3-dc1f-4fee-b572-9ddb526b6093/O7JXDtbFO1.lottie"></script>
    <script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>    
    @vite(['resources/css/post/post.css','resources/css/contact/contact.css','resources/css/app.css', 'resources/css/header/header.css','resources/css/gamePage/gamePage.css','resources/css/gameDetailPage/gameDetailPage.css' ,'resources/css/home/home.css','resources/js/app.js','resources/js/carousel.js','resources/css/dashboard/dashboard.css'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
{!! \Artesaos\SEOTools\Facades\SEOTools::generate() !!}
    <title>Game Haven</title>
</head>
<body class="main-container ">
   
@include('/partials/header')
    <main class="">
    {{ $slot }}
    </main>
    <footer>
        <div class="footer-content flex flex-col items-center justify-center text-center p-4 bg-gray-800 text-white">
            <div class="footer-logo mb-4">
            <img src="{{ asset('img/icons/logo.png') }}" alt="Logo" class="w-12">
            </div>
            <div class="footer-description mb-4">
            <p>Game Haven is your go-to platform for all things gaming. Stay updated with the latest news, reviews, and community discussions. Whether you're a casual gamer or a hardcore enthusiast, we provide a space for you to connect, share, and discover new games. Join our community to participate in forums, watch live streams, and get exclusive content from industry experts.</p>
            </div>
            <div class="footer-links mb-4">
            <a href="{{ url('/contact') }}" class="mx-2">Contact</a> |
            <a href="{{ url('/games') }}" class="mx-2">Games</a> |
            <a href="{{ url('/posts') }}" class="mx-2">Posts</a> |
            <a href="{{ url('/login') }}" class="mx-2">Login</a>
            </div>
            <div class="footer-copy">
            &copy; {{ date('Y') }} - Arteveldehogeschool
            </div>
        </div>
    </footer>
   
</body>
</html>