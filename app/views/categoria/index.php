<h1>Categorías</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
    </tr>

    <?php while($fila = $categorias->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
        <td><?= $fila['id_categoria']; ?></td>
        <td><?= $fila['nombre']; ?></td>
        <td><?= $fila['descripcion']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>