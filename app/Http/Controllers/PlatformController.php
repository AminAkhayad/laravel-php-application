<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlatformController extends Controller
{
    public function apiGetPlatforms()
    {
        $platforms = Platform::all();
        return response()->json($platforms, 200);
    }

    public function apiGetPlatformById($id)
    {
        $platform = Platform::find($id);
        if (!$platform) {
            return response()->json(['message' => 'Platform not found'], 404);
        }
        return response()->json($platform, 200);
    }

    public function apiCreatePlatform(Request $request)
    {
        $request->validate([
            'platform_name' => 'required|string|max:255',
            'logo' => 'nullable|string|max:255',

        ]);

        $platform = Platform::create($request->all());
        return response()->json($platform, 201);
    }

    public function apiUpdatePlatform(Request $request, $id)
    {
        $platform = Platform::find($id);
        if (!$platform) {
            return response()->json(['message' => 'Platform not found'], 404);
        }

        $request->validate([
            'platform_name' => 'required|string|max:255|unique:platforms,platform_name',
            'logo' => 'nullable|string|max:255',
        ]);

        $platform->update($request->all());
        return response()->json($platform, 200);
    }

    public function apiDeletePlatform($id)
    {
        $platform = Platform::find($id);
        if (!$platform) {
            return response()->json(['message' => 'Platform not found'], 404);
        }

        $platform->delete();
        return response()->json(['message' => 'Platform deleted successfully'], 200);
    }
}