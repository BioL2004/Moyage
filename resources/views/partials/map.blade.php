@props(['name'])

@php
    $jsonLoader = app(\App\Http\Controllers\JsonLoader::class);

    $basePath = resource_path("json/regions");
    $path = "{$basePath}/{$name}.json";

    $mapData = [];
    if (\Illuminate\Support\Facades\File::exists($path) && !str_contains($name, '..')) {
        $mapData = json_decode(\Illuminate\Support\Facades\File::get($path), true) ?? [];
    }
@endphp

<div class="map-container" data-map="{{ $name }}">
    @if(!empty($mapData))
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="{{ $mapData['metadata']['viewBox'] ?? '0 0 600 800' }}"
            width="100%"
            height="100%"
        >
            <g class="map-regions">
                @foreach($mapData['regions'] as $key => $region)
                    <path
                        id="{{ $key }}"
                        name="{{ $region['name'] }}"
                        class="region-path"
                        d="{{ $region['data'] }}"
                        style="cursor: pointer;"
                    />
                @endforeach
            </g>
        </svg>
    @else
        <div class="alert alert-danger">Karte "{{ $name }}" konnte nicht geladen werden.</div>
    @endif
</div>
