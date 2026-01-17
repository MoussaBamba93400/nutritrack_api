<?php 

namespace App\Http\Controllers;

use App\Services\HealthProfileService;
use App\Http\Requests\HealthProfileRequest;
use Illuminate\Http\JsonResponse;
use App\Enums\HttpStatusCode;

class HealthProfileController extends Controller
{
    public function __construct(private HealthProfileService $healthProfileService)
    {
        $this->healthProfileService = $healthProfileService;
    }

    public function store(HealthProfileRequest $request): JsonResponse
    {
        dd('here');
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        
        $profile = $this->healthProfileService->store($data);
        
        return response()->json([
            'message' => 'Profil de santé créé avec succès',
            'data' => $profile
        ], HttpStatusCode::HTTP_CREATED);
    }

    public function show(): JsonResponse
    {
        $profile = $this->healthProfileService->showByUserId(auth()->id());
        
        if (!$profile) {
            return response()->json([
                'message' => 'Profil de santé non trouvé'
            ], HttpStatusCode::HTTP_NOT_FOUND);
        }
        
        return response()->json([
            'data' => $profile
        ], HttpStatusCode::HTTP_OK);
    }

    public function update(HealthProfileRequest $request): JsonResponse
    {
        $profile = $this->healthProfileService->showByUserId(auth()->id());
        
        if (!$profile) {
            return response()->json([
                'message' => 'Profil de santé non trouvé'
            ], HttpStatusCode::HTTP_NOT_FOUND);
        }
        
        $updated = $this->healthProfileService->update($request->validated(), $profile->id);
        
        return response()->json([
            'message' => 'Profil de santé mis à jour avec succès',
            'data' => $updated
        ], HttpStatusCode::HTTP_OK);
    }

    public function delete(): JsonResponse
    {
        $profile = $this->healthProfileService->showByUserId(auth()->id());
        
        if (!$profile) {
            return response()->json([
                'message' => 'Profil de santé non trouvé'
            ], HttpStatusCode::HTTP_NOT_FOUND);
        }
        
        $this->healthProfileService->delete($profile->id);
        
        return response()->json([
            'message' => 'Profil de santé supprimé avec succès'
        ], HttpStatusCode::HTTP_OK);
    }
}