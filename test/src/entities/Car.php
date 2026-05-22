<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../src/GTEntity.php';

class Car extends GTEntity
{

    public string $make;
    public string $model;
    public DateTime $createdAt;
    public int $year;
    public float $price;
    public bool $isElectric;
    public ?string $nickname;

}