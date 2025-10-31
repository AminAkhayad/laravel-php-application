<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Developer;
use App\Models\Platform;
use App\Models\Post;
use App\Models\User;


// GAMES
Route::get('/games', function () {
    $games = Game::with('genre')->get();
    if ($games->isEmpty()) {
        return response(json_encode(['message' => 'No games found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($games), 200)->header('Content-Type', 'text/plain');
});

Route::get('/games/{q}', function ($q) {
    $game = Game::with('genre')->find($q);
    if (! $game) {
        return response(json_encode(['message' => 'Game not found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($game), 200)->header('Content-Type', 'text/plain');
});

// GENRES
Route::get('/genres', function () {
    $genres = Genre::all();
    if ($genres->isEmpty()) {
        return response(json_encode(['message' => 'No genres found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($genres), 200)->header('Content-Type', 'text/plain');
});

Route::get('/genres/{q}', function ($q) {
    $genre = Genre::find($q);
    if (! $genre) {
        return response(json_encode(['message' => 'Genre not found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($genre), 200)->header('Content-Type', 'text/plain');
});

// DEVELOPERS
Route::get('/developers', function () {
    $developers = Developer::all();
    if ($developers->isEmpty()) {
        return response(json_encode(['message' => 'No developers found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($developers), 200)->header('Content-Type', 'text/plain');
});

Route::get('/developers/{q}', function ($q) {
    $dev = Developer::find($q);
    if (! $dev) {
        return response(json_encode(['message' => 'Developer not found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($dev), 200)->header('Content-Type', 'text/plain');
});

// PLATFORMS
Route::get('/platforms', function () {
    $platforms = Platform::all();
    if ($platforms->isEmpty()) {
        return response(json_encode(['message' => 'No platforms found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($platforms), 200)->header('Content-Type', 'text/plain');
});

Route::get('/platforms/{q}', function ($q) {
    $platform = Platform::find($q);
    if (! $platform) {
        return response(json_encode(['message' => 'Platform not found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($platform), 200)->header('Content-Type', 'text/plain');
});

// POSTS
Route::get('/posts', function () {
    $posts = Post::with(['game','genre','user'])->get();
    if ($posts->isEmpty()) {
        return response(json_encode(['message' => 'No posts found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($posts), 200)->header('Content-Type', 'text/plain');
});

Route::get('/posts/{q}', function ($q) {
    $post = Post::with(['game','genre','user'])->find($q);
    if (! $post) {
        return response(json_encode(['message' => 'Post not found']), 404)
                ->header('Content-Type', 'text/plain');
    }
    return response(json_encode($post), 200)->header('Content-Type', 'text/plain');
});



/*
|--------------------------------------------------------------------------
| PROTECTED WRITE ROUTES (Basic Auth)
|--------------------------------------------------------------------------
| Let op: bij mislukte login komt de 401 van BasicAuth zelf
| ("Invalid credentials."). Dat gebeurt vóór de closure.
*/
Route::middleware('auth.basic')->group(function () {

    // --- GAMES ---
    Route::post('/games', function (Request $request) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'big_description' => 'required|string',
            'img'             => 'nullable|string',
            'genre_id'        => 'required|exists:genres,id',
            'developer_id'    => 'required|exists:developers,id',
            'release_date'    => 'required|date',
            'rating'          => 'nullable|numeric|min:0|max:10',
            'platform_ids'    => 'sometimes|array',
            'platform_ids.*'  => 'integer|distinct|exists:platforms,id',
        ]);

        $game = Game::create($validated);
        if (!empty($validated['platform_ids'])) {
            $game->platforms()->sync($validated['platform_ids']);
        }

        $with = Game::with(['platforms','genre'])->find($game->id);
        return response(json_encode($with), 201)->header('Content-Type', 'text/plain');
    });

    Route::put('/games/{q}', function (Request $request, $q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $game = Game::find($q);
        if (! $game) {
            return response(json_encode(['message' => 'Game not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'title'           => 'sometimes|required|string|max:255',
            'description'     => 'sometimes|required|string',
            'big_description' => 'sometimes|required|string',
            'img'             => 'nullable|string',
            'genre_id'        => 'sometimes|required|exists:genres,id',
            'developer_id'    => 'sometimes|required|exists:developers,id',
            'release_date'    => 'sometimes|required|date',
            'rating'          => 'sometimes|nullable|numeric|min:0|max:10',
            'platform_ids'    => 'sometimes|array',
            'platform_ids.*'  => 'integer|distinct|exists:platforms,id',
        ]);

        $game->update($validated);
        if (array_key_exists('platform_ids', $validated)) {
            $game->platforms()->sync($validated['platform_ids'] ?? []);
        }

        $with = Game::with(['platforms','genre'])->find($game->id);
        return response(json_encode($with), 200)->header('Content-Type', 'text/plain');
    });

    Route::delete('/games/{q}', function ($q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $game = Game::find($q);
        if (! $game) {
            return response(json_encode(['message' => 'Game not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $game->delete();
        return response(json_encode(['message' => 'Game deleted successfully']), 200)
                ->header('Content-Type', 'text/plain');
    });

    // --- GENRES ---
    Route::post('/genres', function (Request $request) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres,name',
        ]);

        $genre = Genre::create($validated);
        return response(json_encode($genre), 201)->header('Content-Type', 'text/plain');
    });

    Route::put('/genres/{q}', function (Request $request, $q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                   ->header('Content-Type', 'text/plain');
        }

        $genre = Genre::find($q);
        if (! $genre) {
            return response(json_encode(['message' => 'Genre not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'name' => ['required','string','max:255', Rule::unique('genres','name')->ignore($genre->id)],
        ]);

        $genre->update($validated);
        return response(json_encode($genre), 200)->header('Content-Type', 'text/plain');
    });

    Route::delete('/genres/{q}', function ($q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $genre = Genre::find($q);
        if (! $genre) {
            return response(json_encode(['message' => 'Genre not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $genre->delete();
        return response(json_encode(['message' => 'Genre deleted successfully']), 200)
                ->header('Content-Type', 'text/plain');
    });

    // --- DEVELOPERS ---
    Route::post('/developers', function (Request $request) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'name'    => 'required|string|max:255|unique:developers,name',
            'website' => 'nullable|url|max:255',
            'logo'    => 'nullable|string|max:255',
        ]);

        $dev = Developer::create($validated);
        return response(json_encode($dev), 201)->header('Content-Type', 'text/plain');
    });

    Route::put('/developers/{q}', function (Request $request, $q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $dev = Developer::find($q);
        if (! $dev) {
            return response(json_encode(['message' => 'Developer not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'name'    => ['required','string','max:255', Rule::unique('developers','name')->ignore($dev->id)],
            'website' => 'nullable|url|max:255',
            'logo'    => 'nullable|string|max:255',
        ]);

        $dev->update($validated);
        return response(json_encode($dev), 200)->header('Content-Type', 'text/plain');
    });

    Route::delete('/developers/{q}', function ($q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $dev = Developer::find($q);
        if (! $dev) {
            return response(json_encode(['message' => 'Developer not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $dev->delete();
        return response(json_encode(['message' => 'Developer deleted successfully']), 200)
               ->header('Content-Type', 'text/plain');
    });

    // --- PLATFORMS ---
    Route::post('/platforms', function (Request $request) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'platform_name' => 'required|string|max:255|unique:platforms,platform_name',
            'logo'          => 'nullable|string|max:255',
        ]);

        $platform = Platform::create($validated);
        return response(json_encode($platform), 201)->header('Content-Type', 'text/plain');
    });

    Route::put('/platforms/{q}', function (Request $request, $q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $platform = Platform::find($q);
        if (! $platform) {
            return response(json_encode(['message' => 'Platform not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'platform_name' => ['required','string','max:255', Rule::unique('platforms','platform_name')->ignore($platform->id)],
            'logo'          => 'nullable|string|max:255',
        ]);

        $platform->update($validated);
        return response(json_encode($platform), 200)->header('Content-Type', 'text/plain');
    });

    Route::delete('/platforms/{q}', function ($q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $platform = Platform::find($q);
        if (! $platform) {
            return response(json_encode(['message' => 'Platform not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $platform->delete();
        return response(json_encode(['message' => 'Platform deleted successfully']), 200)
                ->header('Content-Type', 'text/plain');
    });

    // --- POSTS ---
    Route::post('/posts', function (Request $request) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'user_id'     => 'required|exists:users,id',
            'genre_id'    => 'required|exists:genres,id',
            'game_id'     => 'required|exists:games,id',
        ]);

        $post = Post::create($validated);
        return response(json_encode($post), 201)->header('Content-Type', 'text/plain');
    });

    Route::put('/posts/{q}', function (Request $request, $q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $post = Post::find($q);
        if (! $post) {
            return response(json_encode(['message' => 'Post not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'user_id'     => 'sometimes|required|exists:users,id',
            'genre_id'    => 'sometimes|required|exists:genres,id',
            'game_id'     => 'sometimes|required|exists:games,id',
        ]);

        $post->update($validated);
        return response(json_encode($post), 200)->header('Content-Type', 'text/plain');
    });

    Route::delete('/posts/{q}', function ($q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $post = Post::find($q);
        if (! $post) {
            return response(json_encode(['message' => 'Post not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $post->delete();
        return response(json_encode(['message' => 'Post deleted successfully']), 200)
                ->header('Content-Type', 'text/plain');
    });

    // --- USERS --- //

    Route::get('/users', function () {
        $users = User::select('id','name','email','is_admin')->get();
        if ($users->isEmpty()) {
            return response(json_encode(['message' => 'No users found']), 404)
                    ->header('Content-Type', 'text/plain');
        }
        return response(json_encode($users), 200)->header('Content-Type', 'text/plain');
    });

    Route::get('/users/{q}', function ($q) {
        $user = User::select('id','name','email','is_admin')->find($q);
        if (! $user) {
            return response(json_encode(['message' => 'User not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }
        return response(json_encode($user), 200)->header('Content-Type', 'text/plain');
});

    Route::post('/users', function (Request $request) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'is_admin' => 'boolean',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => $validated['is_admin'] ?? false,
        ]);

        return response(json_encode($user), 201)->header('Content-Type', 'text/plain');
    });

    Route::put('/users/{q}', function (Request $request, $q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $user = User::find($q);
        if (! $user) {
            return response(json_encode(['message' => 'User not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $validated = $request->validate([
            'name'     => 'sometimes|required|string|max:255',
            'email'    => ['sometimes','required','string','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'password' => 'sometimes|required|string|min:8',
            'is_admin' => 'sometimes|boolean',
        ]);

        if (array_key_exists('password', $validated)) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);
        return response(json_encode($user), 200)->header('Content-Type', 'text/plain');
    });

    Route::delete('/users/{q}', function ($q) {
        if (! Auth::user()->is_admin) {
            return response(json_encode(['message' => 'Forbidden']), 403)
                    ->header('Content-Type', 'text/plain');
        }

        $user = User::find($q);
        if (! $user) {
            return response(json_encode(['message' => 'User not found']), 404)
                    ->header('Content-Type', 'text/plain');
        }

        $user->delete();
        return response(json_encode(['message' => 'User deleted successfully']), 200)
                ->header('Content-Type', 'text/plain');
    });

});
