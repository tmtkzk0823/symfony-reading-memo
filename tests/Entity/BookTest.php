<?php

namespace App\Tests\Entity;

use App\Entity\Book;
use PHPUnit\Framework\TestCase;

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
