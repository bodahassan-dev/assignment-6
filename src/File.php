<?php

class File
{
    private string $name;
    private float $size;

    public function __construct(string $name, float $size)
    {
        if (empty(trim($name)) || $size < 0) {
            throw new InvalidArgumentException(
                "Invalid file information."
            );
        }

        $this->name = $name;
        $this->size = $size;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSize(): float
    {
        return $this->size;
    }

    public static function getTotalSize(array $files): float
    {
        $total = 0.0;

        foreach ($files as $file) {
            if (!$file instanceof self) {
                throw new InvalidArgumentException(
                    "Array must contain only File objects."
                );
            }

            $total += $file->getSize();
        }

        return $total;
    }
}