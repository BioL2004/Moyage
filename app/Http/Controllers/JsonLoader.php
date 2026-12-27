<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class JsonLoader extends Controller
{
    /**
     * Lädt eine Map-Datei und gibt sie als JSON-Response aus.
     * * @param string $name
     * @return JsonResponse
     */
    public function getMap(string $name): JsonResponse
    {
        $data = $this->loadMapData($name);

        if (empty($data)) {
            return response()->json(['error' => 'Map not found'], 404);
        }

        return response()->json($data);
    }

    /**
     * Lädt spezifische JSON-Datei eines Bundeslandes
     *
     * @param string $id
     * @return JsonResponse
     */

    public function getGermanyRegion(string $id): JsonResponse
    {
        $fileName = basename(strtolower($id));

        if (!str_ends_with($fileName, '.json')) {
            $fileName .= '.json';
        }

        $path = resource_path("json/regions/germany/germany/{$fileName}");

        if (!File::exists($path)) {
            return response()->json([
                'error' => 'Region nicht gefunden',
                'searched_path' => $path,
            ], 404);
        }

        $fileContent = File::get($path);

        return Response::json(json_decode($fileContent, true));
    }

    /**
     * * @param string $name
     * @return array
     */
    private function loadMapData(string $name): array
    {
        $basePath = resource_path("json/regions/germany");

        if (str_contains($name, '..')) {
            Log::warning("Sicherheitswarnung: Unzulässiger Pfad-Versuch für Map: " . $name);
            return [];
        }

        $path = "{$basePath}/{$name}.json";

        if (!File::exists($path)) {
            Log::error("Map file not found: " . $path);
            return [];
        }

        $content = File::get($path);

        return json_decode($content, true) ?? [];
    }
}
