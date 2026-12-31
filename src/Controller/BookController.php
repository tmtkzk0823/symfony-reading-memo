<?php

namespace App\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BookController extends AbstractController
{
    #[Route('/books', name: 'books_index')]
    public function root(BookRepository $bookRepository): Response
    {
        return $this->render('books.html.twig', [
            'books' => $bookRepository->findAll(),
        ]);
    }
}
