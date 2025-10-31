<header>
    <nav class="mx-auto px-4 sm:px-6 lg:px-8 container">
        <p><a class="logo" href="/"><img src="{{ asset('img/icons/logo.png') }}" alt="Logo"></a></p>
        
        <ul>
            <li><p><a href="/">Home</a></p></li>
            <li><p><a href="/contact">Contact</a></p></li>
            <li><p><a href="/games">Games</a></p></li>
            <li><p><a href="/posts">Posts</a></p></li>
            @auth
                <li class="header__user">
                    <p> <a href="/dashboard">Hello, {{ Auth::user()->name }}</a></p>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log out</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            @else
                <li><p><a class="login" href="/login">Log in</a></p></li>
            @endauth
        </ul>
    </nav>
</header>