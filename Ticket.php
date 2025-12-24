<?php

class Ticket
{
    public array $books = [];
    public int $quantity = 0;
    public float $total = 0.0;

     public function addBook(array $book, int $quantity): void
     {
        $this->books[] = $book;
        $this->quantity += $quantity;
        $this->total += ($book["price"] * $quantity);
     }

     public function summary(): array 
     {
        $summary = [
            "books" => $this->books, 
            "quantity" => $this->quantity,
            "total" => $this->total
        ];
        
        return $summary;
     }

    public function buy(int $quantity, float $total): string
    {
        $this->quantity = $quantity;
        $this->total = $total;

        $message = "You bought: " . $this->quantity . " books, and total was " . $this->total;

        $this->books = [];
        $this->quantity = 0;
        $this->total = 0.0;

        return $message;
    }
}

