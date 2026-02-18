<?php

class Book
{
    public $name;
    public $author;
    // consrtuct() function starts with 2 underscores
    /* when we use construct no need to call set method separately
    it is automatically called each time new object is created
    */
    function __construct($name, $author)
    {
        $this->name = $name;
        $this->author = $author;
    }

    function get_details()
    {
        echo "Book Details : " . $this->name . " - " . $this->author . "\n";
    }
}

$Book1 = new Book('Sky view', 'Phillips');
$Book2 = new Book('Mysterious island', 'Henry');

$Book1->get_details();
$Book2->get_details();
?>


