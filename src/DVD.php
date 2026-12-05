<?php

require_once 'LibraryItem.php';

class DVD extends LibraryItem
{
    private int $durationMinutes;
    private string $regionCode;

    public function __construct(
        int $id,
        string $title,
        int $year,
        int $durationMinutes,
        string $regionCode
    ) {
        parent::__construct($id, $title, $year);

        if ($durationMinutes <= 0 || empty(trim($regionCode))) {
            throw new InvalidArgumentException(
                "Invalid DVD information."
            );
        }

        $this->durationMinutes = $durationMinutes;
        $this->regionCode = $regionCode;
    }

    public function getInfo(): string
    {
        return parent::getInfo() .
               ", Duration: {$this->durationMinutes} minutes" .
               ", Region: {$this->regionCode}";
    }
}