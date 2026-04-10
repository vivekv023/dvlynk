<?php

namespace App\Http\Controllers;

use App\Services\AiImageEnhancementService;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

class AiImageEnhancementController extends Controller
{
    protected AiImageEnhancementService $enhancementService;

    public function __construct(AiImageEnhancementService $enhancementService)
    {
        $this->enhancementService = $enhancementService;
        
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), 'ai-image-enhancement')) {
                abort(403, 'This feature requires the AI Image Enhancement add-on.');
            }
            return $next($request);
        });
    }
    
    public function enhance(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,gif,webp|max:10240',
            'auto_enhance' => 'boolean',
            'remove_background' => 'boolean',
            'resize' => 'boolean',
            'width' => 'integer|min:50|max:2000',
            'height' => 'integer|min:50|max:2000',
        ]);

        $image = $request->file('image');
        
        $options = [
            'auto_enhance' => $request->boolean('auto_enhance', true),
            'remove_background' => $request->boolean('remove_background'),
            'resize' => $request->boolean('resize'),
            'width' => $request->input('width', 500),
            'height' => $request->input('height', 500),
        ];

        $result = $this->enhancementService->enhance($image, $options);

        return response()->json($result);
    }

    public function removeBackground(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,gif,webp|max:10240',
        ]);

        $image = $request->file('image');
        $result = $this->enhancementService->removeBackground($image);

        return response()->json($result);
    }

    public function applyFilter(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,gif,webp|max:10240',
            'filter' => 'required|string|in:vivid,warm,cool,BW,soft,dramatic',
        ]);

        $image = $request->file('image');
        $filter = $request->input('filter');
        
        $result = $this->enhancementService->applyFilter($image, $filter);

        return response()->json($result);
    }

    public function cropToCircle(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,gif,webp|max:10240',
        ]);

        $image = $request->file('image');
        $result = $this->enhancementService->cropToCircle($image);

        return response()->json($result);
    }

    public function filters(): JsonResponse
    {
        return response()->json([
            'filters' => AiImageEnhancementService::getAvailableFilters(),
        ]);
    }
}
