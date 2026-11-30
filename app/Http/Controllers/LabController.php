<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use App\Models\ShortLinkClick;
use App\Rules\SafeExternalUrl;
use App\Services\UserAgentParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LabController extends Controller
{
    private const SESSION_TOKEN_KEY = 'lab_creator_token';

    public function shorten(Request $request): JsonResponse
    {
        if (is_string($request->input('alias'))) {
            $normalizedAlias = strtolower(trim($request->input('alias')));
            $request->merge(['alias' => $normalizedAlias === '' ? null : $normalizedAlias]);
        }

        $validated = $request->validate([
            'url' => ['required', 'string', 'max:2048', new SafeExternalUrl],
            'alias' => ['nullable', 'string', 'min:3', 'max:20', 'alpha_dash:ascii', 'unique:short_links,code'],
        ]);

        $token = $this->resolveCreatorToken($request);
        $code = ! empty($validated['alias'])
            ? $validated['alias']
            : $this->generateUniqueCode();

        $link = ShortLink::create([
            'code' => $code,
            'target_url' => trim($validated['url']),
            'creator_token' => $token,
            'is_seeded' => false,
            'click_count' => 0,
            'expires_at' => now()->addDays(7),
        ]);

        return response()->json([
            'code' => $link->code,
            'short_url' => url('/s/'.$link->code),
            'target_url' => $link->target_url,
            'click_count' => $link->click_count,
        ], 201);
    }

    public function redirect(Request $request, string $code, UserAgentParser $parser): RedirectResponse
    {
        $link = ShortLink::where('code', $code)->first();

        if (! $link || $link->isExpired()) {
            abort(404);
        }

        $uaInfo = $parser->parse($request->userAgent());
        $referer = $request->headers->get('referer');
        $referrerHost = is_string($referer) ? parse_url($referer, PHP_URL_HOST) : null;

        ShortLinkClick::create([
            'short_link_id' => $link->id,
            'device_type' => $uaInfo['device_type'],
            'browser' => $uaInfo['browser'],
            'referrer_host' => is_string($referrerHost) ? Str::limit($referrerHost, 120, '') : null,
            'clicked_at' => now(),
        ]);

        $link->increment('click_count');

        return redirect()->away($link->target_url, 302);
    }

    public function stats(Request $request): JsonResponse
    {
        $token = $this->resolveCreatorToken($request);

        $links = ShortLink::query()
            ->where(function ($query) use ($token): void {
                $query->where('is_seeded', true)
                    ->orWhere('creator_token', $token);
            })
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        $linkIds = $links->pluck('id');

        $recentClicks = ShortLinkClick::query()
            ->with('shortLink:id,code')
            ->whereIn('short_link_id', $linkIds)
            ->orderByDesc('clicked_at')
            ->limit(15)
            ->get()
            ->map(fn (ShortLinkClick $click) => [
                'code' => $click->shortLink?->code,
                'device_type' => $click->device_type,
                'browser' => $click->browser,
                'referrer_host' => $click->referrer_host,
                'clicked_at' => $click->clicked_at?->toIso8601String(),
            ])
            ->values();

        $deviceBreakdown = ShortLinkClick::query()
            ->whereIn('short_link_id', $linkIds)
            ->selectRaw('device_type, COUNT(*) as total')
            ->groupBy('device_type')
            ->pluck('total', 'device_type');

        return response()->json([
            'total_clicks' => (int) $links->sum('click_count'),
            'links' => $links->map(fn (ShortLink $link) => [
                'code' => $link->code,
                'short_url' => url('/s/'.$link->code),
                'target_url' => $link->target_url,
                'click_count' => $link->click_count,
                'is_seeded' => $link->is_seeded,
                'created_at' => $link->created_at?->toIso8601String(),
            ])->values(),
            'recent_clicks' => $recentClicks,
            'device_breakdown' => $deviceBreakdown,
        ]);
    }

    private function resolveCreatorToken(Request $request): string
    {
        $token = $request->session()->get(self::SESSION_TOKEN_KEY);

        if (! is_string($token) || $token === '') {
            $token = Str::random(40);
            $request->session()->put(self::SESSION_TOKEN_KEY, $token);
        }

        return $token;
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = Str::lower(Str::random(6));
        } while (ShortLink::where('code', $code)->exists());

        return $code;
    }
}
