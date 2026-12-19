<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreDeskRequest;
use App\Http\Resources\DeskResource;
use App\Models\Desk;
use Illuminate\Http\Request;

class DeskApiController extends Controller
{
    public function index()
    {
        $desks = Desk::query()->latest()->paginate(10);

        return DeskResource::collection($desks); // 200 + pagination meta/links
    }

    public function store(StoreDeskRequest $request)
    {
        $desk = Desk::create($request->validated());

        return (new DeskResource($desk))
            ->response()
            ->setStatusCode(201); // 201 Created
    }

    public function show(Desk $desk)
    {
        return new DeskResource($desk); // 200 OK (404 if missing)
    }

    public function update(Request $request, Desk $desk)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'status' => ['sometimes', 'nullable', 'string', 'max:50'],
        ]);

        $desk->update($validated);

        return new DeskResource($desk); // 200 OK
    }

    public function destroy(Desk $desk)
    {
        $desk->delete();

        return response()->noContent(); // 204 No Content
    }
}
