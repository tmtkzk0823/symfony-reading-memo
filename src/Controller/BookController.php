<?php
nameSpace App\Controller;

use App\Service\BookProvider;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

Class BookController extends AbstractController
{
    #[Route('/books', name: 'books_index')]
    public function root(BookProvider $bookProvider): Response
    {

        return $this->render('books.html.twig',[
            'books' => $bookProvider->getBooks(),
        ]);
    }
}

