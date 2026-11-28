<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\OperationType;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Public property listing with filters by operation and type.
     */
    public function index(Request $request): View
    {
        // Filters are resolved against the database by code, so an unknown or
        // outdated value in the query string is ignored instead of failing.
        $operationType = OperationType::where('code', $this->filter($request, 'operacion'))->first();
        $propertyType = PropertyType::where('code', $this->filter($request, 'tipo'))->first();

        // Every filter is optional. whereRelation() generates an EXISTS subquery,
        // so a property matches through any of its operations without duplicating
        // rows, which would break both the results and the paginator count.
        $properties = Property::query()
            ->with([
                'propertyType',
                'images',
                'propertyFeatures',
                'operations.operationType',
                'operations.propertyStatus',
            ])
            ->when($operationType?->id, fn ($query, $id) => $query->whereRelation('operations', 'operation_type_id', $id))
            ->when($propertyType?->id, fn ($query, $id) => $query->where('property_type_id', $id))
            ->latest()
            ->paginate(9)
            // Keeps the active filters in the pagination links.
            ->withQueryString();

        // The filters swap the results in place, so those requests only need the
        // component instead of the whole page.
        if ($request->header('X-Partial') === 'listing') {
            // Keep dev tooling (debugbar) from injecting its assets into the fragment.
            if (function_exists('debugbar')) {
                debugbar()->disable();
            }

            return view('components.site.property-results', ['properties' => $properties]);
        }

        return view('site.properties.index', [
            'properties' => $properties,
            'operationTypes' => OperationType::orderBy('name')->get(['code', 'name']),
            'propertyTypes' => PropertyType::orderBy('name')->get(['code', 'name']),
            'filters' => [
                'operacion' => $operationType?->code,
                'tipo' => $propertyType?->code,
            ],
        ]);
    }

    /**
     * Public property detail page.
     */
    public function show(Property $property): View
    {
        $property->load([
            'propertyType',
            'images' => fn ($query) => $query->orderBy('sort_order'),
            'propertyFeatures',
            'operations.operationType',
            'operations.propertyStatus',
        ]);

        return view('site.properties.show', ['property' => $property]);
    }

    /**
     * Read a filter from the query string, ignoring arrays and empty values.
     */
    private function filter(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) && $value !== '' ? $value : null;
    }
}
