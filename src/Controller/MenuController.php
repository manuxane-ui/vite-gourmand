<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class MenuController extends AbstractController
{
    #[Route('/nos-menus', name: 'app_menus')]
        public function nosMenus(Request $request)
        {
            $prixMin = $request->query->get('prixMin');
            $prixMax = $request->query->get('prixMax');
            $theme = $request->query->get('theme');
            $regime = $request->query->get('regime');
            $nombrePersonne = $request->query->get('num-min');

            if (
                $prixMin !== null
                && $prixMin !== ''
                && (!is_numeric($prixMin) || $prixMin < 0)
            ) {
                return $this->json(
                    ['erreur' => 'Le prix minimum est invalide.'],
                    400
                );
            }

            if (
                $prixMax !== null
                && $prixMax !== ''
                && (!is_numeric($prixMax) || $prixMax < 0)
            ) {
                 return $this->json(
                    ['erreur' => 'Le prix maximum est invalide.'],
                    400
                );
            }

            // Vérification de la cohérence des prix
            if (
                $prixMin !== null && $prixMax !== null
                && $prixMin !== '' && $prixMax !== ''
                && $prixMin > $prixMax
            ) {
                 return $this->json(
                    ['erreur' => 'Le prix minimum dépasse le prix maximum.'],
                    400
                );
            }
            return $this->render('menus/menus.html.twig');
        }
}