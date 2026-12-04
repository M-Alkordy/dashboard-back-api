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
                'image_url' => $item->image_url,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });
        return response()->json($items , 201);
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
        if ($data["image"]) {
            $image = $data["image"];
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $item->image = $imageName;
        }
        $item->save();
        return response()->json(["message" => "item add successfully"], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = Item::where("id" , $id)->first();
        if ($item) {
            $transformedCategory = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'image_url' => $item->image_url,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
            return response()->json($transformedCategory , 201);
        } else {
            return response()->json(["message" => "item didn't exist"], 401);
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
        $item = Item::where("id" , $id)->first();
        if ($item) {
            if (isset($data["image"])) {
                $image = $data["image"];
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $image = $imageName;
            } else {
                $image = $item->image;
            }
            $item->update([
                'name' => $data['name'],
                'price' => $data['price'],
                'image' => $image,
            ]);
            return response()->json(["message" => "item update successfully"], 201);
        }
        return response()->json(["message" => "item didn't exist"], 401);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Item::where("id" , $id)->first();
        if ($item) {
            $item->delete();
            return response()->json(["message" => "item was deleted successfully"], 201);
        } else {
            return response()->json(["message" => "item didn't exist"], 401);
        }
    }
}
