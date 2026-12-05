<?php

class BankAccount
{
    private string $accountNumber;
    private float $balance;

    public function __construct(
        string $accountNumber,
        float $balance = 0.0
    ) {
        if (empty(trim($accountNumber))) {
            throw new InvalidArgumentException(
                "Account number cannot be empty."
            );
        }

        if ($balance < 0) {
            throw new InvalidArgumentException(
                "Initial balance cannot be negative."
            );
        }

        $this->accountNumber = $accountNumber;
        $this->balance = $balance;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException(
                "Deposit amount must be positive."
            );
        }

        $this->balance += $amount;
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException(
                "Withdrawal amount must be positive."
            );
        }

        if ($amount > $this->balance) {
            throw new RuntimeException(
                "Insufficient balance."
            );
        }

        $this->balance -= $amount;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
}