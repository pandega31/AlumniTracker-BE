<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webinar\StoreWebinarRequest;
use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebinarApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Webinar::query()
                ->with('creator')
                ->withCount('registrations')
                ->latest()
                ->paginate(20)
        );
    }

    public function show(Webinar $webinar)
    {
        $webinar->load('creator')->loadCount('registrations');

        return response()->json($webinar);
    }

    public function store(StoreWebinarRequest $request)
    {
        $validated = $request->validated();

        $webinar = Webinar::create(array_merge($validated, [
            'created_by' => $request->user()->id,
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(6)),
        ]));

        return response()->json($webinar, 201);
    }

    public function destroy(Request $request, Webinar $webinar)
    {
        if ($webinar->created_by !== $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $webinar->delete();

        return response()->json(null, 204);
    }
}
