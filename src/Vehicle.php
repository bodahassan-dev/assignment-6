<?php

class Vehicle
{
    private string $brand;
    private string $model;
    private int $year;

    public function __construct(
        string $brand,
        string $model,
        int $year
    ) {
        if (empty(trim($brand)) || empty(trim($model))) {
            throw new InvalidArgumentException(
                "Brand and model cannot be empty."
            );
        }

        if ($year < 1886) {
            throw new InvalidArgumentException(
                "Invalid vehicle year."
            );
        }

        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

    public function getDetails(): string
    {
        return "Brand: {$this->brand}, " .
               "Model: {$this->model}, " .
               "Year: {$this->year}";
    }
}