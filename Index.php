<?php
    require_once 'Book.php';
    require_once 'Ticket.php';
    session_start();

    $message = '';
    $found_book = null;
    $card_summary = null;

    if(isset($_POST['search']) && !empty($_POST['book_title'])){
        $book = new Book();
        $found_book = $book->searchBook(title: $_POST['book_title']);
        if($found_book){
            $message = 'libro encontrado!!';
        } else {
            $message = 'libro no encontrado :(';
        }
    }

    if (isset($_POST['add_to_card']) && !empty($_POST['book_title']) && isset($_POST['quantity'])){
        $book_title = $_POST['book_title'];
        $quantity = $_POST['quantity'];
        $book = new Book();
        $temporal_book = $book->searchBook(title: $book_title);
        if ($temporal_book) {
            $ticket = new Ticket();
            $ticket->addBook(book: $temporal_book, quantity: $quantity);
            $card_summary = $ticket->summary();
            $message = "Se añadio al carrito";
        } else {
            $message = "libro no encontrado";
        }
    }

    if(isset($_POST['buy'])){
        $ticket = new Ticket();
        $message = $ticket->buy(quantity: $_POST['quantity'], total: $_POST['total']);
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
             <form method="POST" class="mt-10 flex items-center gap-2 mb-20">   
                <input name="book_title" readonly class="w-full rounded-lg border border-neutral-400 sm:text-sm p-4" value="<?= $found_book['title'] ?>">
                <input type="number" name="quantity" min="1" max="5" value="1" class="w-full rounded-lg border border-neutral-400 sm:text-sm p-4">
                <button type="submit" name="add_to_card" class="inline-block rounded-lg bg-linear-to-r from-blue-500 via-cyan-500 to-cyan-500 py-4 px-8 text-white hover:opacity-70 transition-all duration-500">
                    Añadir
                </button>
            </form>
        </div>
    <?php endif; ?>

    <?php if($card_summary): ?>
        <div>
            <p>Nombre: <?= $card_summary['books'][0]['title'] ?></p>
            <p>Cantidad: $<?= $card_summary['quantity'] ?></p>
            <p>Total: $<?= $card_summary['total'] ?></p>
            <form method="POST" class="mt-10 ter gap-2 mb-20 mx-auto w-full flex items-center justify-center">
                <input name="quantity" type="hidden" class="w-full rounded-lg border border-neutral-400 sm:text-sm p-4" value="<?= $card_summary['quantity'] ?>">
                <input name="total" type="hidden" class="w-full rounded-lg border border-neutral-400 sm:text-sm p-4" value="<?= $card_summary['total'] ?>">
                <button type="submit" name="buy" class="inline-block rounded-lg bg-linear-to-r from-green-400 via-green-400 to-green-500 py-4 px-8 text-white hover:opacity-70 transition-all duration-500">
                    Completar compra
                </button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>