<?php
    require_once 'Book.php';
    require_once 'Ticket.php';
    session_start();
    $message = '';
    $found_book = null;

    if(isset($_POST['search']) && !empty($_POST['book_title'])){
        $book = new Book();
        $found_book = $book->searchBook(title: $_POST['book_title']);
        if($found_book){
            $message = 'libro encontrado!!';
        } else {
            $message = 'libro no encontrado :(';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="max-w-md mx-auto text-center flex flex-col gap-10">
    <form method="POST" class="mt-10 flex items-center gap-2 mb-20">   
        <input type="search" name="book_title" placeholder="Buscar" class="w-full rounded-lg border border-neutral-400 sm:text-sm p-4">
        <button type="submit" name="search" class="inline-block rounded-lg bg-linear-to-r from-pink-500 via-red-500 to-yellow-500 py-4 px-8 text-white hover:opacity-70 transition-all duration-500">
           Buscar
        </button>
    </form>

    <?php if($message): ?>
        <p class="text-xl uppercase font-semibold"><?= $message ?></p>
    <?php endif; ?>
    
    <?php if($found_book): ?>
        <div>
            <p>Nombre: <?= $found_book['title'] ?></p>
            <p>Precio: $<?= $found_book['price'] ?></p>
        </div>
    <?php endif; ?>
</body>
</html>