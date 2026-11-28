@props(['properties'])

@if ($properties->isEmpty())
    <div class="rounded-4xl border border-dashed border-line px-6 py-16 text-center">
        <p class="font-medium">No encontramos propiedades con esos filtros</p>
        <p class="mt-1 text-sm text-ink-muted">
            Probá con otra combinación de operación o tipo.
        </p>

        <a href="{{ route('site.properties.index') }}" data-listing-link class="btn mt-6">
            Ver todas las propiedades
        </a>
    </div>
@else
    <div class="[&>*]:mb-5 sm:columns-2 lg:columns-3">
        @foreach ($properties as $property)
            {{-- Staggered ratios keep the masonry rhythm used on the home page. --}}
            <x-site.property-card
                :property="$property"
                :ratio="match (true) {
                    $loop->index % 6 === 1 => 'aspect-[3/4]',
                    $loop->index % 6 === 2 => 'aspect-square',
                    $loop->index % 6 === 3 => 'aspect-square',
                    $loop->index % 6 === 5 => 'aspect-[3/4]',
                    default => 'aspect-[4/5]',
                }"
                class="break-inside-avoid"
            />
        @endforeach
    </div>

    @if ($properties->hasPages())
        <nav class="mt-12 flex items-center justify-between gap-4 border-t border-line pt-6 text-sm" aria-label="Paginación de propiedades">
            @if ($properties->onFirstPage())
                <span class="text-ink-muted/50">Anterior</span>
            @else
                <a href="{{ $properties->previousPageUrl() }}" rel="prev" data-listing-link data-scroll="true" class="transition-colors hover:text-ink-muted">
                    Anterior
                </a>
            @endif

            <span class="text-ink-muted">
                Página {{ $properties->currentPage() }} de {{ $properties->lastPage() }}
            </span>

            @if ($properties->hasMorePages())
                <a href="{{ $properties->nextPageUrl() }}" rel="next" data-listing-link data-scroll="true" class="transition-colors hover:text-ink-muted">
                    Siguiente
                </a>
            @else
                <span class="text-ink-muted/50">Siguiente</span>
            @endif
        </nav>
    @endif
@endif
