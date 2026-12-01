<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Service::query();

        if ($request->filled('searchService')) {
            $search = $request->searchService;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $services = $query->latest()->paginate(10);

        return response()->json([
            'message' => 'Services retrieved successfully',
            'data' => $services,
        ], 200);
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json([
            'message' => 'Service retrieved successfully',
            'data' => $service,
        ], 200);
    }

    public function store(ServiceRequest $request): JsonResponse
    {
        $service = Service::create($request->validated());

        return response()->json([
            'message' => 'Service created successfully',
            'data' => $service,
        ], 201);
    }

    public function update(ServiceRequest $request, Service $service): JsonResponse
    {
        $service->update($request->validated());

        return response()->json([
            'message' => 'Service updated successfully',
            'data' => $service,
        ], 200);
    }

    public function destroy(Service $service): JsonResponse|Response
    {
        if ($service->orders()->exists()) {
            return response()->json([
                'message' => 'Service tidak dapat dihapus karena masih digunakan oleh Order.',
            ], 422);
        }

        $service->delete();

        return response()->noContent();
    }
}
