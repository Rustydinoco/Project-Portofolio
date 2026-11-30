<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Services\TechRadarRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    public function index(Request $request, TechRadarRepository $radarRepository): View
    {
        $locale = app()->getLocale();
        $profile = config('portfolio.profile', []);
        $projects = config('portfolio.projects', []);
        $cvPath = (string) ($profile['cv_path'] ?? '');
        $radarPosts = $radarRepository->all($locale);

        $allTags = collect($radarPosts)
            ->flatMap(fn (array $post) => $post['tags'])
            ->unique()
            ->values()
            ->all();

        return view('portfolio.index', [
            'locale' => $locale,
            'profile' => $profile,
            'projects' => $projects,
            'cvAvailable' => $cvPath !== '' && File::exists($cvPath),
            'photoUrl' => $this->resolvePhotoUrl($profile),
            'radarPosts' => $radarPosts,
            'radarTags' => $allTags,
            'reactedSlugs' => (array) $request->session()->get('radar_reacted', []),
        ]);
    }

    private function resolvePhotoUrl(array $profile): ?string
    {
        $configured = ltrim(trim((string) ($profile['photo_path'] ?? '')), '/');

        if ($configured !== '') {
            return File::exists(public_path($configured)) ? asset($configured) : null;
        }

        foreach (['images/profile.jpg', 'images/profile.jpeg', 'images/profile.png', 'images/profile.webp'] as $candidate) {
            if (File::exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        return null;
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        $resolved = in_array($locale, SetLocale::SUPPORTED, true) ? $locale : 'id';
        $request->session()->put('locale', $resolved);

        return redirect()->back(fallback: route('portfolio.index'));
    }

    public function downloadCv(): BinaryFileResponse
    {
        $cvPath = (string) config('portfolio.profile.cv_path', '');

        if ($cvPath === '' || ! File::exists($cvPath)) {
            abort(404);
        }

        return response()->download($cvPath, 'CV-Internship-Portfolio.pdf');
    }
}
