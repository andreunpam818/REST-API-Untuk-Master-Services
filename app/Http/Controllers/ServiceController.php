<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'services' => Service::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('services.create');
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        try {
            Service::create($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Service gagal ditambahkan. Silakan coba lagi.');
        }

        return redirect()->route('services.index')->with('success', 'Service berhasil ditambahkan.');
    }

    public function show(Service $service): View
    {
        return view('services.show', ['service' => $service]);
    }

    public function edit(Service $service): View
    {
        return view('services.edit', ['service' => $service]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        try {
            $service->update($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Service gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->route('services.index')->with('success', 'Service berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->orders()->exists()) {
            return redirect()->route('services.index')->with('error', 'Service tidak dapat dihapus karena masih digunakan oleh Order.');
        }

        try {
            $service->delete();
        } catch (QueryException $exception) {
            report($exception);

            return redirect()->route('services.index')->with('error', 'Service gagal dihapus. Silakan coba lagi.');
        }

        return redirect()->route('services.index')->with('success', 'Service berhasil dihapus.');
    }
}
