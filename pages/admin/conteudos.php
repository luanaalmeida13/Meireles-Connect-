<?php
require_once '../../includes/bll/adminBLL.php';
require_once '../../includes/bll/receitaBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$erros = [];
$aba = $_GET['aba'] ?? 'apoio';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'add_conteudo') {
        $videoPath = guardarVideoConteudo($_FILES['video'] ?? []);
        if ($videoPath === null) {
            $erros[] = 'Carrega um vídeo válido (mp4, webm ou ogg, até 40 MB).';
            $aba = 'apoio';
        } else {
            adminDAL_adicionarConteudoApoio($_POST['origem'], (int) $_POST['alvo_id'], trim($_POST['titulo']), $videoPath);
            header('Location: conteudos.php?aba=apoio&ok=1'); exit;
        }
    } elseif ($acao === 'remover_conteudo') {
        adminDAL_removerConteudoApoio($_POST['origem'], (int) $_POST['id']);
        header('Location: conteudos.php?aba=apoio&ok=1'); exit;
    } elseif ($acao === 'add_receita') {
        $res = criarReceita($_POST, $_FILES['video'] ?? null, $_FILES['imagem'] ?? null);
        $erros = $res['erros'];
        $aba = 'receitas';
        if ($res['sucesso']) {
            header('Location: conteudos.php?aba=receitas&ok=1'); exit;
        }
    } elseif ($acao === 'remover_receita') {
        receitaDAL_remover((int) $_POST['id']);
        header('Location: conteudos.php?aba=receitas&ok=1'); exit;
    }
}

$produtos  = adminDAL_listarProdutos();
$pecas     = adminDAL_listarPecasCompleto();
$conteudos = adminDAL_listarConteudosApoio();
$receitas  = receitaDAL_listarTodas();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de Conteúdos — Área Administrador</title>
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
    <h1>Gestão de Conteúdos</h1>
    <p>Conteúdos de apoio (vídeo) de produtos e peças, e receitas em vídeo apresentadas no site.</p>
  </div>

  <?php if (isset($_GET['ok'])): ?><p class="adm-msg-ok">Operação concluída com sucesso.</p><?php endif; ?>
  <?php if (!empty($erros)): ?>
    <div class="auth-alert auth-alert--err" role="alert"><div><ul>
      <?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
    </ul></div></div>
  <?php endif; ?>

  <div class="adm-tabs">
    <a href="conteudos.php?aba=apoio" class="adm-tab<?= $aba === 'apoio' ? ' is-active' : '' ?>">Conteúdos de apoio</a>
    <a href="conteudos.php?aba=receitas" class="adm-tab<?= $aba === 'receitas' ? ' is-active' : '' ?>">Receitas</a>
  </div>

  <?php if ($aba === 'apoio'): ?>

    <div class="adm-form-card">
      <h2>Novo conteúdo de apoio (vídeo)</h2>
      <form method="post" action="conteudos.php" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="add_conteudo">
        <div class="adm-form-grid">
          <div class="field">
            <label>Associar a</label>
            <select name="origem" id="conteudoOrigem" required onchange="filtrarItensConteudo()">
              <option value="produto">Produto</option>
              <option value="peca">Peça</option>
            </select>
          </div>
          <div class="field full">
            <label>Item</label>
            <select name="alvo_id" id="conteudoAlvoId" required>
              <optgroup label="Produtos" data-origem="produto">
                <?php foreach ($produtos as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
              </optgroup>
              <optgroup label="Peças" data-origem="peca">
                <?php foreach ($pecas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
              </optgroup>
            </select>
          </div>
          <div class="field full"><label>Título</label><input type="text" name="titulo" required></div>
          <div class="field full"><label>Vídeo (mp4, webm ou ogg, até 40 MB)</label><input type="file" name="video" accept="video/mp4,video/webm,video/ogg" required></div>
        </div>
        <div class="adm-form-actions"><button type="submit" class="btn btn-adm">Adicionar conteúdo</button></div>
      </form>
    </div>

    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Item</th><th>Título</th><th>Origem</th><th>Vídeo</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($conteudos as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['alvo_nome'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $c['origem'] === 'produto' ? 'Produto' : 'Peça' ?></td>
            <td><a href="../../<?= htmlspecialchars($c['conteudo'] ?? '', ENT_QUOTES, 'UTF-8') ?>" target="_blank">Ver vídeo</a></td>
            <td class="adm-table-actions">
              <form method="post" action="conteudos.php" onsubmit="return confirm('Remover este conteúdo?')">
                <input type="hidden" name="acao" value="remover_conteudo">
                <input type="hidden" name="origem" value="<?= $c['origem'] ?>">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button type="submit" class="adm-icon-link" title="Remover"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6m5 0V4h4v2"/></svg></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($conteudos)): ?><tr><td colspan="5">Sem conteúdos de apoio.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>

  <?php elseif ($aba === 'receitas'): ?>

    <div class="adm-form-card">
      <h2>Nova receita em vídeo</h2>
      <form method="post" action="conteudos.php" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="add_receita">
        <div class="adm-form-grid">
          <div class="field full"><label>Título</label><input type="text" name="titulo" required value="<?= htmlspecialchars($_POST['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field full"><label>Meta (ex: "Forno · 45 min · Fácil")</label><input type="text" name="meta" required value="<?= htmlspecialchars($_POST['meta'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field full"><label>Vídeo (mp4, webm ou ogg, até 40 MB)</label><input type="file" name="video" accept="video/mp4,video/webm,video/ogg" required></div>
          <div class="field full"><label>Imagem de capa (jpg, png ou webp, até 4 MB)</label><input type="file" name="imagem" accept="image/png,image/jpeg,image/webp" required></div>
          <div class="field full"><label>Ingredientes (um por linha)</label><textarea name="ingredientes" rows="5" required><?= htmlspecialchars($_POST['ingredientes'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></div>
          <div class="field full"><label>Modo de preparação (um passo por linha)</label><textarea name="passos" rows="5" required><?= htmlspecialchars($_POST['passos'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></div>
        </div>
        <div class="adm-form-actions"><button type="submit" class="btn btn-adm">Adicionar receita</button></div>
      </form>
    </div>

    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Título</th><th>Meta</th><th>Data</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($receitas as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($r['meta'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= date('d/m/Y', strtotime($r['data_criacao'])) ?></td>
            <td class="adm-table-actions">
              <a class="adm-icon-link" href="../../pages/receita.php?slug=<?= urlencode($r['slug']) ?>" target="_blank" title="Ver receita">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </a>
              <form method="post" action="conteudos.php" onsubmit="return confirm('Remover esta receita?')">
                <input type="hidden" name="acao" value="remover_receita">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button type="submit" class="adm-icon-link" title="Remover"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6m5 0V4h4v2"/></svg></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($receitas)): ?><tr><td colspan="4">Sem receitas.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>

  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

<script>
function filtrarItensConteudo() {
  const origem = document.getElementById('conteudoOrigem');
  const alvoId = document.getElementById('conteudoAlvoId');
  if (!origem || !alvoId) return;
  const valor = origem.value;
  let primeiraVisivel = null;
  alvoId.querySelectorAll('optgroup').forEach(grupo => {
    const visivel = grupo.dataset.origem === valor;
    grupo.hidden = !visivel;
    grupo.querySelectorAll('option').forEach(opt => {
      opt.disabled = !visivel;
      if (visivel && !primeiraVisivel) primeiraVisivel = opt;
    });
  });
  if (alvoId.selectedOptions[0] && alvoId.selectedOptions[0].disabled && primeiraVisivel) {
    primeiraVisivel.selected = true;
  }
}
document.addEventListener('DOMContentLoaded', filtrarItensConteudo);
</script>

</body>
</html>
