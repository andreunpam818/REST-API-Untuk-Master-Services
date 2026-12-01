<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $search = $filters['search'] ?? null;
        $status = $filters['status'] ?? null;

        $query = Order::query();

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('customer', function ($customerQuery) use ($search) {
                $customerQuery->where('name', 'like', "%{$search}%");
            });
        }

        $totalOrders = (clone $query)->count();
        $totalAmount = (clone $query)->sum('total_price');

        $orders = (clone $query)
            ->with(['customer', 'service'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $status_data = Order::STATUSES;

        return view('order.index', compact(
            'orders',
            'search',
            'status',
            'status_data',
            'totalOrders',
            'totalAmount'
        ));
    }

    public function create(): View
    {
        return view('order.create', [
            'customers' => Customer::query()->orderBy('name')->get(),
            'services' => Service::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, OrderService $orderService): RedirectResponse
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:255', 'unique:orders,order_number'],
            'order_date' => ['required', 'date'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')->where('status', Service::STATUS_ACTIVE)],
            'total_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $customer = Customer::findOrFail($validated['customer_id']);

        unset($validated['customer_id']);
        $orderService->createOrder($customer, $validated);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        return view('order.show', ['order' => $order->load(['customer', 'approver', 'service'])]);
    }

    public function edit(Order $order): View
    {
        return view('order.edit', [
            'order' => $order,
            'customers' => Customer::query()->orderBy('name')->get(),
            'services' => Service::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $orderService->updateOrder($order, $this->validatedOrderData($request, $order));

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function approve(Order $order, OrderService $orderService): RedirectResponse
    {
        $orderService->approveOrder($order, auth()->id());

        return redirect()->route('orders.index')->with('success', 'order berhasil di upprove.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order berhasil di hapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedOrderData(Request $request, ?Order $order = null): array
    {
        return $request->validate([
            'order_number' => ['required', 'string', 'max:255', Rule::unique('orders', 'order_number')->ignore($order?->id)],
            'order_date' => ['required', 'date'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'service_id' => [
                'required',
                'integer',
                Rule::exists('services', 'id')->where(
                    fn ($query) => $query->where('status', Service::STATUS_ACTIVE)->orWhere('id', $order?->service_id)
                ),
            ],
            'total_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);
    }
}
