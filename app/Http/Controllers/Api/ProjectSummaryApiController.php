<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ProjectMetricsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectSummaryApiController extends Controller
{
    public function __construct(
        private readonly ProjectMetricsService $metricsService
    ) {}

    public function show(Request $request, Project $project): JsonResponse
    {
        if ($request->user() && $request->user()->cannot('view', $project)) {
            abort(403, 'Acesso não autorizado a este projeto.');
        }

        return response()->json([
            'id' => $project->id,
            'title' => $project->title,
            'status' => $project->status,
            'progress' => $project->progressPercentage(),
            'indicators' => $this->metricsService->getProjectIndicators($project),
        ]);
    }
}
