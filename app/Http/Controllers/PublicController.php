<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $orderLocations = Order::query()
            ->with('service:id,category')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['longitude', 'latitude', 'service_id'])
            ->map(fn (Order $order) => [
                'longitude' => (float) $order->longitude,
                'latitude' => (float) $order->latitude,
                'category' => $order->service?->category,
            ])
            ->values();

        return view('public.home', [
            'services' => Service::orderBy('category')->orderBy('name')->get(),
            'orderLocations' => $orderLocations,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'address' => 'required|string',
            'service_id' => 'required|exists:services,id',
            'complaint' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);
        $service = Service::findOrFail($data['service_id']);
        $data['order_code'] = 'SID-' . now()->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $data['estimated_price'] = $service->estimated_price;
        $data['status'] = 'pending';
        Order::create($data);
        return redirect('/')->with('success', 'Order berhasil dikirim. Kode order Anda akan dikonfirmasi melalui WhatsApp.');
    }
}
