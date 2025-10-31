<x-app>
    <div class="games-container">
        <h1>Games</h1>

        <div class="settings-container p-4 sm:p-6 md:p-8 lg:p-10">
        <form method="GET" action="{{ route('games.index') }}" class="mb-4">
            @csrf
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search games..." 
                class="p-2 border rounded"
            >
            <button type="submit" class="p-2 text-white rounded">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:v="https://vecta.io/nano" fill="#000000" viewBox="0 0 390.704 390.704">
                    <path d="M379.711 326.556L265.343 212.188c30.826-54.189 23.166-124.495-23.001-170.663-55.367-55.366-145.453-55.366-200.818 0s-55.366 145.452 0 200.818c46.167 46.167 116.474 53.827 170.663 23.001l114.367 114.369c14.655 14.655 38.503 14.654 53.157 0s14.657-38.501 0-53.157zM214.057 214.059c-39.77 39.771-104.479 39.771-144.25 0s-39.77-104.48 0-144.25 104.48-39.77 144.25 0 39.77 104.481 0 144.25z"/>
                </svg>
            </button>
        </form>

        <form method="GET" action="{{ route('games.index') }}" class="mb-4">
            @csrf
            <select name="genre" class="p-2 border rounded">
                <option value="">All Genres</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }}>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" ><svg class="change" xmlns="http://www.w3.org/2000/svg" xmlns:v="https://vecta.io/nano"  viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M13.765 2.152C13.398 2 12.932 2 12 2s-1.398 0-1.765.152a2 2 0 0 0-1.082 1.082c-.093.224-.129.484-.143.863-.021.558-.307 1.074-.79 1.353s-1.073.269-1.567.008c-.336-.177-.579-.276-.819-.308a2 2 0 0 0-1.479.396c-.316.242-.549.646-1.015 1.453s-.699 1.211-.751 1.605a2 2 0 0 0 .396 1.479c.147.192.355.353.676.555.473.297.777.803.777 1.361s-.304 1.064-.777 1.361c-.322.202-.529.364-.676.556a2 2 0 0 0-.396 1.479c.052.394.285.798.751 1.605s.699 1.211 1.015 1.453a2 2 0 0 0 1.479.396c.24-.032.483-.13.819-.308.493-.261 1.084-.271 1.567.008s.769.795.79 1.353c.014.379.05.64.143.863a2 2 0 0 0 1.082 1.082C10.602 22 11.068 22 12 22s1.398 0 1.765-.152a2 2 0 0 0 1.082-1.082c.093-.224.129-.484.143-.863.021-.558.307-1.074.79-1.353s1.073-.269 1.567-.008c.336.177.579.276.819.308a2 2 0 0 0 1.479-.396c.316-.242.549-.646 1.014-1.453s.699-1.21.751-1.605a2 2 0 0 0-.396-1.479c-.147-.192-.355-.354-.676-.556-.473-.297-.777-.803-.777-1.361s.304-1.064.777-1.361c.322-.202.529-.364.676-.556a2 2 0 0 0 .396-1.479c-.052-.394-.285-.798-.751-1.605s-.699-1.211-1.014-1.453a2 2 0 0 0-1.479-.396c-.24.032-.483.13-.819.308-.493.261-1.084.271-1.567-.008s-.769-.795-.79-1.353c-.014-.379-.05-.64-.143-.863a2 2 0 0 0-1.082-1.082z"/></svg></button>
        </form>

        </div>
       
        @if($games->isEmpty())
            <div class="error-container">
                <p>No games found matching your search</p>
                <img src="/img/icons/no-results.png" alt="No results found">
            </div>
        @else
            <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($games as $game)
                <li class="game">
                <img src="{{ Storage::url($game->img) }}" alt="Game Image">
                <div class="game__small-description">
                        <h2>{{ $game->title }}</h2>
                        <p>{{ $game->description }}</p>
                        <p>Genre: {{ $game->genre->name }}</p>
                        <p>
                            <a href="/games/{{ $game->id }}">
                                Read more 
                                <svg xmlns="http://www.w3.org/2000/svg" fill="#000000" viewBox="0 0 330 330" xmlns:v="https://vecta.io/nano">
                                    <path d="M250.606 154.389l-150-149.996c-5.857-5.858-15.355-5.858-21.213.001s-5.857 15.355.001 21.213l139.393 139.39L79.393 304.394c-5.857 5.858-5.857 15.355.001 21.213a14.95 14.95 0 0 0 21.213-.001l149.999-150.004c2.814-2.813 4.394-6.628 4.394-10.606a15 15 0 0 0-4.394-10.607z"/>
                                </svg>
                            </a>
                        </p>
                    </div>
                </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app>
