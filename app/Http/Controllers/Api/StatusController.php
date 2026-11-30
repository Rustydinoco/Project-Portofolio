<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProjectStatusService;
use Illuminate\Http\JsonResponse;

class StatusController extends Controller
{
    public function __invoke(ProjectStatusService $service): JsonResponse
    {
        return response()->json([
            'projects' => $service->getStatuses(),
        ]);
    }
}
