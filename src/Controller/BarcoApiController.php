<?php

namespace App\Controller;

use App\model\Barco;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BarcoApiController extends AbstractController
{
    #[Route('/api/barcos')]
    public function getCollection(): Response
    {
        {#Cargamos un array ahora si, de objetos barcos}
            $barcos = [
                new Barco(
                    1,
                    'Black Pearl',
                    'Vergantín',
                    'Barbossa',
                    'Cursed',
                ),
                new Barco(
                    2,
                    'Kraken',
                    'Cefalópodo',
                    'Davy Jones',
                    'Deceased',
                ),
                new Barco(
                    3,
                    'Revenge Spirit',
                    'StarCruiser',
                    'Horus Lupercal',
                    'Destroyed',
                ),
            ];
            {#Con esto lo cargamos como un Json en el directorio indicado}}
                return $this->json($barcos);
            }
        }
    }
}
