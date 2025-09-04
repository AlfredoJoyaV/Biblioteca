<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/Library.php';

use Erick\Biblioteca\Library;

$library = new Library();

// Ejemplo: agregar libros
$library->addBook('Cien años de soledad', 'Gabriel García Márquez', 'Novela');
$library->addBook('El Principito', 'Antoine de Saint-Exupéry', 'Infantil');
$library->addBook('Don Quijote de la Mancha', 'Miguel de Cervantes', 'Clásico');

$search = $_GET['search'] ?? '';
$books = $search ? $library->searchBooks($search) : $library->searchBooks('');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Gestión de Libros</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 40px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; }
        form { margin-bottom: 24px; }
        input[type="text"] { padding: 8px; width: 60%; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 8px 16px; border: none; background: #2980b9; color: #fff; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #ecf0f1; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Biblioteca</h1>
        <form method="get">
            <input type="text" name="search" placeholder="Buscar por título, autor o categoría" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Buscar</button>
        </form>
        <h2>Libros encontrados</h2>
        <table>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Categoría</th>
                <th>Estado</th>
            </tr>
            <?php if (count($books) > 0): ?>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= htmlspecialchars($book->getTitle()) ?></td>
                        <td><?= htmlspecialchars($book->getAuthor()->getName()) ?></td>
                        <td><?= htmlspecialchars($book->getCategory()->getName()) ?></td>
                        <td><?= $book->isAvailable() ? 'Disponible' : 'Prestado' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">No se encontraron libros.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
