<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Item::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $item = Item::create($validated);

        return response()->json($item->fresh(), 201);
    }

    public function show(Item $item): JsonResponse
    {
        return response()->json($item);
    }

    public function update(Request $request, Item $item): JsonResponse
    {
        $partial = $request->isMethod('PATCH');
        $validated = $request->validate($this->rules($partial));

        $item->update($validated);

        return response()->json($item->fresh());
    }

    public function destroy(Item $item): JsonResponse
    {
        $item->delete();

        return response()->json(['deleted' => true]);
    }

    private function rules(bool $partial = false): array
    {
        $required = $partial ? ['sometimes', 'required'] : ['required'];

        return [
            'name' => [...$required, 'string', 'max:255'],
            'price' => [...$required, 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
