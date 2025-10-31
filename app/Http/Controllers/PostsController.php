<?php 

namespace App\Http\Controllers;

use App\Models\Post; 
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Genre;
use App\Models\User;
use Artesaos\SEOTools\Facades\SEOTools;

class PostsController extends Controller
{
    public function index() {
        $games = Game::with('genre')->get(); 
        $gamePosts = Post::with(['genre', 'game', 'user'])->latest()->paginate(10);
        $genres = Genre::all();
        SEOTools::setTitle('Posts');
        SEOTools::setDescription('Lees de laatste nieuwsberichten over games.');
        SEOTools::opengraph()->setUrl('https://my-laravel-app.ddev.site/posts');
        SEOTools::opengraph()->addProperty('type', 'articles');
        SEOTools::jsonLd()->addImage('img/icons/logo.png');
        return view('posts', [
            'games' => $games,       
            'gamePosts' => $gamePosts, 
            'genres' => $genres,     
        ]);
    }

    public function store(Request $request, $gameId) {
        $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'user_id'     => 'required|exists:users,id',
        'genre_id'    => 'required|exists:genres,id',
        'game_id'     => 'required|exists:games,id', 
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
        'game_id' => $request->input('game_id'),
    ]);
    }

    public function apiGetPosts()
    {
        $posts = Post::with(['game', 'genre', 'user'])->get();
        return response()->json($posts, 200);
    }
    public function apiGetPostById($id)
    {
        $post = Post::with(['game', 'genre', 'user'])->find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json($post, 200);
    }
    public function apiCreatePost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'genre_id' => 'required|exists:genres,id',
            'game_id' => 'required|exists:games,id',
        ]);

        $post = Post::create($request->all());
        return response()->json($post, 201);
    }
    public function apiUpdatePost(Request $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'user_id' => 'sometimes|required|exists:users,id',
            'genre_id' => 'sometimes|required|exists:genres,id',
            'game_id' => 'sometimes|required|exists:games,id',
        ]);

        $post->update($request->all());
        return response()->json($post, 200);
    }
    public function apiDeletePost($id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->delete();
        return response()->json(['message' => 'Post deleted successfully'], 200);
    }
}
