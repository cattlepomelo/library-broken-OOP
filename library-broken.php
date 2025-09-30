<?php
require_once 'Book.php';

$books = [
    1 => new Book('The Great Gatsby', 'F. Scott Fitzgerald'),
    2 => new Book('1984', 'George Orwell'),
    3 => new Book('Pride and Prejudice', 'Jane Austen')
];

function showAllBooks($books) {
    foreach ($books as $id => $book) {
        $book->display($id);
    }
}

function showBook($books) {
    $id = readline("Enter book id: ");
    if (isset($books[$id])) {
        $books[$id]->display($id);
    } else {
        echo "Book not found.\n";
    }
}

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $book = new Book($title, $author);
    $books[] = $book;
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    if (isset($books[$id])) {
        unset($books[$id]);
        $books = array_values($books);
    } else {
        echo "Book not found.\n";
    }
}

function setBookStatus(&$books) {
    $id = readline("Enter book ID to set status: ");
    if (isset($books[$id])) {
        $status = readline("Enter status (available/not available): ");
        $books[$id]->setStatus($status);
    } else {
        echo "404 Not Found.\n";
    }
}

function popugajJasha() {
    global $books;

    echo "\n\nWelcome to the Library\n";

    do {
        $continue = true;
        echo "\n\n";
        echo "1 - show all books\n";
        echo "2 - show a book\n";
        echo "3 - add a book\n";
        echo "4 - delete a book\n";
        echo "5 - set status of a book\n";
        echo "6 - quit\n\n";
        $choice = readline();

        switch ($choice) {
            case 1:
                showAllBooks($books);
                break;
            case 2:
                showBook($books);
                break;
            case 3:
                addBook($books);
                break;
            case 4:
                deleteBook($books);
                break;
            case 5:
                setBookStatus($books);
                break;
            case 6:
                echo "Goodbye!\n";
                $continue = false;
                break;
            default:
                echo "Invalid choice\n";
        }
    } while ($continue);
}

popugajJasha();