<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\OrderItem;

class FoodSystemController extends Controller
{
    public function saveItemData(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name_items'   => 'required|string|max:25',
            'price_items'  => 'required|numeric',
            'image_items'  => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        $imagePath = $request->file('image_items')->store('item_images', 'public');

        // Create a new item record
        Item::create([
            'name_items'  => $request->input('name_items'),
            'price_items' => $request->input('price_items'),
            'image_items' => $imagePath,
        ]);

        return redirect()->route('show.item')->with('success', 'Item saved successfully!');
    }

    public function showFoodData()
    {
        $items = Item::all();
        return view('Food_system.showFood', compact('items'));
    }
    public function showItemData($id)
    {
        $item_show = Item::find($id);
        return view('Food_system.showItem', compact('item_show'));

    }
    public function deleteItemData($id)
    {
        $item = Item::find($id);
        if ($item) {
            // Build the full path to the image file
            $imagePath = public_path('storage/' . $item->image_items);
            // Delete the image file if it exists
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $item->delete();
            return redirect()->route('show.item')->with('success', 'Item deleted successfully!');
        }
        echo "Item not found.";
    }

    public function showCustomerData($id)
    {
        // $items = Item::all();
        // return view('Food_system.customer',compact('items'));
        return view('Food_system.customer', [
        'items' => Item::all(),
        'preselectedItemId' => $id // The ID you want to preselect
    ]);
    }

    public function saveCustomerData(Request $request)
    {
        // Validate the request data
        $request->validate([
            'customer_name' => 'required|string|max:50',
            'phone'         => 'required|string|max:25',
            'item_id'       => 'required|exists:items,id',
            'amount'        => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:1',
        ]);

        // Create a new order item record
        $orderItems = OrderItem::create([
            'customer_name' => $request->input('customer_name'),
            'phone'         => $request->input('phone'),
            'item_id'       => $request->input('item_id'),
            'amount'        => $request->input('amount'),
            'quantity'      => $request->input('quantity'),
        ]);
        
        $items = Item::findOrFail($request->input('item_id'));

        return view('Food_system.showOrder',[
            'orderItems' => $orderItems,
            'items' => $items
        ])->with('success', 'Order placed successfully!');
    }
}

