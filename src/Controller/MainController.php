<?php

// siempre debe coincidir con el directorio donde está

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController
{
    // Este es la ruta
    #[Route('/')]
    // Este es el controller
    public function homepage()
    // Cuando se vaya a la ruta /, se cargará este controller homepage
    {
        // Y se cargará esto en el frontend
        return new Response('<strong>Esto es una prueba</strong>: Esto debería salir al lado');
    }
}
