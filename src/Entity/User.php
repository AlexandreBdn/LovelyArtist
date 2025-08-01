<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;



#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $username = null;

    #[ORM\Column(length: 255,unique: true)]
    #[Assert\NotBlank(message:"L'email est obligatiore.")]
    #[Assert\Email(message:"Le format de l'email est invalide.")]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: false)]
    #[Assert\NotBlank(message:"Le mot de passe est obligatoire")]
    #[Assert\Length(min: 8,minMessage:"Le mot de passe doit contenir au moins {{ limit }} caracteres.")]
    private ?string $password = null;

    #[ORM\OneToMany(mappedBy: 'auteur',targetEntity: Projet::class, orphanRemoval: true)]
    private Collection $projets;

    #[ORM\Column(type: 'string')]
    #[Assert\Choice(['auteur', 'illustrateur'])]
    private $role;

    /**
     * @var Collection<int, Ecriture>
     */
    #[ORM\OneToMany(targetEntity: Ecriture::class, mappedBy: 'user')]
    private Collection $ecritures;


    public function __construct()
    {
        $this->projets = new ArrayCollection();
        $this->ecritures = new ArrayCollection();   
    }

    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }   

    public function setRole(string $role): self
    {
        $this->role = $role;
        return $this;
    }

    public function getRoles(): array
    {
        // Ex. retourner le rôle stocké dans ta propriété $role
        return [$this->role];
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function eraseCredentials(): void
    {
        // Si tu stockes des données sensibles temporaires (ex. plainPassword), nettoie-les ici
        // $this->plainPassword = null;
    }

    /**
     * @return Collection<int, Ecriture>
     */
    public function getEcritures(): Collection
    {
        return $this->ecritures;
    }

    public function addEcriture(Ecriture $ecriture): static
    {
        if (!$this->ecritures->contains($ecriture)) {
            $this->ecritures->add($ecriture);
            $ecriture->setUser($this);
        }

        return $this;
    }

    public function removeEcriture(Ecriture $ecriture): static
    {
        if ($this->ecritures->removeElement($ecriture)) {
            // set the owning side to null (unless already changed)
            if ($ecriture->getUser() === $this) {
                $ecriture->setUser(null);
            }
        }

        return $this;
    }
}
