<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Memo;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;


class MemoFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('ja_JP');

        for ($i = 0; $i < 4; $i++) {
            $book = $this->getReference('book_'.$i, Book::class);

            for ($j = 0; $j < 3; $j++) {
                $memo = new Memo();
                $memo->setContent($faker->realText(100));
                $memo->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeThisYear()));
                $book->addMemo($memo);
                $manager->persist($memo);
            }
        }

        $manager->flush();
    }
        public function getDependencies(): array
            {
                return [BookFixtures::class];
            }
}
