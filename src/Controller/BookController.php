<?php
nameSpace App\Controller;

use App\Repository\BookRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

Class BookController extends AbstractController
{
    #[Route('/books', name: 'books_index')]
    public function root(BookRepository $bookRepository): Response
    {

        return $this->render('books.html.twig',[
            'books' => $bookRepository->findAll(),
        ]);
    }
}

