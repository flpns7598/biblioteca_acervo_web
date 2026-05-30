<?php
require_once 'config.php';

$camposPermitidos = [
    'id' => 'ID',
    'titulo' => 'Título',
    'autor' => 'Autor',
    'ano_publicacao' => 'Ano',
    'categoria' => 'Categoria',
];

$campo = $_GET['campo'] ?? '';
$termo = trim($_GET['termo'] ?? '');
$pesquisaAtiva = $termo !== '' && array_key_exists($campo, $camposPermitidos);

$totalLivrosGeral = (int) $pdo->query('SELECT COUNT(*) FROM livros')->fetchColumn();

if ($pesquisaAtiva) {
    if ($campo === 'id' || $campo === 'ano_publicacao') {
        $sql = "SELECT * FROM livros WHERE CAST({$campo} AS CHAR) LIKE :termo ORDER BY id ASC";
    } else {
        $sql = "SELECT * FROM livros WHERE {$campo} LIKE :termo ORDER BY id ASC";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':termo' => '%' . $termo . '%']);
    $livros = $stmt->fetchAll();
} else {
    $stmt = $pdo->query('SELECT * FROM livros ORDER BY id ASC');
    $livros = $stmt->fetchAll();
}

$totalLivrosExibidos = count($livros);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo da Biblioteca</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="cabecalho">
            <div>
                <h1>Acervo da Biblioteca</h1>
                <p>Sistema simples em PHP com PDO para gerenciamento e pesquisa de até 3 livros.</p>
            </div>

            <?php if ($totalLivrosGeral < 3): ?>
                <a class="botao principal" href="create.php">Cadastrar livro</a>
            <?php else: ?>
                <span class="limite">Limite de 3 livros atingido</span>
            <?php endif; ?>
        </section>

        <?php if (isset($_GET['msg'])): ?>
            <p class="mensagem"><?= e($_GET['msg']) ?></p>
        <?php endif; ?>

        <section class="card pesquisa-card">
            <h2>Pesquisar no acervo</h2>
            <p>Pesquise livros por ID, título, autor, ano de publicação ou categoria.</p>

            <form class="form-pesquisa" method="GET" action="index.php">
                <label for="campo">Pesquisar por
                    <select id="campo" name="campo" required>
                        <option value="">Selecione</option>
                        <?php foreach ($camposPermitidos as $valor => $rotulo): ?>
                            <option value="<?= e($valor) ?>" <?= $campo === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label for="termo">Termo da pesquisa
                    <input id="termo" type="text" name="termo" placeholder="Digite o que deseja buscar" value="<?= e($termo) ?>" required>
                </label>

                <div class="acoes-formulario pesquisa-acoes">
                    <button class="botao principal" type="submit">Pesquisar</button>
                    <a class="botao" href="index.php">Limpar</a>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>Livros cadastrados</h2>

            <?php if ($pesquisaAtiva): ?>
                <p class="resultado-pesquisa">
                    Resultado da pesquisa por <strong><?= e($camposPermitidos[$campo]) ?></strong>
                    contendo <strong><?= e($termo) ?></strong>: <?= $totalLivrosExibidos ?> registro(s) encontrado(s).
                </p>
            <?php endif; ?>

            <?php if ($totalLivrosExibidos === 0): ?>
                <p>Nenhum livro encontrado no momento.</p>
            <?php else: ?>
                <div class="tabela-responsiva">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Ano</th>
                                <th>Categoria</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($livros as $livro): ?>
                                <tr>
                                    <td><?= e($livro['id']) ?></td>
                                    <td><?= e($livro['titulo']) ?></td>
                                    <td><?= e($livro['autor']) ?></td>
                                    <td><?= e($livro['ano_publicacao']) ?></td>
                                    <td><?= e($livro['categoria']) ?></td>
                                    <td><span class="status"><?= e($livro['status']) ?></span></td>
                                    <td class="acoes">
                                        <a class="botao pequeno" href="edit.php?id=<?= e($livro['id']) ?>">Editar</a>
                                        <a class="botao pequeno perigo" href="delete.php?id=<?= e($livro['id']) ?>" onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
