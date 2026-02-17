<?php

namespace App\Repository;

use App\Model\Barco;
use App\Model\BarcoStatusEnum;
use http\Env\Response;
use Psr\Log\LoggerInterface;

class BarcoRepository
{
    public function __construct(private LoggerInterface $logger)
    {
        $this->logger-> info('Colección de barcos');
    }
    public function findALl(): array
    {
        return [
            new Barco(
                1,
                'Black Pearl',
                'Vergantín',
                'Barbossa',
                BarcoStatusEnum::CURSED,
            ),
            new Barco(
                2,
                'Kraken',
                'Cefalópodo',
                'Davy Jones',
                BarcoStatusEnum::DECEASED,
            ),
            new Barco(
                3,
                'Revenge Spirit',
                'StarCruiser',
                'Horus Lupercal',
                BarcoStatusEnum::DESTROYED,
            ),
        ];
    }
    public function find(int $id): ?Barco
    {
        foreach($this->findALl() as $barco){
            if ($barco->getId()===$id) {
                return $barco;
            }
        }
        return null;
    }
}
