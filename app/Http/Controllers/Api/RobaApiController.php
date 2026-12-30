<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RobaResource;
use App\Models\Roba;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class RobaApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Roba::query()
            ->with('magacinRobas')
            ->orderBy('naziv');

        $search = trim($request->string('q')->toString());
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('naziv', 'like', "%{$search}%")
                    ->orWhere('sifra', 'like', "%{$search}%");
            });
        }

        return RobaResource::collection($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sifra' => ['required', 'string', 'max:50', 'unique:robas,sifra'],
            'naziv' => ['required', 'string', 'max:150'],
            'opis' => ['nullable', 'string'],
            'cena' => ['required', 'numeric', 'min:0'],
            'rok_trajanja' => ['nullable', 'date'],
            'min_kolicina' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['min_kolicina'] = $validated['min_kolicina'] ?? 10;

        $roba = Roba::create($validated);
        $roba->load('magacinRobas');

        return (new RobaResource($roba))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Roba $roba): RobaResource
    {
        $roba->load('magacinRobas');

        return new RobaResource($roba);
    }

    public function update(Request $request, Roba $roba): RobaResource
    {
        $validated = $request->validate([
            'sifra' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('robas', 'sifra')->ignore($roba->id)],
            'naziv' => ['sometimes', 'required', 'string', 'max:150'],
            'opis' => ['nullable', 'string'],
            'cena' => ['sometimes', 'required', 'numeric', 'min:0'],
            'rok_trajanja' => ['nullable', 'date'],
            'min_kolicina' => ['nullable', 'integer', 'min:0'],
        ]);

        $roba->update($validated);
        $roba->load('magacinRobas');

        return new RobaResource($roba);
    }

    public function destroy(Roba $roba): Response|JsonResponse
    {
        if ($roba->stavkaTransakcijes()->exists()) {
            return response()->json([
                'message' => 'Artikal ne može biti obrisan jer učestvuje u postojećim transakcijama.',
            ], Response::HTTP_CONFLICT);
        }

        $roba->magacinRobas()->delete();
        $roba->delete();

        return response()->noContent();
    }
}
