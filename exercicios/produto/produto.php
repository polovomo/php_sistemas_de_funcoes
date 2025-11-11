<?php
class Produto {
    private string $nome;
    private int $quantidade;
    private float $valorUnitario;

    public function __construct($nome, $quantidade, $valorUnitario) {
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->valorUnitario = $valorUnitario;
    }

    public function entradaEstoque(int $quantidade): void {
        $this->quantidade += $quantidade;
    }

    public function saidaEstoque(int $quantidade): bool {
        if ($quantidade <= $this->quantidade) {
            $this->quantidade -= $quantidade;
            return true;
        }
        return false;
    }

    public function getQuantidade(): int {
        return $this->quantidade;
    }

    public function getValorTotalEstoque(): float {
        return $this->quantidade * $this->valorUnitario;
    }

    public function exibirDetalhes(): string {
        return "
        <div class='resultado'>
            <h3>Estoque Atual</h3>
            <p><strong>Produto:</strong> {$this->nome}</p>
            <p><strong>Quantidade em Estoque:</strong> {$this->quantidade} unidades</p>
            <p><strong>Valor Unitário:</strong> R$ " . number_format($this->valorUnitario, 2, ',', '.') . "</p>
            <p class='total-estoque'><strong>Valor Total em Estoque:</strong> R$ " . number_format($this->getValorTotalEstoque(), 2, ',', '.') . "</p>
        </div>
        ";
    }
}
?>