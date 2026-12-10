<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLicorRequest;
use App\Http\Requests\UpdateLicorRequest;
use App\Http\Resources\LicorResource;
use App\Models\Licor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LicorController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $licores = Licor::query()->latest('id')->paginate(10);

        return LicorResource::collection($licores);
    }

    public function store(StoreLicorRequest $request): JsonResponse
    {
        $licor = Licor::create($request->validated());

        return (new LicorResource($licor))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Licor $licor): LicorResource
    {
        return new LicorResource($licor);
    }

    public function update(UpdateLicorRequest $request, $id): JsonResponse
{
    $licor = Licor::findOrFail($id);
    $licor->update($request->validated());

    return response()->json([
        'data' => new LicorResource($licor->fresh()),
    ], 200);
}


    public function destroy(Licor $licor): JsonResponse
    {
        $licor->delete();

        return response()->json([
            'message' => 'Licor eliminado correctamente.',
        ], 200);
    }
}
