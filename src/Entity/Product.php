<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @ORM\Entity(repositoryClass=ProductRepository::class)
 */
class Product
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=128)
     * @Groups("product:read")
     */
    private $name;

    /**
     * @ORM\Column(type="string", length=128)
     * @Groups("product:read")
     */
    private $category;

    /**
     * @ORM\Column(type="string", length=128)
     * @Groups("product:read")
     */
    private $brand;

    /**
     * @ORM\Column(type="string", length=128)
     * @Groups("product:read")
     */
    private $model;

    /**
     * @ORM\Column(type="string", length=128, nullable=true)
     * @Groups("product:read")
     */
    private $caracteristics;

    /**
     * @ORM\Column(type="string", length=64)
     * @Groups("product:read")
     */
    private $color;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups("product:read")
     */
    private $serial;

    /**
     * @ORM\Column(type="string", length=64)
     * @Groups("product:read")
     */
    private $quality;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups("product:read")
     */
    private $location;

    /**
     * @ORM\Column(type="string", length=64)
     * @Groups("product:read")
     */
    private $in_stock;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     * @Groups("product:read")
     */
    private $deleted_at;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): self
    {
        $this->brand = $brand;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(string $model): self
    {
        $this->model = $model;

        return $this;
    }

    public function getCaracteristics(): ?string
    {
        return $this->caracteristics;
    }

    public function setCaracteristics(string $caracteristics): self
    {
        $this->caracteristics = $caracteristics;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(string $color): self
    {
        $this->color = $color;

        return $this;
    }

    public function getSerial(): ?string
    {
        return $this->serial;
    }

    public function setSerial(?string $serial): self
    {
        $this->serial = $serial;

        return $this;
    }

    public function getQuality(): ?string
    {
        return $this->quality;
    }

    public function setQuality(string $quality): self
    {
        $this->quality = $quality;

        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(string $location): self
    {
        $this->location = $location;

        return $this;
    }

    public function getInStock(): ?int
    {
        return $this->in_stock;
    }

    public function setInStock(int $in_stock): self
    {
        $this->in_stock = $in_stock;

        return $this;
    }

    public function getDeletedAt(): ?\DateTimeInterface
    {
        return $this->deleted_at;
    }

    public function setDeletedAt(\DateTimeInterface $deleted_at): self
    {
        $this->deleted_at = $deleted_at;

        return $this;
    }
}
