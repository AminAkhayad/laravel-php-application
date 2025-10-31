<?php 

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOTools;
class GamesController extends Controller
{
    public function index()
    {
        $games = Game::with('genre')->get();
        SEOTools::setTitle('Home');
        SEOTools::setDescription('Vindt de nieuwste games en lees de laatste nieuwsberichten.');
        SEOTools::opengraph()->setUrl('https://my-laravel-app.ddev.site/');
        SEOTools::opengraph()->addProperty('type', 'articles');
            SEOTools::jsonLd()->addImage('https://codecasts.com.br/img/logo.jpg');
        return view('home', ['games' => $games]);
    }

    public function show(Request $request)
    {
        SEOTools::setTitle('Games');
        SEOTools::setDescription('Vindt de nieuwste games en lees de laatste nieuwsberichten.');
        SEOTools::opengraph()->setUrl('https://my-laravel-app.ddev.site/games');
        SEOTools::opengraph()->addProperty('type', 'articles');
        SEOTools::jsonLd()->addImage('img/icons/logo.png');
        $search = $request->input('search'); 
        $genreId = $request->input('genre'); 

        $genres = Genre::all();

        $games = Game::with('genre')
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', '%' . $search . '%');
            })
            ->when($genreId, function ($query, $genreId) {
                return $query->where('genre_id', $genreId);
            })
            ->get();

        return view('games', [
            'games' => $games,
            'genres' => $genres,
            'search' => $search,
            'selectedGenre' => $genreId,
        ]);
    }

    public function showGame($id)
    {
        
        $genres = Genre::all();
        $users = User::all();
        $posts = Post::where('game_id', $id)->get(); 
        $game = Game::with(['developer', 'genre', 'platforms'])->findOrFail($id); 
        $title = $game->title;
        SEOTools::setTitle($title);
        SEOTools::setDescription('Vindt de nieuwste games en lees de laatste nieuwsberichten.');
        SEOTools::opengraph()->setUrl('https://my-laravel-app.ddev.site/games');
        SEOTools::opengraph()->addProperty('type', 'articles');
        SEOTools::jsonLd()->addImage('img/icons/logo.png');
        return view('gameDetail', [
            'game' => $game,
            'users' => $users,
            'posts' => $posts,
            'genres' => $genres,
        ]);
    }

    public function storePost(Request $request, $gameId)
{

    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'user_id' => 'required|exists:users,id',
        'genre_id' => 'required|exists:genres,id',
        'game_id' => 'required|exists:games,id',
    ]);

    if ($request->input('game_id') != $gameId) {
        return redirect()->back()->withErrors(['game_id' => 'Invalid game ID provided.']);
    }

    $game = Game::find($gameId);
    if (!$game) {
        return redirect()->back()->withErrors(['game_id' => 'Game not found.']);
    }

    Post::create([
        'title' => $request->input('title'),
        'description' => $request->input('description'),
        'user_id' => $request->input('user_id'),
        'genre_id' => $request->input('genre_id'),
        'game_id' => $gameId, 
    ]);

    return redirect()->route('posts.index')->with('success', 'Post created successfully!');
}
// API'S
public function apiGetGames()
    {
        $games = Game::with('genre')->get();
        if ($games->isEmpty()) {
            return response()->json(['message' => 'No games found'], 404);
        }
        return response()->json($games, 200);
    }

    public function apiGetGameById($id)
    {
        $game = Game::with('genre')->find($id);
        if (!$game) {
            return response()->json(['message' => 'Game not found'], 404);
        }
        return response()->json($game, 200);
    }
    public function apiCreateGame(Request $request)
    {
        if (! auth()->user()->is_admin) {
            return response()->json(['message' => 'Forbidden'], 404);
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
    return response()->json(Game::with('platforms')->find($game->id),200);
    }

    public function apiUpdateGame(Request $request, $id)
    {
        if (! auth()->user()->is_admin) {
            return response()->json(['message' => 'Forbidden'], 404);
        }

        $game = Game::find($id);
        if (!$game) {
            return response()->json(['message' => 'Game not found'], 404);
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

        if (isset($validated['platform_ids'])) {
            $game->platforms()->sync($validated['platform_ids']);
        }

        return response()->json(Game::with('platforms')->find($game->id), 200);
    }
    public function apiDeleteGame($id)
    {
        if (! auth()->user()->is_admin) {
            return response()->json(['message' => 'Forbidden'], 404);
        }

        $game = Game::find($id);
        if (!$game) {
            return response()->json(['message' => 'Game not found'], 404);
        }

        $game->delete();
        return response()->json(['message' => 'Game deleted successfully'], 200);
    }
}



