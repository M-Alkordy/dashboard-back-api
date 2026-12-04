<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::all();
        $items = $items->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'image' => $item->image,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });
        return response()->json($items, 200, [], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => 'required|string',
            "price" => 'required|integer',
            "image" => 'required|image',
        ]);

        $item = new Item;
        $item->name = $data['name'];
        $item->price = $data['price'];

        if ($request->hasFile('image')) {
            $uploadedFileUrl = cloudinary()->upload($request->file('image')->getRealPath())->getSecurePath();
            $item->image = $uploadedFileUrl;
        }

        $item->save();

        return response()->json([
            "message" => "item added successfully",
            "data" => $item
        ], 201, [], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = Item::where("id", $id)->first();
        if ($item) {
            $transformedItem = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'image' => $item->image,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
            return response()->json($transformedItem, 200, [], JSON_UNESCAPED_SLASHES);
        } else {
            return response()->json(["message" => "item didn't exist"], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            "name" => 'required|string',
            "price" => 'required|integer',
            "image" => 'sometimes|nullable|image',
        ]);

        $item = Item::where("id", $id)->first();
        if ($item) {
            if ($request->hasFile('image')) {
                $uploadedFileUrl = cloudinary()->upload($request->file('image')->getRealPath())->getSecurePath();
                $imageUrl = $uploadedFileUrl;
            } else {
                $imageUrl = $item->image;
            }

            $item->update([
                'name' => $data['name'],
                'price' => $data['price'],
                'image' => $imageUrl,
            ]);

            return response()->json([
                "message" => "item updated successfully",
                "data" => $item
            ], 200, [], JSON_UNESCAPED_SLASHES);
        }

        return response()->json(["message" => "item didn't exist"], 404);
    }

    /**
     * Remove the specified resource in storage.
     */
    public function destroy($id)
    {
        $item = Item::where("id", $id)->first();
        if ($item) {
            $item->delete();
            return response()->json(["message" => "item was deleted successfully"], 200);
        } else {
            return response()->json(["message" => "item didn't exist"], 404);
        }
    }
}
