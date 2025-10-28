<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MonController extends AbstractController
{
    #[Route('/mon', name: 'app_mon')]
    public function index(): Response
    {
      $number = random_int(0, 100);

        return new Response(
            '<html><body>The Lucky number: '
            
            .$number.'</body></html>');
    }
}
