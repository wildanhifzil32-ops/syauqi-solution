<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Order;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    // Menampilkan semua pengiriman
    public function index()
    {
        $shipments = Shipment::with('order.user')
            ->latest()
            ->paginate(10);

        return view('admin.shipments.index', [
            'shipments' => $shipments,
            'role' => 'admin'
        ]);
    }

    // Menampilkan detail pengiriman
    public function show(Shipment $shipment)
    {
        $shipment->load('order.user', 'order.items');

        return view('admin.shipments.show', [
            'shipment' => $shipment,
            'role' => 'admin'
        ]);
    }

    // Membuat pengiriman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id|unique:shipments,order_id',
            'courier' => 'required|string|max:255',
            'tracking_number' => 'nullable|string|max:255',
            'status' => 'required|in:Menunggu Pengiriman,Dikirim,Dalam Perjalanan,Diterima',
            'notes' => 'nullable|string|max:1000',
        ]);

        Shipment::create($validated);

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Data pengiriman berhasil dibuat!');
    }

    // Memperbarui pengiriman

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'courier' => 'required|string|max:255',
            'tracking_number' => 'nullable|string|max:255',
            'status' => 'required|in:Menunggu Pengiriman,Dikirim,Dalam Perjalanan,Diterima',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Otomatis mencatat tanggal pengiriman
        if (
            in_array($validated['status'], ['Dikirim', 'Dalam Perjalanan', 'Diterima'])
            && !$shipment->shipped_at
        ) {
            $validated['shipped_at'] = now();
        }

        // Otomatis mencatat tanggal diterima
        if (
            $validated['status'] === 'Diterima'
            && !$shipment->delivered_at
        ) {
            $validated['delivered_at'] = now();
        }

        $shipment->update($validated);

        return redirect()
            ->route('admin.shipments.show', $shipment->id)
            ->with('success', 'Data pengiriman berhasil diperbarui!');
    }

    // Menghapus pengiriman
    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Data pengiriman berhasil dihapus!');
    }
}
