<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'service'])->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'service']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['user', 'service']);
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'quantity' => 'nullable|integer|min:1',
            'total_price' => 'nullable|numeric|min:0',
            'width' => 'nullable|string',
            'height' => 'nullable|string',
            'material_used' => 'nullable|string',
            'order_details' => 'nullable|string',
            'notes' => 'nullable|string',
            'design_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'remove_image' => 'nullable|boolean'
        ]);

        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image) {
            if ($order->image) {
                \Storage::disk('public')->delete($order->image);
                $validated['image'] = null;
            }
        }

        // Handle new image upload
        if ($request->hasFile('design_image') && $request->file('design_image')->isValid()) {
            // Delete old image if exists
            if ($order->image) {
                \Storage::disk('public')->delete($order->image);
            }
            
            $imagePath = $request->file('design_image')->store('orders', 'public');
            $validated['image'] = $imagePath;
        }
        
        // Remove design_image from validated array since database column is 'image'
        unset($validated['design_image']);
        unset($validated['remove_image']);

        $order->update($validated);
        return redirect()->route('admin.orders.index')->with('success', 'Order updated successfully');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully');
    }
}
