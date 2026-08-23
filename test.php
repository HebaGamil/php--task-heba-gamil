<?php

require_once "Book.php";
$author1 = new Author("John", "john@gmail.com", "m");
$author2 = new Author("Mary", "mary@gmail.com", "f");
$authors = [$author1, $author2];
$book = new Book("PHP Programming", $authors, 250.5, 10);
echo "Book Name: " . $book->getName() . "<br>";
echo "Price: " . $book->getPrice() . "<br>";
echo "Quantity: " . $book->getQty() . "<br>";
echo "Author Names: " . $book->getAuthorNames() . "<br>";
echo $book->toString() . "<br>";
$book->setPrice(300);
$book->setQty(20);

echo "New Price: " . $book->getPrice() . "<br>";
echo "New Quantity: " . $book->getQty() . "<br>";
?>