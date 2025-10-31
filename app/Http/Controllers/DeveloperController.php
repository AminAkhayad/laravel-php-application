<?php

namespace App\Http\Controllers;

use App\Models\Developer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeveloperController extends Controller
{
    public function apiGetDevelopers()
    {
        $developers = Developer::all();
        return response()->json($developers, 200);
    }

    public function apiGetDeveloperById($id)
    {
        $developer = Developer::find($id);
        if (!$developer) {
            return response()->json(['message' => 'Developer not found'], 404);
        }
        return response()->json($developer, 200);
    }

    public function apiCreateDeveloper(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:developers,name',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|string|max:255',

        ]);

        $developer = Developer::create($request->all());
        return response()->json($developer, 201);
    }

    public function apiUpdateDeveloper(Request $request, $id)
    {
        $developer = Developer::find($id);
        if (!$developer) {
            return response()->json(['message' => 'Developer not found'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:developers,name',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $developer->update($request->all());
        return response()->json($developer, 200);
    }

    public function apiDeleteDeveloper($id)
    {
        $developer = Developer::find($id);
        if (!$developer) {
            return response()->json(['message' => 'Developer not found'], 404);
        }

        $developer->delete();
        return response()->json(['message' => 'Developer deleted successfully'], 200);
    }
}