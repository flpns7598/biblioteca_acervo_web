<?php
require_once 'config.php';

$id = (int) ($_GET['id'] ?? 0);
$erro = '';
$statusPermitidos = ['Disponível', 'Emprestado'];

if ($id <= 0) {
    header('Location: index.php?msg=' . urlencode('Identificador inválido.'));
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM livros WHERE id = :id');
$stmt->execute([':id' => $id]);
$livro = $stmt->fetch();

if (!$livro) {
    header('Location: index.php?msg=' . urlencode('Livro não encontrado.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $ano = (int) ($_POST['ano_publicacao'] ?? 0);
    $categoria = trim($_POST['categoria'] ?? '');
    $status = $_POST['status'] ?? 'Disponível';

    if (!in_array($status, $statusPermitidos, true)) {
        $status = 'Disponível';
    }

    if ($titulo === '' || $autor === '' || $categoria === '' || $ano < 1 || $ano > 2100) {
        $erro = 'Preencha todos os campos corretamente.';
        $livro = array_merge($livro, [
            'titulo' => $titulo,
            'autor' => $autor,
            'ano_publicacao' => $ano,
            'categoria' => $categoria,
            'status' => $status,
        ]);
    } else {
        $sql = 'UPDATE livros
                   SET titulo = :titulo,
                       autor = :autor,
                       ano_publicacao = :ano,
                       categoria = :categoria,
                       status = :status
                 WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titulo' => $titulo,
            ':autor' => $autor,
            ':ano' => $ano,
            ':categoria' => $categoria,
            ':status' => $status,
            ':id' => $id,
        ]);

        header('Location: index.php?msg=' . urlencode('Livro atualizado com sucesso.'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar livro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container estreito">
        <section class="card">
            <h1>Editar livro</h1>
            <p>Atualize as informações do livro selecionado.</p>

            <?php if ($erro !== ''): ?>
                <p class="erro"><?= e($erro) ?></p>
            <?php endif; ?>

            <form method="POST" action="edit.php?id=<?= e($id) ?>">
                <label for="titulo">Título</label>
                <input id="titulo" type="text" name="titulo" required maxlength="120" value="<?= e($livro['titulo']) ?>">

                <label for="autor">Autor</label>
                <input id="autor" type="text" name="autor" required maxlength="100" value="<?= e($livro['autor']) ?>">

                <label for="ano_publicacao">Ano de publicação</label>
                <input id="ano_publicacao" type="number" name="ano_publicacao" required min="1" max="2100" value="<?= e($livro['ano_publicacao']) ?>">

                <label for="categoria">Categoria</label>
                <input id="categoria" type="text" name="categoria" required maxlength="80" value="<?= e($livro['categoria']) ?>">

                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="Disponível" <?= $livro['status'] === 'Disponível' ? 'selected' : '' ?>>Disponível</option>
                    <option value="Emprestado" <?= $livro['status'] === 'Emprestado' ? 'selected' : '' ?>>Emprestado</option>
                </select>

                <div class="acoes-formulario">
                    <button class="botao principal" type="submit">Atualizar</button>
                    <a class="botao" href="index.php">Voltar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
