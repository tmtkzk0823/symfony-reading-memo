<?php
nameSpace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

Class BookController extends AbstractController
{
    #[Route('/books', name: 'books_index')]
    public function root(): Response
    {
     $books = [
          ['title' => 'リーダブルコード', 'author' => 'Dustin Boswell, Trevor Foucher'],
          ['title' => '達人プログラマー', 'author' => 'David Thomas, Andrew Hunt'],
          ['title' => 'Clean Architecture', 'author' => 'Robert C. Martin'],
    ];
        return $this->render('books.html.twig',[
            'books' => $books,
        ]);
    }
}

