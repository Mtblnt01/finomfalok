<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DishController extends Controller
{
    /**
     * GET /api/dishes – Listázza az összes fogást.
     */
    public function index(): JsonResponse
    {
        $dishes = Dish::all();
        return response()->json($dishes);
    }

    /**
     * GET /api/dishes/search/{query} – Szűrés név vagy kategória alapján.
     */
    public function search(string $query): JsonResponse
    {
        $dishes = Dish::where('name', 'like', "%{$query}%")
            ->orWhere('category', 'like', "%{$query}%")
            ->get();

        return response()->json($dishes);
    }

    /**
     * POST /api/dishes – Új fogás rögzítése.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|string|max:50',
            'price'       => 'required|numeric|min:0',
        ]);

        $dish = Dish::create($validated);
        return response()->json($dish, 201);
    }

    /**
     * PUT /api/dishes/{id} – Fogás módosítása.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $dish = Dish::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|string|max:50',
            'price'       => 'required|numeric|min:0',
        ]);

        $dish->update($validated);
        return response()->json($dish);
    }

    /**
     * DELETE /api/dishes/{id} – Fogás törlése.
     */
    public function destroy(int $id): JsonResponse
    {
        $dish = Dish::findOrFail($id);
        $dish->delete();
        return response()->json(['message' => 'Fogás sikeresen törölve.']);
    }
}
