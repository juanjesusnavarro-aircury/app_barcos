<?php

// siempre debe coincidir con la ruta donde está

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

//se extiende a abstractController para usar (twig)
class MainController extends AbstractController
{
    // Asocia a la raiz, la URL '/' este método
    #[Route('/')]
    //QUé va a hacer el controller
    public function homepage()
    // Cuando se accede a "/", se ejecuta la acción homepage()
    {
        //creo una variable numérica
        $imaginarioCount=427;

        //creo un array con los datos de un barco
        $myShip=[
            'name' => 'Black Pearl',
            'class' => 'Vergantín',
            'captain' => 'Barbossa',
            'status' => 'Cursed',
        ];

        // Y se cargará esto en el frontend
        //return new Response('<strong>Esto es una prueba</strong>: Esto debería salir al lado');

        //Ahora carga el archivo .twig
        return $this->render('main/homepage.html.twig', [
    // Paso las variables a Twig como nuevas variables
            'numeroImaginario'=> $imaginarioCount,
            'myShip' => $myShip,
    ]);
    }
}
