<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->with('service')->latest()->get();
        return view('user.order-history', compact('orders'));
    }

    public function create(Request $request)
    {
        $serviceId = $request->query('service_id');
        $service = $serviceId ? Service::findOrFail($serviceId) : Service::where('is_active', true)->first();
        
        if (!$service) {
            return redirect()->route('services')->with('error', 'No services available');
        }
        
        return view('user.order-form', compact('service'));
    }

    public function store(Request $request)
    {
        // Debug: Log the request data
        \Log::info('Order submission', [
            'has_file' => $request->hasFile('design_image'),
            'file_valid' => $request->hasFile('design_image') ? $request->file('design_image')->isValid() : false,
            'all_files' => $request->allFiles()
        ]);
        
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'service_name' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'design_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $service = Service::findOrFail($validated['service_id']);
        
        // Use the service_name from the form if provided, otherwise use the database service name
        if (empty($validated['service_name'])) {
            $validated['service_name'] = $service->name;
        }
        
        $validated['total_price'] = $service->price * $validated['quantity'];
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        // Handle image upload
        if ($request->hasFile('design_image') && $request->file('design_image')->isValid()) {
            $imagePath = $request->file('design_image')->store('orders', 'public');
            $validated['image'] = $imagePath;
            
            \Log::info('Image uploaded', ['path' => $imagePath]);
        }
        
        // Remove design_image from validated array since database column is 'image'
        unset($validated['design_image']);

        $order = Order::create($validated);
        
        \Log::info('Order created', ['order_id' => $order->id, 'has_image' => $order->image !== null]);
        
        return redirect()->route('order.history')->with('success', 'Order placed successfully!');
    }
}
