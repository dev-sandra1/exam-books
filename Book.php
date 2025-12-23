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

    public function searchBook(string $title): ?array 
    {
        foreach($this->books as $book){
            if($book["title"] == $title){
                return $book;
            }
        }

        return null;
    }
}