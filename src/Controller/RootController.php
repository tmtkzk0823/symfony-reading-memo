<?php
nameSpace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

Class RootController
{
    #[Route('/')]
    public function root(): Response
    {
        return new Response(
            '<html><body>Rootのページ</body></html>'
        );
    }
}

