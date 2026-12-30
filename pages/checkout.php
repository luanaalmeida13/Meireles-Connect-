<?php
require_once '../includes/session.php';
require_once '../includes/bll/carrinhoBLL.php';
require_once '../includes/bll/catalogoBLL.php';
require_once '../includes/bll/utilizadorBLL.php';
require_once '../includes/dal/pagamentoDAL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$itens = carrinhoBLL_obterItens();
if (empty($itens)) {
    header('Location: carrinho.php');
    exit;
}

$utilizador = obterPerfilUtilizador(utilizadorId());
$metodos    = pagamentoDAL_listarMetodos();
$erros      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $morada   = trim($_POST['morada'] ?? '');
    $metodoId = (int) ($_POST['metodo_id'] ?? 0);

    if ($morada === '') {
        $erros[] = 'Indica a morada de entrega.';
    }
    if ($metodoId <= 0) {
        $erros[] = 'Escolhe um método de pagamento.';
    }

    if (empty($erros)) {
        if ($morada !== ($utilizador['morada'] ?? '')) {
            utilizadorDAL_atualizarPerfil(utilizadorId(), [
                'nome'             => $utilizador['nome'],
                'email'            => $utilizador['email'],
                'telefone'         => $utilizador['telefone'],
                'morada'           => $morada,
                'metodo_pagamento' => $utilizador['metodo_pagamento'],
            ]);
        }

        $resultado = carrinhoBLL_finalizarEncomenda(utilizadorId(), $metodoId, $morada);

        if ($resultado['sucesso']) {
            header('Location: encomendas.php?id=' . $resultado['encomenda_id'] . '&nova=1');
            exit;
        }
        $erros = $resultado['erros'];
    }
}

$total = carrinhoBLL_calcularTotal($itens);
$moradaAtual = $_POST['morada'] ?? ($utilizador['morada'] ?? '');

$rotulosMetodo = [
    'cartao'         => 'Cartão de crédito/débito',
    'mbway'          => 'MB WAY',
    'transferencia'  => 'Transferência bancária',
    'referencia_mb'  => 'Referência Multibanco',
];

$metodoPredefinido = pagamentoDAL_obterMetodoPredefinidoDoConsumidor(utilizadorId());

$mapaPreferenciaParaTipo = [
    'cartao'         => 'cartao',
    'mb_way'         => 'mbway',
    'transferencia'  => 'transferencia',
    'multibanco'     => 'referencia_mb',
];
$tipoPreferido = $metodoPredefinido['tipo'] ?? ($mapaPreferenciaParaTipo[$utilizador['metodo_pagamento'] ?? ''] ?? null);

if (isset($_POST['metodo_id'])) {
    $metodoSelecionado = (int) $_POST['metodo_id'];
} elseif ($metodoPredefinido !== null) {
    $metodoSelecionado = (int) $metodoPredefinido['id'];
} else {
    $metodoPreferido = $tipoPreferido !== null
        ? array_values(array_filter($metodos, fn($m) => $m['tipo'] === $tipoPreferido))
        : [];
    $metodoSelecionado = $metodoPreferido[0]['id'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Finalizar encomenda — Meireles Connect</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../CSS/checkout.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="wrap checkout-page">

  <nav class="breadcrumb" aria-label="Navegação estrutural">
    <a href="carrinho.php">Carrinho</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-atual">Finalizar encomenda</span>
  </nav>

  <h1 class="checkout-titulo">Finalizar encomenda</h1>

  <?php if (!empty($erros)): ?>
    <div class="checkout-alert" role="alert">
      <ul>
        <?php foreach ($erros as $erro): ?>
          <li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="checkout-layout">

    <form class="checkout-form" method="post" action="checkout.php">

      <section class="checkout-secao">
        <h2>Morada de entrega</h2>
        <?php if (empty($utilizador['morada'])): ?>
          <p class="checkout-nota">Ainda não tens uma morada registada — indica-a para continuares.</p>
        <?php endif; ?>
        <div class="field">
          <label for="morada">Morada</label>
          <textarea id="morada" name="morada" rows="3" required placeholder="Rua, número, código-postal, localidade"><?= htmlspecialchars($moradaAtual) ?></textarea>
        </div>
      </section>

      <section class="checkout-secao">
        <h2>Método de pagamento</h2>
        <?php if ($tipoPreferido !== null): ?>
          <p class="checkout-nota">Pré-selecionámos o método de pagamento preferido do teu perfil — podes trocar se quiseres.</p>
        <?php endif; ?>
        <div class="checkout-metodos">
          <?php foreach ($metodos as $metodo): ?>
            <label class="checkout-metodo">
              <input type="radio" name="metodo_id" value="<?= (int) $metodo['id'] ?>"
                     <?= $metodoSelecionado === (int) $metodo['id'] ? 'checked' : '' ?> required>
              <span class="checkout-metodo-nome"><?= htmlspecialchars($rotulosMetodo[$metodo['tipo']] ?? ucfirst($metodo['tipo'])) ?></span>
              <span class="checkout-metodo-detalhes"><?= htmlspecialchars($metodo['detalhes'] ?? '') ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </section>

      <button type="submit" class="btn btn-primary checkout-btn-confirmar">Confirmar encomenda — <?= CatalogoBLL::formatarPreco($total) ?></button>
    </form>

    <aside class="checkout-resumo">
      <h2>Resumo da encomenda</h2>
      <ul class="checkout-resumo-lista">
        <?php foreach ($itens as $item): ?>
          <li>
            <span class="checkout-resumo-nome"><?= htmlspecialchars($item['nome']) ?> <span class="mono">×<?= (int) $item['quantidade'] ?></span></span>
            <span class="checkout-resumo-preco"><?= CatalogoBLL::formatarPreco($item['subtotal']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="checkout-resumo-total">
        <span>Total</span>
        <span><?= CatalogoBLL::formatarPreco($total) ?></span>
      </div>
      <p class="checkout-aviso">Cada item será servido pela loja Meireles mais próxima da tua morada que tenha stock disponível.</p>
    </aside>

  </div>

</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
