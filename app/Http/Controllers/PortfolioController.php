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
        $radarPosts = array_map(static function (array $post): array {
            unset($post['body_html']);

            return $post;
        }, $radarRepository->all($locale));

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
            'photoUrl' => $this->resolvePhotoUrl($profile, 'photo_path', ['images/profile.jpg', 'images/profile.jpeg', 'images/profile.png', 'images/profile.webp']),
            'pixelPhotoUrl' => $this->resolvePhotoUrl($profile, 'pixel_photo_path', ['images/profile-pixel.png', 'images/profile-pixel.jpg', 'images/profile-pixel.jpeg', 'images/profile-pixel.webp']),
            'radarPosts' => $radarPosts,
            'radarTags' => $allTags,
            'reactedSlugs' => (array) $request->session()->get('radar_reacted', []),
        ]);
    }

    /**
     * @param  array<int, string>  $fallbackCandidates
     */
    private function resolvePhotoUrl(array $profile, string $configKey, array $fallbackCandidates): ?string
    {
        $configured = ltrim(trim((string) ($profile[$configKey] ?? '')), '/');

        if ($configured !== '') {
            return File::exists(public_path($configured)) ? asset($configured) : null;
        }

        foreach ($fallbackCandidates as $candidate) {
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

    public function printPortfolio(Request $request, TechRadarRepository $radarRepository): View
    {
        $requestedLocale = $request->query('lang');
        $locale = is_string($requestedLocale) && in_array($requestedLocale, SetLocale::SUPPORTED, true)
            ? $requestedLocale
            : app()->getLocale();

        app()->setLocale($locale);

        $profile = config('portfolio.profile', []);
        $projects = config('portfolio.projects', []);
        $siteUrl = rtrim((string) ($profile['site_url'] ?? 'https://bilalachmad.my.id'), '/');
        $photoUrl = $this->resolvePhotoUrl($profile, 'photo_path', ['images/profile.jpg', 'images/profile.jpeg', 'images/profile.png', 'images/profile.webp']);
        $radarPosts = array_map(static function (array $post): array {
            unset($post['body_html']);

            return $post;
        }, $radarRepository->all($locale));

        return view('portfolio.print', [
            'locale' => $locale,
            'profile' => $profile,
            'projects' => $projects,
            'siteUrl' => $siteUrl,
            'photoUrl' => $photoUrl,
            'radarPosts' => $radarPosts,
        ]);
    }
}
