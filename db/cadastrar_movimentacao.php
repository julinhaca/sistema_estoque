<?php
session_start();
include 'conexao.php';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id = $_POST['produto_id'];
    $tipo = $_POST['tipo'];
    $quantidade = $_POST['quantidade'];
    $usuario_id = $_POST['usuario_id'];
    $observacao = $_POST['observacao'];

    $stmt = $conexao->prepare("INSERT INTO movimentacoes (produto_id, tipo, quantidade, usuario_id, observacao) 
                               VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiis", $produto_id, $tipo, $quantidade, $usuario_id, $observacao);

    if ($stmt->execute()) {
    header("Location: ../movimentacoes.php?msg=cadastrado");
    exit;
} else {
    echo "Erro: " . $stmt->error;
}

}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Movimentação</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="../css/movimentacao.css?v=1">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4 class="mb-0">Cadastrar Movimentação</h4>
                </div>
                <div class="card-body">
                    <form method="POST">

                        <!-- Produto -->
                        <div class="mb-3">
                            <label class="form-label">Produto:</label>
                            <select name="produto_id" class="form-select" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($produtos as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Tipo -->
                        <div class="mb-3">
                            <label class="form-label">Tipo:</label>
                            <select name="tipo" class="form-select" required>
                                <option value="">Selecione...</option>
                                <option value="entrada">Entrada</option>
                                <option value="saida">Saída</option>
                            </select>
                        </div>

                        <!-- Quantidade -->
                        <div class="mb-3">
                            <label class="form-label">Quantidade:</label>
                            <input type="number" name="quantidade" class="form-control" required>
                        </div>

                        <!-- Usuário -->
                        <div class="mb-3">
                            <label class="form-label">Usuário Responsável:</label>
                            <select name="usuario_id" class="form-select" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($usuarios as $u): ?>
                                    <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Observação -->
                        <div class="mb-3">
                            <label class="form-label">Observação:</label>
                            <textarea name="observacao" class="form-control" rows="3"></textarea>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex justify-content-between">
                            <a href="../movimentacoes.php" class="btn btn-secondary">Voltar</a>
                            <button type="submit" class="btn btn-success">Salvar Movimentação</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
