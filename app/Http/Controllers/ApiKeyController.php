<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $request->user()->apiKeys()
                ->latest()
                ->get(['uuid', 'name', 'created_at', 'updated_at']),
            // Clé en clair : présente une seule fois, juste après la création.
            'newKey' => session('newKey'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $plainKey = ApiKey::generatePlainKey();

        $request->user()->apiKeys()->create([
            'name' => $validated['name'],
            'key' => ApiKey::hashKey($plainKey),
        ]);

        return redirect()->route('api-keys.index')->with('newKey', [
            'name' => $validated['name'],
            'key' => $plainKey,
        ]);
    }

    public function update(Request $request, ApiKey $apiKey): RedirectResponse
    {
        $this->authorizeOwner($request, $apiKey);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->update($validated);

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        $this->authorizeOwner($request, $apiKey);

        $apiKey->delete();

        return redirect()->route('api-keys.index');
    }

    private function authorizeOwner(Request $request, ApiKey $apiKey): void
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);
    }
}
