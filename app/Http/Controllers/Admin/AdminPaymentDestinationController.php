<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentDestination;
use Illuminate\Http\Request;

class AdminPaymentDestinationController extends Controller
{
    public function index()
    {
        $destinations = PaymentDestination::query()
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.payment_destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.payment_destinations.form', ['destination' => new PaymentDestination()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:bank,ewallet'],
            'name' => ['required', 'string', 'max:120'],
            'account_name' => ['required', 'string', 'max:120'],
            'account_number' => ['required', 'string', 'max:64'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        PaymentDestination::create($data);

        return redirect()->route('payment-destinations.index')->with('success', 'Tujuan pembayaran ditambahkan.');
    }

    public function edit(PaymentDestination $payment_destination)
    {
        return view('admin.payment_destinations.form', ['destination' => $payment_destination]);
    }

    public function update(Request $request, PaymentDestination $payment_destination)
    {
        $data = $request->validate([
            'type' => ['required', 'in:bank,ewallet'],
            'name' => ['required', 'string', 'max:120'],
            'account_name' => ['required', 'string', 'max:120'],
            'account_number' => ['required', 'string', 'max:64'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $payment_destination->update($data);

        return redirect()->route('payment-destinations.index')->with('success', 'Tujuan pembayaran diperbarui.');
    }

    public function destroy(PaymentDestination $payment_destination)
    {
        $payment_destination->delete();

        return back()->with('success', 'Tujuan pembayaran dihapus.');
    }
}
