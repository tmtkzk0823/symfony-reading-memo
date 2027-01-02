<?php

namespace App\Entity;

use App\Repository\BookRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: BookRepository::class)]
class Book
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['book:list'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['book:list'])]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    #[Groups(['book:list'])]
    private ?string $author = null;

    /**
     * @var Collection<int, Memo>
     */
    #[ORM\OneToMany(targetEntity: Memo::class, mappedBy: 'book', orphanRemoval: true)]
    private Collection $memos;

    public function __construct()
    {
        $this->memos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(string $author): static
    {
        $this->author = $author;

        return $this;
    }

    /**
     * @return Collection<int, Memo>
     */
    public function getMemos(): Collection
    {
        return $this->memos;
    }

    public function addMemo(Memo $memo): static
    {
        if (!$this->memos->contains($memo)) {
            $this->memos->add($memo);
            $memo->setBook($this);
        }

        return $this;
    }

    public function removeMemo(Memo $memo): static
    {
        if ($this->memos->removeElement($memo)) {
            // set the owning side to null (unless already changed)
            if ($memo->getBook() === $this) {
                $memo->setBook(null);
            }
        }

        return $this;
    }

    public function getDisplayName(): string
    {
        return $this->title.'（'.$this->author.'）';
    }
}
