<?php

require_once 'LibraryItem.php';

class Book extends LibraryItem
{
    private string $author;
    private int $pages;

    public function __construct(
        int $id,
        string $title,
        int $year,
        string $author,
        int $pages
    ) {
        parent::__construct($id, $title, $year);

        if (empty(trim($author)) || $pages <= 0) {
            throw new InvalidArgumentException(
                "Invalid book information."
            );
        }

        $this->author = $author;
        $this->pages = $pages;
    }

    public function getInfo(): string
    {
        return parent::getInfo() .
               ", Author: {$this->author}" .
               ", Pages: {$this->pages}";
    }
}