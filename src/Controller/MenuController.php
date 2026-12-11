<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class MenuController extends AbstractController
{
    #[Route('/nos-menus', name: 'app_menus')]
        public function nosMenus()
        {
            return $this->render('menus/menus.html.twig');
        }
}