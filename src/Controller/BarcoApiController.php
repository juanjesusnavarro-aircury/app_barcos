<?php

namespace App\Controller;

use App\Model\Barco;
use App\Repository\BarcoRepository;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/barcos')]
class BarcoApiController extends AbstractController
{
    #[Route('/', methods: ['GET'])]
    public function getCollection(BarcoRepository $repository): Response
    {
        $barcos = $repository->findAll();
        // Cargamos un array de objetos Barco
        // Devolvemos JSON
        return $this->json($barcos);
    }
    #[Route('/{id<\d+>}', methods: ['GET'])]
    public function get(int $id, BarcoRepository $repository): Response
    {
        $barco = $repository->find($id);
        if(!$barco){
            throw $this->createNotFoundException("No se encontró el barco");
        }
        return $this->json($barco);
    }
}
