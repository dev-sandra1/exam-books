<?php 

class Book 
{
    protected array $books = [
        [
            "title" => "name", 
            "price" => 3.2
        ],
        [
            "title" => "lulu",
            "price" => 4.4
        ],
        [
            "title" => "nose",
            "price" => 2.1
        ]
    ];

    public function searchBook(bool $price): ?array 
    {
        foreach($this->books as $book){
            if($book["price"] == $price){
                return $book;
            }
        }

        return null;
    }
}