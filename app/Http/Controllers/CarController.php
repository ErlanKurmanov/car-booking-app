<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetAvailableCarsRequest;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Http\JsonResponse;

class CarController extends Controller
{
    public function index(GetAvailableCarsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $cars = Car::query()
            ->with(['driver', 'category'])
            ->allowedForUser($user)
            ->availableBetween($data['start_time'], $data['end_time']);

        if ($request->filled('model')) {
            $cars->where('model', 'like', '%' . $data['model'] . '%');
        }

        if ($request->filled('category_id')) {
            $cars->where('comfort_category_id', $data['category_id']);
        }

        return response()->json([
            'data' => CarResource::collection($cars->get())
        ]);
    }
}
