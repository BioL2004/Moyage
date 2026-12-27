<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;

class SVGController extends Controller
{
    public function showSvg(): View
    {
        $path = resource_path("json/regions/germany/germany.json");
        $regions = [];

        if (File::exists($path)) {
            $content = File::get($path);
            // Nutze die PHP-Standardfunktion json_decode
            $regions = json_decode($content, true) ?: [];
        }

        // SVG-Daten vorbereiten
        $svgData = [
            // Nutze asset() für öffentliche Dateien in /public/images/
            'svgPath' => asset('images/interactive-map.svg'),
            'regions' => $regions,
        ];

        return view('map.svg_view', compact('svgData'));
    }
}
