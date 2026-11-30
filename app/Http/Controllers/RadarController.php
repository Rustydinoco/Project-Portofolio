<?php

namespace App\Http\Controllers;

use App\Models\RadarReaction;
use App\Services\TechRadarRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RadarController extends Controller
{
    public function show(string $slug, TechRadarRepository $repository, Request $request): View
    {
        $locale = app()->getLocale();
        $post = $repository->findBySlug($slug, $locale);

        if ($post === null) {
            abort(404);
        }

        $reactedSlugs = (array) $request->session()->get('radar_reacted', []);

        return view('radar.show', [
            'post' => $post,
            'locale' => $locale,
            'hasReacted' => in_array($slug, $reactedSlugs, true),
        ]);
    }

    public function react(string $slug, TechRadarRepository $repository, Request $request): JsonResponse
    {
        $post = $repository->findBySlug($slug, app()->getLocale());

        if ($post === null) {
            abort(404);
        }

        $reactedSlugs = (array) $request->session()->get('radar_reacted', []);
        $reaction = RadarReaction::firstOrCreate(
            ['slug' => $slug],
            ['insightful_count' => 0],
        );

        if (! in_array($slug, $reactedSlugs, true)) {
            $reaction->increment('insightful_count');
            $reaction->refresh();
            $reactedSlugs[] = $slug;
            $request->session()->put('radar_reacted', $reactedSlugs);
        }

        return response()->json([
            'slug' => $slug,
            'insightful_count' => $reaction->insightful_count,
            'reacted' => true,
        ]);
    }
}
