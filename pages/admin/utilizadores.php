<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    if ($acao === 'guardar') {
        $res = atualizarUtilizadorAdmin($id, $_POST);
        $erros   = $res['erros'];
        $sucesso = $res['sucesso'];

        if ($sucesso && !empty($_POST['tipo'])) {
            $resTipo = alterarTipoUtilizadorAdmin($id, $_POST);
            $erros   = $resTipo['erros'];
            $sucesso = $resTipo['sucesso'];
        }
    } elseif ($acao === 'ativar' || $acao === 'desativar') {
        definirAtivoUtilizador($id, $acao === 'ativar');
        header('Location: utilizadores.php?ok=1' . (isset($_GET['tipo']) ? '&tipo=' . urlencode($_GET['tipo']) : ''));
        exit;
    }
}

$tipoFiltro = $_GET['tipo'] ?? null;
$editId     = isset($_GET['editar']) ? (int) $_GET['editar'] : null;
$utilizadores = obterUtilizadores($tipoFiltro ?: null);
$utilizadorEditar = $editId ? obterUtilizadorAdmin($editId) : null;
$tipoEditar = $editId ? adminDAL_obterTipoUtilizador($editId) : null;
$lojas = adminDAL_listarLojas();

$rotulosTipo = ['admin' => 'Admin', 'responsavel' => 'Responsável de loja', 'cat' => 'CAT', 'consumidor' => 'Consumidor'];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de utilizadores — Área Administrador</title>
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
    <h1>Gestão de utilizadores</h1>
    <p>Consumidores, responsáveis de loja, CATs e administradores. <a href="permissoes.php" style="color:#fff;text-decoration:underline;">Gerir permissões por perfil →</a></p>
  </div>

  <?php if (isset($_GET['ok'])): ?><p class="adm-msg-ok">Operação concluída com sucesso.</p><?php endif; ?>

  <?php if ($utilizadorEditar): ?>
    <div class="adm-form-card" id="cardEditar">
      <h2>Editar utilizador #<?= $utilizadorEditar['id'] ?> <span class="badge badge-info"><?= $rotulosTipo[$tipoEditar] ?? $tipoEditar ?></span></h2>
      <?php if (!empty($erros)): ?>
        <div class="auth-alert auth-alert--err" role="alert"><div><ul>
          <?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
        </ul></div></div>
      <?php endif; ?>
      <form method="post" action="utilizadores.php">
        <input type="hidden" name="acao" value="guardar">
        <input type="hidden" name="id" value="<?= $utilizadorEditar['id'] ?>">
        <div class="adm-form-grid">
          <div class="field"><label>Nome</label><input type="text" name="nome" required value="<?= htmlspecialchars($utilizadorEditar['nome'], ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Email</label><input type="email" name="email" required value="<?= htmlspecialchars($utilizadorEditar['email'], ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Telefone</label><input type="text" name="telefone" value="<?= htmlspecialchars($utilizadorEditar['telefone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field full"><label>Morada</label><input type="text" name="morada" value="<?= htmlspecialchars($utilizadorEditar['morada'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>

          <?php if ($tipoEditar !== 'admin'): ?>
            <div class="field">
              <label>Tipo de utilizador</label>
              <select name="tipo" id="tipoSelect">
                <option value="consumidor" <?= $tipoEditar === 'consumidor' ? 'selected' : '' ?>>Consumidor</option>
                <option value="responsavel" <?= $tipoEditar === 'responsavel' ? 'selected' : '' ?>>Responsável de loja</option>
                <option value="cat" <?= $tipoEditar === 'cat' ? 'selected' : '' ?>>CAT</option>
              </select>
            </div>
            <div class="field" id="campoLoja">
              <label>Loja (se Responsável de loja)</label>
              <select name="loja_id">
                <?php foreach ($lojas as $l): ?>
                  <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nome'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php else: ?>
            <p class="adm-td-wrap" style="grid-column:1/-1;color:var(--muted-fg);font-size:13px;">O tipo de uma conta de administrador não pode ser alterado aqui.</p>
          <?php endif; ?>
        </div>
        <div class="adm-form-actions">
          <button type="submit" class="btn btn-adm">Guardar alterações</button>
          <a href="utilizadores.php" class="btn btn-ghost">Cancelar</a>
        </div>
      </form>
    </div>
    <script>
      (() => {
        const select = document.getElementById('tipoSelect');
        if (!select) return;
        document.getElementById('cardEditar').scrollIntoView({ behavior: 'instant', block: 'start' });
      })();
    </script>
  <?php endif; ?>

  <div class="adm-tabs">
    <a href="utilizadores.php" class="adm-tab<?= !$tipoFiltro ? ' is-active' : '' ?>">Todos</a>
    <?php foreach ($rotulosTipo as $codigo => $rotulo): ?>
      <a href="utilizadores.php?tipo=<?= $codigo ?>" class="adm-tab<?= $tipoFiltro === $codigo ? ' is-active' : '' ?>"><?= $rotulo ?></a>
    <?php endforeach; ?>
  </div>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Nome</th><th>Email</th><th>Tipo</th><th>Detalhe</th><th>Estado</th><th>Ações</th></tr></thead>
      <tbody>
        <?php foreach ($utilizadores as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['nome'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="badge badge-info"><?= $rotulosTipo[$u['tipo']] ?? $u['tipo'] ?></span></td>
          <td><?= htmlspecialchars($u['loja_nome'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="badge <?= $u['ativo'] ? 'badge-on' : 'badge-off' ?>"><?= $u['ativo'] ? 'Ativo' : 'Desativado' ?></span></td>
          <td class="adm-table-actions">
            <a class="adm-icon-link" title="Editar" href="utilizadores.php?editar=<?= $u['id'] ?><?= $tipoFiltro ? '&tipo=' . $tipoFiltro : '' ?>#cardEditar">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
            </a>
            <?php if ($u['tipo'] !== 'admin'): ?>
            <form method="post" action="utilizadores.php" onsubmit="return confirm('Confirmas esta ação?')">
              <input type="hidden" name="id" value="<?= $u['id'] ?>">
              <input type="hidden" name="acao" value="<?= $u['ativo'] ? 'desativar' : 'ativar' ?>">
              <button type="submit" class="adm-icon-link" title="<?= $u['ativo'] ? 'Desativar' : 'Ativar' ?>">
                <?php if ($u['ativo']): ?>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                <?php else: ?>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                <?php endif; ?>
              </button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($utilizadores)): ?>
          <tr><td colspan="6">Sem utilizadores para mostrar.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
