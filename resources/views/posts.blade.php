<x-app>
    <div class="posts-container container mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Post Form (Only for Authenticated Users) --}}
        @auth
            <form action="{{ route('posts.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="form-group mb-4">
                    <label for="title" class="block text-gray-700 font-bold mb-2">Title:</label>
                    <input type="text" id="title" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>


                <div class="form-group mb-4">
                    <label for="description" class="block text-gray-700 font-bold mb-2">Description:</label>
                    <textarea id="description" name="description" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="form-group mb-4">
                    <label for="genre_id" class="block text-gray-700 font-bold mb-2">Genre:</label>
                    <select id="genre_id" name="genre_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($genres as $genre)
                            <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- @dump($games->pluck('name')) --}}

                <div class="form-group mb-4">
                    <label for="game_id" class="block text-gray-700 font-bold mb-2">Game:</label>
                    <select id="game_id" name="game_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($games as $game)
                            <option value="{{ $game->id }}">{{ $game->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="form-btn bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Submit Post</button>
            </form>
        @else
            <p class="login-btn mt-4 text-center">
                <a href="/login" class="text-blue-500 hover:underline">Log in to create a post</a>
            </p>
        @endauth

        <div class="posts-container">
        
        @foreach($gamePosts as $post)
        
            <div class="post-item mb-4 p-4 bg-white rounded-lg shadow-md">
                <h2 class="text-xl font-bold text-gray-900">{{ $post->title }}</h2>
                <p class="text-gray-700">{{ $post->description }}</p>
                <p class="text-gray-700">Genre: {{ $post->genre->name }}</p>
                <p class="text-gray-700">Posted by: {{ $post->user->name }}</p>
            </div>
        @endforeach
</div>
        {{-- Pagination Links --}}
        <div class="mt-6">
            {{ $gamePosts->links('pagination::tailwind') }}
        </div>
    </div>
</x-app>
