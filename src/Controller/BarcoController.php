<?php

namespace App\Controller;

use App\Repository\BarcoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class BarcoController extends AbstractController
{
    #[Route('/barcos/{id<\d+>}', name: 'barco_show')]
    public function show(int $id, BarcoRepository $repository): Response
    {
        $barco = $repository->find($id);

        if (!$barco) {
            throw $this -> createNotFoundException("NO se encontró el barco");
        }

        return $this->render('barco/show.html.twig', [
            'barco' => $barco,
            ]);
    }
}
