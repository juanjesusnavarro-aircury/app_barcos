<?php

namespace App\Controller;

use App\Model\Barco;
use App\Repository\BarcoRepository;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BarcoApiController extends AbstractController
{
    #[Route('/api/barcos')]
    public function getCollection(BarcoRepository $repository): Response
    {
        $barcos = $repository->findAll();
        // Cargamos un array de objetos Barco
        // Devolvemos JSON
        return $this->json($barcos);
    }
}
