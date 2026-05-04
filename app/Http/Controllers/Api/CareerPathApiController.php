<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CareerPath;
use Illuminate\Http\Request;

class CareerPathApiController extends Controller
{
    public function index()
    {
        return response()->json(
            CareerPath::query()
                ->with(['steps', 'user.alumniProfile'])
                ->latest()
                ->paginate(20)
        );
    }

    public function show(CareerPath $careerPath)
    {
        $careerPath->load(['steps', 'user.alumniProfile']);

        return response()->json($careerPath);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $career = CareerPath::create(array_merge($data, ['user_id' => $request->user()->id]));

        return response()->json($career, 201);
    }
}
