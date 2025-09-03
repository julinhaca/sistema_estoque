<?php
session_start();
include 'db/conexao.php';

$sql = "SELECT m.id, p.nome AS produto, m.tipo, m.quantidade, u.nome AS usuario, m.observacao, m.data_movimentacao
        FROM movimentacoes m
        JOIN produtos p ON m.produto_id = p.id
        LEFT JOIN usuarios u ON m.usuario_id = u.id
        ORDER BY m.data_movimentacao DESC";
$result = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Movimentações</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="css/movimentacoes.css?v=1">
</head>
<body>

<div class="container py-4">

    <!-- Mensagens de sucesso -->
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'editado'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ Movimentação editada com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'cadastrado'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ➕ Movimentação cadastrada com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'excluido'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            🗑 Movimentação excluída com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endif; ?>

    <!-- Botões superiores -->
    <div class="d-flex justify-content-between mb-3">
        <a href="dashboard.php" class="btn btn-outline-secondary btn-custom">
            ⬅ Voltar para Dashboard
        </a>

        <div>
            <a href="db/cadastrar_movimentacao.php" class="btn btn-primary btn-custom me-2">
                ➕ Nova Movimentação
            </a>
            <a href="relatorios/movimentacoes_pdf.php" target="_blank" class="btn btn-success btn-custom">
                ⬇ Baixar PDF
            </a>
        </div>
    </div>

    <!-- Título -->
    <h1 class="text-center mb-4">📦 Movimentações</h1>

    <!-- Tabela -->
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Usuário</th>
                    <th>Observação</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['produto']); ?></td>
                    <td>
                        <?php if (strtolower($row['tipo']) == 'entrada'): ?>
                            <span class="badge bg-primary">Entrada</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Saída</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['quantidade']; ?></td>
                    <td><?= htmlspecialchars($row['usuario']); ?></td>
                    <td><?= htmlspecialchars($row['observacao']); ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['data_movimentacao'])); ?></td>
<td>
    <a href="db/editar_movimentacoes.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">✏ Editar</a>
    <a href="db/excluir_movimentacoes.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
       onclick="return confirm('Tem certeza que deseja excluir esta movimentação?');">🗑 Excluir</a>
</td>

                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
