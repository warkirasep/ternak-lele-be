<?php

namespace App\Repositories;

use App\Models\PakanLog;

interface PakanLogRepositoryInterface
{
    public function all();
    public function sumJumlahPakanByKolamId($kolamId);
}

class PakanLogRepository implements PakanLogRepositoryInterface
{
    public function all()
    {
        return PakanLog::all();
    }

    public function sumJumlahPakanByKolamId($kolamId)
    {
        return PakanLog::where('kolam_id', $kolamId)
            ->sum('jumlah_pakan');
    }
}
