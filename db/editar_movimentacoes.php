<?php
session_start();
include 'conexao.php';

// ID da movimentação
$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID da movimentação não informado.");
}

// Busca dados da movimentação
$sql = $conexao->prepare("SELECT * FROM movimentacoes WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();
$resultado = $sql->get_result();
$mov = $resultado->fetch_assoc();

// Busca produtos
$produtos = [];
$res = $conexao->query("SELECT id, nome FROM produtos ORDER BY nome ASC");
while ($row = $res->fetch_assoc()) {
    $produtos[] = $row;
}

// Busca usuários
$usuarios = [];
$res = $conexao->query("SELECT id, nome FROM usuarios ORDER BY nome ASC");
while ($row = $res->fetch_assoc()) {
    $usuarios[] = $row;
}

// Atualiza dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $produto_id = $_POST['produto_id'];
    $tipo = $_POST['tipo'];
    $quantidade = $_POST['quantidade'];
    $usuario_id = $_POST['usuario_id'];
    $observacao = $_POST['observacao'];

    $update = $conexao->prepare("UPDATE movimentacoes 
                                 SET produto_id=?, tipo=?, quantidade=?, usuario_id=?, observacao=? 
                                 WHERE id=?");
    $update->bind_param("isiisi", $produto_id, $tipo, $quantidade, $usuario_id, $observacao, $id);

    if ($update->execute()) {
        header("Location: ../movimentacoes.php?msg=editado");
        exit();
    } else {
        echo "Erro: " . $update->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Movimentação</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="../css/editar_movimentacoes.css?v=1">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h4 class="mb-0">✏ Editar Movimentação</h4>
                </div>
                <div class="card-body">
                    <form method="POST">

                        <!-- Produto -->
                        <div class="mb-3">
                            <label class="form-label">Produto:</label>
                            <select name="produto_id" class="form-select" required>
                                <?php foreach ($produtos as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= $mov['produto_id'] == $p['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Tipo -->
                        <div class="mb-3">
                            <label class="form-label">Tipo:</label>
                            <select name="tipo" class="form-select" required>
                                <option value="entrada" <?= $mov['tipo'] == 'entrada' ? 'selected' : '' ?>>Entrada</option>
                                <option value="saida" <?= $mov['tipo'] == 'saida' ? 'selected' : '' ?>>Saída</option>
                            </select>
                        </div>

                        <!-- Quantidade -->
                        <div class="mb-3">
                            <label class="form-label">Quantidade:</label>
                            <input type="number" name="quantidade" class="form-control" value="<?= $mov['quantidade'] ?>" required>
                        </div>

                        <!-- Usuário -->
                        <div class="mb-3">
                            <label class="form-label">Usuário Responsável:</label>
                            <select name="usuario_id" class="form-select" required>
                                <?php foreach ($usuarios as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= $mov['usuario_id'] == $u['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($u['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Observação -->
                        <div class="mb-3">
                            <label class="form-label">Observação:</label>
                            <textarea name="observacao" class="form-control" rows="3"><?= htmlspecialchars($mov['observacao']) ?></textarea>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex justify-content-between">
                            <a href="../movimentacoes.php" class="btn btn-secondary">⬅ Voltar</a>
                            <button type="submit" class="btn btn-success">💾 Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
