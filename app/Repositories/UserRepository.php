<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function index()
    {
        return User::all();
    }
    public function show($id)
    {
        return User::find($id);
    }
    public function findByEmail($email)
    {
        return User::where('email', $email)->first();
    }

    public function store(array $data)
    {
        return User::create($data);
    }

    public function update(array $data, $id)
    {
        return User::where('id', $id)->update($data);
    }

    public function destroy($id)
    {
        return User::where('id', $id)->delete();
    }
}