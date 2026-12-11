<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    /** GET /api/playlists : toutes les playlists du user de la clé, avec leurs tracks. */
    public function index(Request $request): JsonResponse
    {
        $playlists = $request->user()
            ->playlists()
            ->with('tracks')
            ->orderBy('title')
            ->get();

        return response()->json(['data' => $playlists]);
    }
}
