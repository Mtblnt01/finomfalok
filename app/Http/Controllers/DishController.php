<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->validate(request(), [
            'name' => 'string|max:255',
            'description' => 'string|max:255',
            'category' => 'string|max:50',
            'price' => 'numeric|min:0',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $dish = Dish::create($request->all());
        return response()->json($dish, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Dish $dish)
    {
        $this->validate(request(), [
            'name' => 'string|max:255',
            'description' => 'string|max:255',
            'category' => 'string|max:50',
            'price' => 'numeric|min:0',
        ]);
        return response()->json($dish);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dish $dish)
    {
        $validation = $this->validate($request, [
            'name' => 'string|max:255',
            'description' => 'string|max:255',
            'category' => 'string|max:50',
            'price' => 'numeric|min:0',
        ]);
        $dish->update($request->all());
        return response()->json($dish);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dish $dish)
    {
        $dish->delete();
        return response()->json(null, 204);
    }
}
