<?php

// siempre debe coincidir con la ruta donde está

namespace App\Controller;

use App\Repository\BarcoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

//se extiende a abstractController para usar (twig)
class MainController extends AbstractController
{
    // Asocia a la raiz, la URL '/' este método
    #[Route('/', name: 'app_homepage')]
    //QUé va a hacer el controller
    public function homepage(BarcoRepository $barcoRepository): Response
    // Cuando se accede a "/", se ejecuta la acción homepage()
    {
        //llamo al método para encontrar todos los barcos y luego los cuento
        $barcos = $barcoRepository->findAll();
        //creo un array con los datos de un barco
        $Barquitos=$barcos[array_rand($barcos)];

        // Y se cargará esto en el frontend
        //return new Response('<strong>Esto es una prueba</strong>: Esto debería salir al lado');

        //Ahora carga el archivo .twig
        return $this->render('main/homepage.html.twig', [
    // Paso las variables a Twig como nuevas variables
            'barco' => $Barquitos,
            'barcos' => $barcos,
    ]);
    }
}
