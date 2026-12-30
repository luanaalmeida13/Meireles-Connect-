<?php
require_once '../includes/bll/subscricaoBLL.php';

if (!sessaoIniciada() || !ehTipo('consumidor')) {
    header('Location: login.php');
    exit;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['criar_periodicidade'])) {
        $res = criarSubscricao(utilizadorId(), $_POST['criar_periodicidade']);
        $erros = $res['erros'];
    } elseif (isset($_POST['adicionar_consumivel_id'])) {
        $res = adicionarConsumivelSubscricao(
            utilizadorId(),
            (int) $_POST['adicionar_consumivel_id'],
            (int) ($_POST['quantidade'] ?? 1)
        );
        $erros = $res['erros'];
    } elseif (isset($_POST['remover_consumivel_id'])) {
        $res = removerConsumivelSubscricao(utilizadorId(), (int) $_POST['remover_consumivel_id']);
        $erros = $res['erros'];
    } elseif (isset($_POST['cancelar_subscricao'])) {
        $res = cancelarSubscricaoConsumiveis(utilizadorId());
        $erros = $res['erros'];
    }

    if (empty($erros)) {
        header('Location: subscricoes.php');
        exit;
    }
}

$subscricao  = obterSubscricaoDoConsumidor(utilizadorId());
$consumiveis = obterConsumiveisDisponiveis();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subscrição de consumíveis — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/subscricoes.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="garantias wrap">

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Pós-Venda</span>
      <a href="area_cliente.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Subscrição de consumíveis</h1>
    <p>Recebe automaticamente detergentes, sal e outros consumíveis para os teus equipamentos.</p>
  </div>

  <?php if (!empty($erros)): ?>
    <div class="auth-alert auth-alert--err" role="alert" style="margin-bottom:24px">
      <div><ul><?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
    </div>
  <?php endif; ?>

  <?php if ($subscricao === null): ?>

    <div class="sub-criar">
      <h2>Ainda não tens uma subscrição ativa</h2>
      <p>Escolhe a periodicidade de entrega e começa a adicionar consumíveis.</p>
      <form action="subscricoes.php" method="post" class="sub-criar-form">
        <select name="criar_periodicidade" required>
          <option value="">Periodicidade...</option>
          <option value="mensal">Mensal</option>
          <option value="trimestral">Trimestral</option>
        </select>
        <button type="submit" class="btn btn-primary">Criar subscrição</button>
      </form>
    </div>

  <?php else: ?>

    <div class="sub-resumo">
      <div class="sub-resumo-info">
        <span class="badge <?= $subscricao['estado'] === 'ativa' ? 'badge-on' : 'badge-pend' ?>"><?= htmlspecialchars(rotuloEstadoSubscricao($subscricao['estado']), ENT_QUOTES, 'UTF-8') ?></span>
        <h2><?= htmlspecialchars(rotuloPeriodicidade($subscricao['periodicidade']), ENT_QUOTES, 'UTF-8') ?></h2>
        <?php if (!empty($subscricao['proxima_entrega'])): ?>
          <p>Próxima entrega: <strong><?= date('d/m/Y', strtotime($subscricao['proxima_entrega'])) ?></strong></p>
        <?php endif; ?>
      </div>
      <form action="subscricoes.php" method="post">
        <input type="hidden" name="cancelar_subscricao" value="1">
        <button type="submit" class="btn-cancelar">Cancelar subscrição</button>
      </form>
    </div>

    <h3 class="enc-sec-title">Consumíveis na subscrição</h3>
    <?php if (empty($subscricao['itens'])): ?>
      <p class="sub-vazio">Ainda não adicionaste nenhum consumível a esta subscrição.</p>
    <?php else: ?>
      <div class="sub-itens-grid">
        <?php foreach ($subscricao['itens'] as $item): ?>
          <article class="sub-item-card">
            <div class="sub-item-media">
              <div class="sub-item-noimg" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/></svg></div>
              <?php if (!empty($item['foto'])): ?>
                <img src="<?= htmlspecialchars($item['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['nome'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.remove()">
              <?php endif; ?>
            </div>
            <div class="sub-item-info">
              <span class="sub-item-nome"><?= htmlspecialchars($item['nome'], ENT_QUOTES, 'UTF-8') ?></span>
              <span class="sub-item-meta"><?= htmlspecialchars($item['tipo'] ?? '', ENT_QUOTES, 'UTF-8') ?> · Qtd: <?= (int) $item['quantidade'] ?></span>
            </div>
            <form action="subscricoes.php" method="post">
              <input type="hidden" name="remover_consumivel_id" value="<?= (int) $item['consumivel_id'] ?>">
              <button type="submit" class="btn-cancelar btn-sm">Retirar</button>
            </form>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <h3 class="enc-sec-title">Adicionar consumível</h3>
    <form action="subscricoes.php" method="post" class="sub-add-form">
      <select name="adicionar_consumivel_id" required>
        <option value="">Seleciona um consumível...</option>
        <?php foreach ($consumiveis as $c): ?>
          <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nome'], ENT_QUOTES, 'UTF-8') ?> — <?= number_format((float) $c['preco'], 2, ',', '.') ?> €</option>
        <?php endforeach; ?>
      </select>
      <input type="number" name="quantidade" value="1" min="1" max="20" aria-label="Quantidade">
      <button type="submit" class="btn btn-primary">Adicionar</button>
    </form>

  <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
