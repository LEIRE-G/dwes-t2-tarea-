<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
</head>
<body>
<?php
 
$libros = [
    "libro1" => [
        "titulo" => "PHP para Principiantes",
        "autor" => "Carlos Ruiz",
        "precio" => 19.99,
        "categoria" => "Desarrollo web"
    ],
    "libro2" => [
        "titulo" => "JavaScript Avanzado",
        "autor" => "Laura García",
        "precio" => 25.99,
        "categoria" => "Desarrollo web"
    ],
    "libro3" => [
        "titulo" => "Algoritmos en Python",
        "autor" => "Miguel Fernández",
        "precio" => 29.99,
        "categoria" => "Algoritmos"
    ]
];
 
// Filtrar los libros de la categoría "Desarrollo web"
$filtredLibros = array_filter($libros, function($libro) {
    return $libro['categoria'] == "Desarrollo web";
});
 
// Aplicar un 15% de descuento a los libros de Desarrollo web
$discountedLibros = array_map(function($libro) {
    if ($libro['categoria'] == "Desarrollo web") {
        $libro['precio'] = $libro['precio'] * 0.85; // 15% de descuento
    }
    return $libro;
}, $libros);
?>
 
<h2>Información de todos los libros</h2>
<table border="1" cellspacing="10" cellpadding="10">
    <thead>
    <tr>
        <th>Título</th>
        <th>Autor</th>
        <th>Precio</th>
        <th>Categoría</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($libros as $libro): ?>
        <tr>
            <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
            <td><?php echo htmlspecialchars($libro['autor']); ?></td>
            <td><?php echo htmlspecialchars($libro['precio']); ?></td>
            <td><?php echo htmlspecialchars($libro['categoria']); ?></td>
        </tr>
    <?php endforeach; ?>
</tbody>
</table>
 
<h2>Libros de Categoría "Desarrollo web"</h2>
<ul>
    <?php foreach ($filtredLibros as $libro) {
        echo "<li>" . $libro["titulo"] . " - " . $libro["autor"] . " (" . $libro["precio"] . " €)</li>";    
}
?>
</ul>
 
<h2>Libros de Categoría "Desarrollo web" con descuento</h2>
<ul>
<?php
foreach ($discountedLibros as $libro) {
    echo "<li>" . $libro["titulo"] . " - " . $libro["autor"] . " (" . $libro["precio"] . " €)</li>";
}
?>
</ul>

</body>
</html>