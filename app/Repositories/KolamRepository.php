<?php

namespace App\Repositories;

use App\Models\Kolam;

interface KolamRepositoryInterface
{
    public function all();
}

class KolamRepository implements KolamRepositoryInterface
{
    public function all()
    {
        return Kolam::all();
    }
}