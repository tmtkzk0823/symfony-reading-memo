<?php
nameSpace App\Controller;

use App\Service\SiteInfo;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

Class RootController extends AbstractController
{
    #[Route('/')]
    public function root(SiteInfo $siteInfo): Response
    {
        return $this->render('root.html.twig',[
            'page_title' => $siteInfo->getSiteName() ,
        ]);
    }
}

