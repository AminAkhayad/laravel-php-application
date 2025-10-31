<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    public function apiGetGenres()
    {
        $genres = Genre::all();
        return response()->json($genres, 200);

    }
    public function apiGetGenreById($id)
    {
        $genre = Genre::find($id);
        if (!$genre) {
            return response()->json(['message' => 'Genre not found'], 404);
        }
        return response()->json($genre, 200);
    }
    public function apiCreateGenre(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:genres,name',
        ]);

        $genre = Genre::create($request->all());
        return response()->json($genre, 201);
    }
    public function apiUpdateGenre(Request $request, $id)
    {
        $genre = Genre::find($id);
        if (!$genre) {
            return response()->json(['message' => 'Genre not found'], 404);
        }

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('genres')->ignore($genre->id),
            ],
        ]);

        $genre->update($request->all());
        return response()->json($genre, 200);
    }
    public function apiDeleteGenre($id)
    {
        $genre = Genre::find($id);
        if (!$genre) {
            return response()->json(['message' => 'Genre not found'], 404);
        }

        $genre->delete();
        return response()->json(['message' => 'Genre deleted successfully'], 200);
    }
}