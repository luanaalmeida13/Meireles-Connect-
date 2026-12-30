<?php
require_once '../../includes/bll/perguntaBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'responder') {
        responderPergunta((int) $_POST['id'], $_POST['resposta'] ?? '');
        header('Location: perguntas.php?ok=1');
        exit;
    }
}

$perguntas = obterPerguntasAdmin();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perguntas de clientes — Área Administrador</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/garantias.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaAdmin.css">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="garantias wrap">

  <div class="garantias-head">
    <div class="garantias-head-top">
      <span class="eyebrow"><span class="dot"></span>Área Administrador</span>
      <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
    </div>
    <h1>Perguntas de clientes</h1>
    <p>Perguntas enviadas através do formulário de contactos do site. Ao responder, o cliente recebe a resposta por email.</p>
  </div>

  <?php if (isset($_GET['ok'])): ?><p class="adm-msg-ok">Resposta enviada com sucesso.</p><?php endif; ?>

  <?php if (empty($perguntas)): ?>
    <div class="garantias-vazio">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      <h2>Sem perguntas</h2>
      <p>Quando um cliente enviar uma pergunta pelo formulário de contactos, aparece aqui.</p>
    </div>
  <?php else: ?>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Cliente</th><th>Assunto</th><th>Data</th><th>Estado</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($perguntas as $p): ?>
          <tr>
            <td>#<?= $p['id'] ?> <?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?><br><small><?= htmlspecialchars($p['email'], ENT_QUOTES, 'UTF-8') ?></small></td>
            <td><?= htmlspecialchars($p['assunto'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= date('d/m/Y H:i', strtotime($p['data_criacao'])) ?></td>
            <td>
              <?php if ($p['resposta']): ?>
                <span class="badge badge-info">Respondida</span>
              <?php else: ?>
                <span class="badge">Pendente</span>
              <?php endif; ?>
            </td>
            <td class="adm-table-actions">
              <button type="button" class="adm-icon-link" onclick="document.getElementById('dlg-<?= $p['id'] ?>').showModal()" title="Ver detalhes">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php foreach ($perguntas as $p): ?>
    <dialog id="dlg-<?= $p['id'] ?>" class="adm-dialog">
      <form method="dialog" class="adm-dialog-close"><button type="submit" aria-label="Fechar">&times;</button></form>
      <h3>Pergunta #<?= $p['id'] ?> — <?= htmlspecialchars($p['assunto'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p class="adm-dialog-meta"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($p['email'], ENT_QUOTES, 'UTF-8') ?> · <?= date('d/m/Y H:i', strtotime($p['data_criacao'])) ?></p>
      <div class="adm-dialog-msg"><?= nl2br(htmlspecialchars($p['mensagem'], ENT_QUOTES, 'UTF-8')) ?></div>

      <?php if ($p['resposta']): ?>
        <h4>Resposta enviada</h4>
        <div class="adm-dialog-msg"><?= nl2br(htmlspecialchars($p['resposta'], ENT_QUOTES, 'UTF-8')) ?></div>
        <small>Respondido em <?= date('d/m/Y H:i', strtotime($p['data_resposta'])) ?></small>
      <?php else: ?>
        <form method="post" action="perguntas.php" class="adm-form-resposta">
          <input type="hidden" name="acao" value="responder">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <textarea name="resposta" rows="4" placeholder="Escreve a resposta..." required></textarea>
          <button type="submit" class="btn btn-primary">Enviar resposta</button>
        </form>
      <?php endif; ?>
    </dialog>
    <?php endforeach; ?>
  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
