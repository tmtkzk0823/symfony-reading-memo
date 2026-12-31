<?php

namespace App\DataFixtures;

use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class BookFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('ja_JP');

        for ($i = 0; $i < 4; ++$i) {
            $book = new Book();
            $book->setTitle($faker->realText(20));
            $book->setAuthor($faker->name());
            $manager->persist($book);

            $this->addReference('book_'.$i, $book);
        }
        $manager->flush();
    }
}
