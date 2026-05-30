<?php
require_once 'config.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?msg=' . urlencode('Identificador inválido.'));
    exit;
}

$stmt = $pdo->prepare('DELETE FROM livros WHERE id = :id');
$stmt->execute([':id' => $id]);

if ($stmt->rowCount() > 0) {
    header('Location: index.php?msg=' . urlencode('Livro excluído com sucesso.'));
    exit;
}

header('Location: index.php?msg=' . urlencode('Livro não encontrado.'));
exit;
?>
