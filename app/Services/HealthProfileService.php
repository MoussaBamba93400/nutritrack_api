<?php

namespace App\Services;

use App\Repositories\HealthProfileRepository;

class HealthProfileService
{
    public function __construct(private HealthProfileRepository $healthProfileRepository)
    {
        $this->healthProfileRepository = $healthProfileRepository;
    }

    public function store(array $data)
    {
        dd($data);
        return $this->healthProfileRepository->store($data);
    }

    public function showByUserId($id)
    {
        return $this->healthProfileRepository->showByUserId($id);
    }

    public function update(array $data, $id)
    {
        return $this->healthProfileRepository->update($data, $id);
    }

    public function delete($id)
    {
        return $this->healthProfileRepository->delete($id);
    }
}