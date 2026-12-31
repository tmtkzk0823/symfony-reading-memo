<?php

namespace App\Tests\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Book;

class BookTest extends TestCase
{
    public function testGetDisplayName(): void
    {
        $book = new Book();
        $book->setTitle('リーダブルコード');
        $book->setAuthor('Dustin Boswell');

        $this->assertSame('リーダブルコード（Dustin Boswell）', $book->GetDisplayName());
    }
}
