<?php

class verProdutos {
    private string $nome;
    private float $valorUnitario;
    private string $categoria;
    private int $estoque;

    public function __construct(string $nome, float $valorUnitario, string $categoria, int $estoque)
    {
        $this->nome = $nome;
        $this->valorUnitario = $valorUnitario;
        $this->categoria = $categoria;
        $this->estoque = $estoque;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getvalorUnitario(): float
    {
        return $this->valorUnitario;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function getEstoque(): int
    {
        return $this->estoque;
    }
}

$produtos = [
    new verProdutos('Hambúrguer', 28.50, 'Massas', 12),
    new verProdutos('Spaghetti ao Molho', 34.00, 'Massas', 8),
    new verProdutos('Lasanha de Carne Moída', 30.00, 'Massas', 9),
    new verProdutos('Brigadeiro Gourmet', 9.00, 'Sobremesas', 20),
    new verProdutos('Pudim de Leite', 11.50, 'Sobremesas', 14),
    new verProdutos('Ratatouille', 15.00, 'Sobremesas', 10),
    new verProdutos('Suco Natural de Goiaba', 8.50, 'Bebidas', 25),
    new verProdutos('Coca-Cola 350mL', 7.00, 'Bebidas', 32),
    new verProdutos('Vinho', 12.00, 'Bebidas', 18),
    new verProdutos('Filé à Parmegiana', 42.00, 'Refeições', 6),
    new verProdutos('Risoto de Camarão', 45.00, 'Refeições', 5),
    new verProdutos('Frango Grelhado', 36.00, 'Refeições', 7),
];

$categorias = ['Massas', 'Sobremesas', 'Bebidas', 'Refeições'];

function filtprodporcategorias(array $produtos, string $categoria): array
{
    return array_filter($produtos, fn(verProdutos $produto) => $produto->getCategoria() === $categoria);
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Produtos - Ratatouille Restaurant</title>
    <link rel="stylesheet" href="styleverprodutos.css">
</head>
<body>
    <div class="container">
        <div class="header-box">
            <h1>Visualizar Produtos</h1>
        </div>

        <?php foreach ($categorias as $categoria): ?>
            <?php $group = filtprodporcategorias($produtos, $categoria); ?>
            <div class="category-box">
                <h2><?php echo htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8'); ?></h2>

                <?php if (count($group) === 0): ?>
                    <div class="no-results">Nenhum produto cadastrado nesta categoria.</div>
                <?php else: ?>
                    <?php foreach ($group as $produto): ?>
                        <div class="product-card">
                            <div class="product-info">
                                <span class="product-name"><?php echo htmlspecialchars($produto->getNome(), ENT_QUOTES, 'UTF-8'); ?></span>
                                <span>Categoria: <?php echo htmlspecialchars($produto->getCategoria(), ENT_QUOTES, 'UTF-8'); ?></span>
                                <span>Preço unitário: R$ <?php echo number_format($produto->getvalorUnitario(), 2, ',', '.'); ?></span>
                                <span>Estoque: <?php echo $produto->getEstoque(); ?></span>
                            </div>
                            <div class="action-buttons">
                                <button type="button" class="btn alterar">Alterar</button>
                                <button type="button" class="btn excluir">Excluir</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
