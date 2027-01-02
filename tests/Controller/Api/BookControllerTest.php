<?php

namespace App\Tests\Controller\Api;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class BookControllerTest extends WebTestCase
{
    public function testBookListIsSuccessful(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/books');

        $this->assertResponseIsSuccessful();
        $this->assertJson($client->getResponse()->getContent());
    }

    public function testBookListContainsFixtureBook(): void
    {
        $client = static::createClient();
        $book = static::getContainer()->get(BookRepository::class)->findOneBy([]);

        $client->request('GET', '/api/books');
        $books = json_decode($client->getResponse()->getContent(), true);

        $this->assertContains($book->getTitle(), array_column($books, 'title'));
        $this->assertContains($book->getAuthor(), array_column($books, 'author'));
    }

    public function testBookListDoesNotContainMemos(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/books');
        $books = json_decode($client->getResponse()->getContent(), true);

        $this->assertArrayNotHasKey('memos', $books[0]);
    }
}
