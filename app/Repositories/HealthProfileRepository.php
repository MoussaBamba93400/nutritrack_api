<?php 

namespace App\Repositories;

use App\Models\HealthProfile;

class HealthProfileRepository
{
    public function index()
    {
        return HealthProfile::all();
    }

    public function showByUserId($id)
    {
        return HealthProfile::where('user_id', $id)->first();
    }

    public function store(array $data)
    {
        return HealthProfile::create($data);
    }
    
    public function update(array $data, $id)
    {
        $profile = HealthProfile::findOrFail($id);
        $profile->update($data);
        return $profile->fresh();
    }

    public function delete($id)
    {
        return HealthProfile::where('id', $id)->delete();
    }
}