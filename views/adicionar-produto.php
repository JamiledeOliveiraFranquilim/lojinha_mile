<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo E-book - Lojinha da Mile</title>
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
            <h1><i class="fas fa-plus-circle"></i> Adicionar Novo E-book</h1>
            <p class="subtitle">Cadastre um novo e-book em nossa loja</p>
        </div>
        
        <?php if(isset($erro)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <div class="card card-custom">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="nome" class="form-label">
                            <i class="fas fa-book icon-ebook"></i> Nome do E-book
                        </label>
                        <input type="text" class="form-control" id="nome" name="nome" 
                               placeholder="Digite o nome do e-book" required maxlength="255">
                    </div>
                    
                    <div class="mb-3">
                        <label for="preco" class="form-label">
                            <i class="fas fa-tag icon-ebook"></i> Preço (R$)
                        </label>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="preco" name="preco" 
                               placeholder="0.00" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="categoria" class="form-label">
                            <i class="fas fa-folder icon-ebook"></i> Categoria
                        </label>
                        <input type="text" class="form-control" id="categoria" name="categoria" 
                               placeholder="Ex: Romance, Tecnologia, Autoajuda..." required maxlength="100">
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save icon-action"></i> Salvar E-book
                        </button>
                        <a href="index.php?action=listar" class="btn btn-secondary">
                            <i class="fas fa-times icon-action"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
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