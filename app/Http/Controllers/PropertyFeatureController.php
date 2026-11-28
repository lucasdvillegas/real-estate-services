<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyFeatureRequest;
use App\Models\PropertyFeature;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PropertyFeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return Inertia::render('PropertyFeature/Index', [
            'propertyFeatures' => PropertyFeature::latest()->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('PropertyFeature/Create', [
            'icons' => $this->iconOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyFeatureRequest $request): RedirectResponse
    {
        PropertyFeature::create(
            $request->validated()
        );

        return redirect()
            ->route('propertyFeatures.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PropertyFeature $propertyFeature): Response
    {
        return Inertia::render('PropertyFeature/Update', [
            'propertyFeature' => $propertyFeature,
            'icons' => $this->iconOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyFeatureRequest $request, PropertyFeature $propertyFeature): RedirectResponse
    {
        $propertyFeature->update(
            $request->validated()
        );

        return redirect()
            ->route('propertyFeatures.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PropertyFeature $propertyFeature): RedirectResponse
    {
        if ($propertyFeature->isInUse()) {
            return redirect()
                ->route('propertyFeatures.index')
                ->with('error', 'No se puede eliminar la característica porque está asignada a una o más propiedades.');
        }

        $propertyFeature->delete();

        return redirect()
            ->route('propertyFeatures.index')
            ->with('success', 'Característica eliminada correctamente.');
    }

    /**
     * Icons offered by the panel picker.
     */
    private function iconOptions(): array
    {
        return collect(config('feature-icons'))
            ->map(fn (string $label, string $name) => ['name' => $name, 'label' => $label])
            ->values()
            ->all();
    }
}
