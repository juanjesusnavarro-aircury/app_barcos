<?php

namespace App\Controller;

use App\model\Barco;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BarcoApiController extends AbstractController
{
    #[Route('/api/barcos')]
    public function getCollection(LoggerInterface $logger): Response
    {
        $logger-> info('Colección de barcos');
        // Cargamos un array de objetos Barco
        $barcos = [
            new Barco(
                1,
                'Black Pearl',
                'Vergantín',
                'Barbossa',
                'Cursed'
            ),
            new Barco(
                2,
                'Kraken',
                'Cefalópodo',
                'Davy Jones',
                'Deceased'
            ),
            new Barco(
                3,
                'Revenge Spirit',
                'StarCruiser',
                'Horus Lupercal',
                'Destroyed'
            ),
        ];

        // Devolvemos JSON
        return $this->json($barcos);
    }
}
