<?php

namespace App\Services;

use App\Repositories\KolamRepositoryInterface;
use App\Repositories\PakanLogRepositoryInterface;

class KolamService
{
    protected $kolamRepository;
    protected $pakanLogRepository;

    public function __construct(KolamRepositoryInterface $kolamRepository, PakanLogRepositoryInterface $pakanLogRepository)
    {
        $this->kolamRepository = $kolamRepository;
        $this->pakanLogRepository = $pakanLogRepository;
    }

    public function all()
    {
        $kolam = $this->kolamRepository->all();
        foreach ($kolam as $k) {
            $k->luas_m2 = $k->panjang * $k->lebar;

            // Hitung total pakan langsung di controller
            $k->total_pakan = $this->pakanLogRepository->sumJumlahPakanByKolamId($k->id);

            // Status otomatis langsung di sini
            $k->status_text = $k->status == 1 ? 'Aktif' : 'Tidak Aktif';
        }
        return $kolam;
    }
}
