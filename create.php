<?php
require_once 'config.php';

$erro = '';
$statusPermitidos = ['Disponível', 'Emprestado'];
$totalLivros = (int) $pdo->query('SELECT COUNT(*) FROM livros')->fetchColumn();

if ($totalLivros >= 3) {
    header('Location: index.php?msg=' . urlencode('Não é possível cadastrar mais livros. O limite máximo é de 3 registros.'));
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
    } else {
        $sql = 'INSERT INTO livros (titulo, autor, ano_publicacao, categoria, status)
                VALUES (:titulo, :autor, :ano, :categoria, :status)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titulo' => $titulo,
            ':autor' => $autor,
            ':ano' => $ano,
            ':categoria' => $categoria,
            ':status' => $status,
        ]);

        header('Location: index.php?msg=' . urlencode('Livro cadastrado com sucesso.'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar livro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container estreito">
        <section class="card">
            <h1>Cadastrar livro</h1>
            <p>Informe os dados do livro para adicioná-lo ao acervo.</p>

            <?php if ($erro !== ''): ?>
                <p class="erro"><?= e($erro) ?></p>
            <?php endif; ?>

            <form method="POST" action="create.php">
                <label for="titulo">Título</label>
                <input id="titulo" type="text" name="titulo" required maxlength="120" value="<?= e($_POST['titulo'] ?? '') ?>">

                <label for="autor">Autor</label>
                <input id="autor" type="text" name="autor" required maxlength="100" value="<?= e($_POST['autor'] ?? '') ?>">

                <label for="ano_publicacao">Ano de publicação</label>
                <input id="ano_publicacao" type="number" name="ano_publicacao" required min="1" max="2100" value="<?= e($_POST['ano_publicacao'] ?? '') ?>">

                <label for="categoria">Categoria</label>
                <input id="categoria" type="text" name="categoria" required maxlength="80" value="<?= e($_POST['categoria'] ?? '') ?>">

                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="Disponível" <?= ($_POST['status'] ?? '') === 'Disponível' ? 'selected' : '' ?>>Disponível</option>
                    <option value="Emprestado" <?= ($_POST['status'] ?? '') === 'Emprestado' ? 'selected' : '' ?>>Emprestado</option>
                </select>

                <div class="acoes-formulario">
                    <button class="botao principal" type="submit">Salvar</button>
                    <a class="botao" href="index.php">Voltar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
