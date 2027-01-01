<?php

namespace App\Tests\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class BookControllerTest extends WebTestCase
{
    public function testBooksPageIsSuccessful(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/books');

        $this->assertResponseIsSuccessful();
    }

    public function testBooksPageShowsBookTitleAndAuthor(): void
    {
        $client = static::createClient();
        $bookRepository = static::getContainer()->get(BookRepository::class);
        $book = $bookRepository->findOneBy([]);

        $client->request('GET', '/books');

        $this->assertAnySelectorTextContains('li', $book->getTitle());
        $this->assertAnySelectorTextContains('li', $book->getAuthor());
    }
}
