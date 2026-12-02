<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Menampilkan seluruh data pelanggan
    public function index(Request $request)
    {
        $customers = Customer::with('user')
            ->when($request->search, function ($query, $search) {

                $query->where(function ($q) use ($search) {

                    $q->where('phone', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {

                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pengelola.customers.index', [
            'customers' => $customers,
            'role' => 'pengelola'
        ]);
    }
}
