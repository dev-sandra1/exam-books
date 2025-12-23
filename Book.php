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
            "price" => "4.4"
        ],
        [
            "title" => "nose",
            "price" => 2.1
        ]
    ];

    public function searchBook(float $price): ?array 
    {
        foreach($this->books as $book){
            if((float)$book["price"] === (float)$price){
                return $book;
            }
        }

        return null;
    }
}

$book = new Book();
$found_book = $book->searchBook(price: 4.4);
echo $found_book['title'];