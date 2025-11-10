<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lojinha da Mile - Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <div class="logo-container">
                <i class="fas fa-book-open logo-icon floating-icon"></i>
                <h1 class="logo-text">Lojinha da Mile</h1>
            </div>
        </div>
    </nav>

    <div class="container container-custom mt-4">
        <div class="main-header">
            <h1><i class="fas fa-book icon-ebook"></i>Nossos E-books</h1>
            <p class="subtitle">Descubra nossa coleção de ebooks incríveis!</p>
        </div>
        
        <div class="mb-4">
<a href="adicionar-produto.php?action=criar" class="btn btn-primary">
                <i class="fas fa-plus icon-action"></i>Novo E-book
            </a>
        </div>

        <?php 
        // Mensagens de sucesso
        if(isset($_GET['sucesso'])):
            $mensagens = [
                'cadastrado' => 'E-book cadastrado com sucesso!',
                'atualizado' => 'E-book atualizado com sucesso!',
                'excluido' => 'E-book excluído com sucesso!'
            ];
            if(isset($mensagens[$_GET['sucesso']])):
        ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $mensagens[$_GET['sucesso']]; ?>
            </div>
        <?php 
            endif;
        endif; 
        ?>

        <div class="table-responsive">
            <table class="table table-hover table-custom">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-book"></i> Nome</th>
                        <th><i class="fas fa-tag"></i> Preço</th>
                        <th><i class="fas fa-folder"></i> Categoria</th>
                        <th><i class="fas fa-cogs"></i> Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($produtos && $produtos->rowCount() > 0):
                        while ($row = $produtos->fetch(PDO::FETCH_ASSOC)): 
                    ?>
                    <tr>
                        <td><span class="badge badge-ebook"><?php echo $row['id']; ?></span></td>
                        <td>
                            <i class="fas fa-file-pdf icon-ebook"></i>
                            <?php echo htmlspecialchars($row['nome']); ?>
                        </td>
                        <td><strong>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></strong></td>
                        <td>
                            <span class="badge badge-ebook">
                                <?php echo htmlspecialchars($row['categoria']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="index.php?action=editar&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit icon-action"></i>Editar
                            </a>
                            <a href="index.php?action=excluir&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este e-book?')">
                                <i class="fas fa-trash icon-action"></i>Excluir
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-book-open fa-3x icon-ebook mb-3"></i>
                            <p class="mb-0">Nenhum e-book cadastrado ainda.</p>
                            <small class="text-muted">Clique em "Novo E-book" para adicionar o primeiro!</small>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <p class="mb-0">
                <i class="fas fa-heart"></i> Lojinha da Mile - Sua loja de ebooks favorita!
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>