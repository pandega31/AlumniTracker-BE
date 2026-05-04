<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Job\StoreJobRequest;
use App\Http\Requests\Job\UpdateJobRequest;
use App\Models\Job;
use Illuminate\Http\Request;

class JobApiController extends Controller
{
    public function index()
    {
        return response()->json(Job::latest()->paginate(20));
    }

    public function show(Job $job)
    {
        return response()->json($job);
    }

    public function store(StoreJobRequest $request)
    {
        $job = Job::create(array_merge($request->validated(), ['alumni_id' => $request->user()->id]));

        return response()->json($job, 201);
    }

    public function update(UpdateJobRequest $request, Job $job)
    {
        if ($job->alumni_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $job->update($request->validated());

        return response()->json($job);
    }

    public function destroy(Request $request, Job $job)
    {
        if ($job->alumni_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $job->delete();

        return response()->json(null, 204);
    }
}
