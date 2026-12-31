<?php

namespace App\Controller;

use App\Service\SiteInfo;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RootController extends AbstractController
{
    #[Route('/')]
    public function root(SiteInfo $siteInfo): Response
    {
        return $this->render('root.html.twig', [
            'page_title' => $siteInfo->getSiteName(),
        ]);
    }
}
