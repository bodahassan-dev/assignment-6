<?php

class LibraryItem
{
    protected int $id;
    protected string $title;
    protected int $year;

    public function __construct(
        int $id,
        string $title,
        int $year
    ) {
        if ($id <= 0 || empty(trim($title)) || $year <= 0) {
            throw new InvalidArgumentException(
                "Invalid library item information."
            );
        }

        $this->id = $id;
        $this->title = $title;
        $this->year = $year;
    }

    public function getInfo(): string
    {
        return "ID: {$this->id}, " .
               "Title: {$this->title}, " .
               "Year: {$this->year}";
    }
}