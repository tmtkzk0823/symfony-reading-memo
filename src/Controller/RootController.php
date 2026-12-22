<?php
nameSpace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

Class RootController extends AbstractController
{
    #[Route('/')]
    public function root(): Response
    {
        return $this->render('root.html.twig',[
            'page_title' => '読書メモ',
        ]);
    }
}

