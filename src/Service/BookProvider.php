<?php
namespace App\Service;

class BookProvider
{
    public function getBooks(): array
    {
        return [
          ['title' => 'リーダブルコード', 'author' => 'Dustin Boswell, Trevor Foucher'],
          ['title' => '達人プログラマー', 'author' => 'David Thomas, Andrew Hunt'],
          ['title' => 'Clean Architecture', 'author' => 'Robert C. Martin'],
        ];
    }
}
