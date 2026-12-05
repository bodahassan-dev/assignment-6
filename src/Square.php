<?php

require_once 'Resizable.php';

class Square implements Resizable
{
    private float $side;

    public function __construct(float $side)
    {
        if ($side <= 0) {
            throw new InvalidArgumentException(
                "Side must be greater than zero."
            );
        }

        $this->side = $side;
    }

    public function resize(float $factor): void
    {
        if ($factor <= 0) {
            throw new InvalidArgumentException(
                "Factor must be greater than zero."
            );
        }

        $this->side *= $factor;
    }

    public function getArea(): float
    {
        return $this->side * $this->side;
    }

    public function getSide(): float
    {
        return $this->side;
    }
}