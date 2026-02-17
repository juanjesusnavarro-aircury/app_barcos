<?php

namespace App\Model;

class Barco
{

    public function __construct(
        private int $id,
        private string $name,
        private string $class,
        private string $captain,
        private BarcoStatusEnum $status,
    ) {

    }

    /**
     * @return string
     */
    public function getStatus(): BarcoStatusEnum
    {
        return $this->status;
    }

    /**
     * @return string
     */
    public function getCaptain(): string
    {
        return $this->captain;
    }

    /**
     * @return string
     */
    public function getClass(): string
    {
        return $this->class;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }
    public function getStatusString(): string
    {
        return $this->status->value;
    }
    public function getStatusImageFilename(): string
    {
        return match ($this -> status) {
          BarcoStatusEnum::CURSED=> 'images/status-cursed.png',
          BarcoStatusEnum::DECEASED=> 'images/status-deceased.jpg',
          BarcoStatusEnum::DESTROYED=> 'images/status-destroyed.png',
        };
    }

}
