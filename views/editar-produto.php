<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Produto</h1>

        <?php if (isset($erro) && $erro): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if (isset($produto) && $produto): ?>
        <form method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome do Produto</label>
                <input type="text" class="form-control" id="nome" name="nome" 
                       value="<?php echo htmlspecialchars($produto->nome ?? ''); ?>" 
                       required maxlength="255">
            </div>

            <div class="mb-3">
                <label for="preco" class="form-label">Preço (R$)</label>
                <input type="number" step="0.01" min="0.01" class="form-control" id="preco" name="preco" 
                       value="<?php echo htmlspecialchars($produto->preco ?? ''); ?>" 
                       required>
            </div>

            <div class="mb-3">
                <label for="categoria" class="form-label">Categoria</label>
                <input type="text" class="form-control" id="categoria" name="categoria" 
                       value="<?php echo htmlspecialchars($produto->categoria ?? ''); ?>" 
                       required maxlength="100">
            </div>

            <button type="submit" class="btn btn-success">Atualizar Produto</button>
            <a href="index.php?action=listar" class="btn btn-secondary">Cancelar</a>
        </form>
        <?php elseif (!isset($erro)): ?>
            <div class="alert alert-danger">Produto não encontrado.</div>
        <?php endif; ?>
    </div>
</body>
</html>