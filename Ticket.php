<?php

class Ticket
{
    public array $books = [];
    public int $quantity = 0;
    public float $total = 0.0;

     public function addBook($book): void
     {
        $this->books[] = $book;
        $this->quantity++;
        $this->total += $book["price"];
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

    public function buy(): string
    {
        $message = "You bought: " . $this->quantity . " books, and total was " . $this->total;
        return $message;
    }
}

