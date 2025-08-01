<?php

namespace App\Entity;

use App\Repository\OeuvreRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Entity\Like;
use App\Entity\User;

#[ORM\Entity(repositoryClass: OeuvreRepository::class)]
class Oeuvre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    private ?string $imagePath = null;

   #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $createdAt = null;


    #[ORM\Column]
    private ?bool $miseEnAvant = false;

    #[ORM\OneToMany(mappedBy: 'oeuvre', targetEntity: Like::class, orphanRemoval: true)]
    private Collection $likes;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'oeuvres')]
    private ?User $illustrateur = null;

    #[ORM\Column(type: 'integer')]
    private int $nbLikes = 0;

    #[ORM\Column(type: 'boolean')]
    private ?bool $isMiseEnAvant = false;



    public function getisMiseEnAvant(): ?bool
    {
        return $this->isMiseEnAvant;
    }

    public function setIsMiseEnAvant(bool $isMiseEnAvant): self
    {
        $this->isMiseEnAvant = $isMiseEnAvant;
        return $this;
    }

    public function __construct()
    {
        $this->likes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function setImagePath(?string $imagePath): static
    {
        $this->imagePath = $imagePath;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function isMiseEnAvant(): ?bool
    {
        return $this->miseEnAvant;
    }

    public function setMiseEnAvant(?bool $miseEnAvant): static
    {
        $this->miseEnAvant = $miseEnAvant;

        return $this;
    }

    /**
     * @return Collection<int, Like>
     */
    public function getLikes(): Collection
    {
        return $this->likes;
    }

    public function addLike(Like $like): static
    {
        if (!$this->likes->contains($like)) {
            $this->likes[] = $like;
            $like->setOeuvre($this);
        }

        return $this;
    }

    public function removeLike(Like $like): static
    {
        if ($this->likes->removeElement($like)) {
            if ($like->getOeuvre() === $this) {
                $like->setOeuvre(null);
            }
        }

        return $this;
    }

    public function getIllustrateur(): ?User
{
    return $this->illustrateur;
}

public function getNbLikes(): int
{
     return count($this->likes);
}

public function setNbLikes(int $nbLikes): self
{
    $this->nbLikes = $nbLikes;
    return $this;
}

public function isLikedByUser(User $user): bool
{
    foreach ($this->likes as $like) {
        if ($like->getUser() === $user) {
            return true;
        }
    }
    return false;
}


}
