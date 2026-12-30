<?php
require_once '../../includes/bll/adminBLL.php';
require_once '../../includes/bll/avaliacaoBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$erros = [];
$sucesso = false;
$aba = $_GET['aba'] ?? 'produtos';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'guardar_produto') {
        $id  = !empty($_POST['id']) ? (int) $_POST['id'] : null;
        $res = guardarProdutoAdmin($id, $_POST, $_FILES['foto'] ?? null);
        $erros = $res['erros']; $sucesso = $res['sucesso']; $aba = 'produtos';
    } elseif ($acao === 'remover_produto') {
        adminDAL_removerProduto((int) $_POST['id']);
        header('Location: catalogo.php?aba=produtos&ok=1'); exit;
    } elseif ($acao === 'guardar_peca') {
        $id  = !empty($_POST['id']) ? (int) $_POST['id'] : null;
        $res = guardarPecaAdmin($id, $_POST, $_FILES['foto'] ?? null);
        $erros = $res['erros']; $sucesso = $res['sucesso']; $aba = 'pecas';
    } elseif ($acao === 'remover_peca') {
        adminDAL_removerPeca((int) $_POST['id']);
        header('Location: catalogo.php?aba=pecas&ok=1'); exit;
    } elseif ($acao === 'guardar_consumivel') {
        $id  = !empty($_POST['id']) ? (int) $_POST['id'] : null;
        $res = guardarConsumivelAdmin($id, $_POST, $_FILES['foto'] ?? null);
        $erros = $res['erros']; $sucesso = $res['sucesso']; $aba = 'consumiveis';
    } elseif ($acao === 'remover_consumivel') {
        adminDAL_removerConsumivel((int) $_POST['id']);
        header('Location: catalogo.php?aba=consumiveis&ok=1'); exit;
    } elseif ($acao === 'add_compatibilidade') {
        adminDAL_adicionarCompatibilidade((int) $_POST['original'], (int) $_POST['substituta'], trim($_POST['observacoes'] ?? '') ?: null);
        header('Location: catalogo.php?aba=compatibilidades&ok=1'); exit;
    } elseif ($acao === 'remover_compatibilidade') {
        adminDAL_removerCompatibilidade((int) $_POST['original'], (int) $_POST['substituta']);
        header('Location: catalogo.php?aba=compatibilidades&ok=1'); exit;
    }
}

$editId = isset($_GET['editar']) ? (int) $_GET['editar'] : null;

$produtos   = adminDAL_listarProdutos();
$pecas      = adminDAL_listarPecasCompleto();
$consumiveis = adminDAL_listarConsumiveis();
$compatibilidades = adminDAL_listarCompatibilidades();

function caminhoFotoAdmin(string $foto): string {
    return $foto !== '' && $foto[0] === '/' ? $foto : '../../' . $foto;
}

$produtoEditar = ($aba === 'produtos' && $editId) ? adminDAL_obterProduto($editId) : null;
$verAvaliacoesId = ($aba === 'produtos' && isset($_GET['avaliacoes'])) ? (int) $_GET['avaliacoes'] : null;
$produtoAvaliacoes = $verAvaliacoesId ? listarAvaliacoesDoProduto($verAvaliacoesId) : null;
$resumoAvaliacoes = $verAvaliacoesId ? obterResumoAvaliacoesProduto($verAvaliacoesId) : null;
$pecaEditar    = ($aba === 'pecas' && $editId) ? adminDAL_obterPeca($editId) : null;
$consumivelEditar = ($aba === 'consumiveis' && $editId) ? adminDAL_obterConsumivel($editId) : null;
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão do catálogo — Área Administrador</title>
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
    <h1>Gestão do catálogo</h1>
    <p>Produtos, peças, consumíveis, compatibilidades e conteúdos de apoio.</p>
  </div>

  <?php if (isset($_GET['ok'])): ?><p class="adm-msg-ok">Operação concluída com sucesso.</p><?php endif; ?>
  <?php if (!empty($erros)): ?>
    <div class="auth-alert auth-alert--err" role="alert"><div><ul>
      <?php foreach ($erros as $erro): ?><li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
    </ul></div></div>
  <?php endif; ?>

  <div class="adm-tabs">
    <a href="catalogo.php?aba=produtos" class="adm-tab<?= $aba === 'produtos' ? ' is-active' : '' ?>">Produtos</a>
    <a href="catalogo.php?aba=pecas" class="adm-tab<?= $aba === 'pecas' ? ' is-active' : '' ?>">Peças</a>
    <a href="catalogo.php?aba=consumiveis" class="adm-tab<?= $aba === 'consumiveis' ? ' is-active' : '' ?>">Consumíveis</a>
    <a href="catalogo.php?aba=compatibilidades" class="adm-tab<?= $aba === 'compatibilidades' ? ' is-active' : '' ?>">Compatibilidades</a>
  </div>

  <?php if ($aba === 'produtos'): ?>

    <div class="adm-form-card">
      <h2><?= $produtoEditar ? 'Editar produto #' . $produtoEditar['id'] : 'Novo produto' ?></h2>
      <form method="post" action="catalogo.php" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="guardar_produto">
        <input type="hidden" name="foto_atual" value="<?= htmlspecialchars($produtoEditar['foto'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($produtoEditar): ?><input type="hidden" name="id" value="<?= $produtoEditar['id'] ?>"><?php endif; ?>
        <div class="adm-form-grid">
          <div class="field"><label>Nome</label><input type="text" name="nome" required value="<?= htmlspecialchars($produtoEditar['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Referência</label><input type="text" name="referencia" value="<?= htmlspecialchars($produtoEditar['referencia'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Modelo</label><input type="text" name="modelo" value="<?= htmlspecialchars($produtoEditar['modelo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Categoria</label><input type="text" name="categoria" value="<?= htmlspecialchars($produtoEditar['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Marca</label><input type="text" name="marca" value="<?= htmlspecialchars($produtoEditar['marca'] ?? 'Meireles', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Eficiência energética</label><input type="text" name="eficiencia_energetica" value="<?= htmlspecialchars($produtoEditar['eficiencia_energetica'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Preço (€)</label><input type="number" step="0.01" min="0" name="preco_unitario" required value="<?= htmlspecialchars((string)($produtoEditar['preco_unitario'] ?? '0.00'), ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field full">
            <label>Foto</label>
            <div class="adm-foto-row">
              <?php if (!empty($produtoEditar['foto'])): ?>
                <div class="adm-foto-preview"><img src="<?= htmlspecialchars(caminhoFotoAdmin($produtoEditar['foto']), ENT_QUOTES, 'UTF-8') ?>" alt="Foto atual"></div>
              <?php else: ?>
                <div class="adm-foto-vazia"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg></div>
              <?php endif; ?>
              <div class="adm-foto-col">
                <span><?= !empty($produtoEditar['foto']) ? 'Foto atual do produto. Carrega um novo ficheiro para a substituir.' : 'Ainda sem foto. Carrega uma imagem para este produto.' ?></span>
                <input type="file" name="foto" accept="image/png, image/jpeg, image/webp">
              </div>
            </div>
          </div>
          <div class="field full"><label>Descrição</label><textarea name="descricao" rows="2"><?= htmlspecialchars($produtoEditar['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></div>
        </div>
        <div class="adm-form-actions">
          <button type="submit" class="btn btn-adm">Guardar produto</button>
          <?php if ($produtoEditar): ?><a href="catalogo.php?aba=produtos" class="btn btn-ghost">Cancelar</a><?php endif; ?>
        </div>
      </form>
    </div>

    <?php if ($verAvaliacoesId): ?>
      <div class="adm-form-card" id="cardAvaliacoes">
        <h2>Avaliações do produto #<?= $verAvaliacoesId ?></h2>
        <p><strong>Média:</strong> <?= number_format((float) $resumoAvaliacoes['media'], 1) ?> ★ (<?= (int) $resumoAvaliacoes['total'] ?> avaliações)</p>
        <?php if (empty($produtoAvaliacoes)): ?>
          <p>Ainda não existem avaliações para este produto.</p>
        <?php else: ?>
          <?php foreach ($produtoAvaliacoes as $av): ?>
            <div style="padding:10px 0;border-top:1px solid var(--border)">
              <span class="cat-estrelas"><?= str_repeat('★', (int) $av['pontuacao']) . str_repeat('☆', 5 - (int) $av['pontuacao']) ?></span>
              <span> — <?= htmlspecialchars($av['consumidor_nome'] ?? 'Consumidor', ENT_QUOTES, 'UTF-8') ?> · <?= date('d/m/Y', strtotime($av['data'])) ?></span>
              <?php if (!empty($av['comentario'])): ?><p>"<?= nl2br(htmlspecialchars($av['comentario'], ENT_QUOTES, 'UTF-8')) ?>"</p><?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
        <div class="adm-form-actions"><a href="catalogo.php?aba=produtos" class="btn btn-ghost">Voltar à lista</a></div>
      </div>
    <?php endif; ?>

    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Nome</th><th>Modelo</th><th>Categoria</th><th>Marca</th><th>Preço</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($produtos as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($p['modelo'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($p['categoria'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($p['marca'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format((float) $p['preco_unitario'], 2, ',', '.') ?> €</td>
            <td class="adm-table-actions">
              <a class="adm-icon-link" href="catalogo.php?aba=produtos&editar=<?= $p['id'] ?>" title="Editar">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
              </a>
              <a class="adm-icon-link" href="catalogo.php?aba=produtos&avaliacoes=<?= $p['id'] ?>#cardAvaliacoes" title="Ver avaliações">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
              </a>
              <form method="post" action="catalogo.php" onsubmit="return confirm('Remover este produto?')">
                <input type="hidden" name="acao" value="remover_produto"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="adm-icon-link" title="Remover"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6m5 0V4h4v2"/></svg></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  <?php elseif ($aba === 'pecas'): ?>

    <div class="adm-form-card">
      <h2><?= $pecaEditar ? 'Editar peça #' . $pecaEditar['id'] : 'Nova peça' ?></h2>
      <form method="post" action="catalogo.php" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="guardar_peca">
        <input type="hidden" name="foto_atual" value="<?= htmlspecialchars($pecaEditar['foto'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($pecaEditar): ?><input type="hidden" name="id" value="<?= $pecaEditar['id'] ?>"><?php endif; ?>
        <div class="adm-form-grid">
          <div class="field"><label>Nome</label><input type="text" name="nome" required value="<?= htmlspecialchars($pecaEditar['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Referência</label><input type="text" name="referencia" value="<?= htmlspecialchars($pecaEditar['referencia'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field">
            <label>Tipo</label>
            <select name="tipo">
              <option value="peca" <?= ($pecaEditar['tipo'] ?? '') === 'peca' ? 'selected' : '' ?>>Peça</option>
              <option value="acessorio" <?= ($pecaEditar['tipo'] ?? '') === 'acessorio' ? 'selected' : '' ?>>Acessório</option>
            </select>
          </div>
          <div class="field"><label>Marca</label><input type="text" name="marca" value="<?= htmlspecialchars($pecaEditar['marca'] ?? 'Meireles', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Preço (€)</label><input type="number" step="0.01" min="0" name="preco" required value="<?= htmlspecialchars((string)($pecaEditar['preco'] ?? '0.00'), ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field full">
            <label>Foto</label>
            <div class="adm-foto-row">
              <?php if (!empty($pecaEditar['foto'])): ?>
                <div class="adm-foto-preview"><img src="<?= htmlspecialchars(caminhoFotoAdmin($pecaEditar['foto']), ENT_QUOTES, 'UTF-8') ?>" alt="Foto atual"></div>
              <?php else: ?>
                <div class="adm-foto-vazia"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg></div>
              <?php endif; ?>
              <div class="adm-foto-col">
                <span><?= !empty($pecaEditar['foto']) ? 'Foto atual da peça. Carrega um novo ficheiro para a substituir.' : 'Ainda sem foto. Carrega uma imagem para esta peça.' ?></span>
                <input type="file" name="foto" accept="image/png, image/jpeg, image/webp">
              </div>
            </div>
          </div>
        </div>
        <div class="adm-form-actions">
          <button type="submit" class="btn btn-adm">Guardar peça</button>
          <?php if ($pecaEditar): ?><a href="catalogo.php?aba=pecas" class="btn btn-ghost">Cancelar</a><?php endif; ?>
        </div>
      </form>
    </div>

    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Nome</th><th>Referência</th><th>Tipo</th><th>Marca</th><th>Preço</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($pecas as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($p['referencia'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $p['tipo'] === 'peca' ? 'Peça' : 'Acessório' ?></td>
            <td><?= htmlspecialchars($p['marca'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format((float) $p['preco'], 2, ',', '.') ?> €</td>
            <td class="adm-table-actions">
              <a class="adm-icon-link" href="catalogo.php?aba=pecas&editar=<?= $p['id'] ?>" title="Editar">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
              </a>
              <form method="post" action="catalogo.php" onsubmit="return confirm('Remover esta peça?')">
                <input type="hidden" name="acao" value="remover_peca"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="adm-icon-link" title="Remover"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6m5 0V4h4v2"/></svg></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  <?php elseif ($aba === 'consumiveis'): ?>

    <div class="adm-form-card">
      <h2><?= $consumivelEditar ? 'Editar consumível #' . $consumivelEditar['id'] : 'Novo consumível' ?></h2>
      <form method="post" action="catalogo.php" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="guardar_consumivel">
        <input type="hidden" name="foto_atual" value="<?= htmlspecialchars($consumivelEditar['foto'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($consumivelEditar): ?><input type="hidden" name="id" value="<?= $consumivelEditar['id'] ?>"><?php endif; ?>
        <div class="adm-form-grid">
          <div class="field"><label>Nome</label><input type="text" name="nome" required value="<?= htmlspecialchars($consumivelEditar['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Tipo</label><input type="text" name="tipo" value="<?= htmlspecialchars($consumivelEditar['tipo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field"><label>Preço (€)</label><input type="number" step="0.01" min="0" name="preco" required value="<?= htmlspecialchars((string)($consumivelEditar['preco'] ?? '0.00'), ENT_QUOTES, 'UTF-8') ?>"></div>
          <div class="field full">
            <label>Foto</label>
            <div class="adm-foto-row">
              <?php if (!empty($consumivelEditar['foto'])): ?>
                <div class="adm-foto-preview"><img src="<?= htmlspecialchars(caminhoFotoAdmin($consumivelEditar['foto']), ENT_QUOTES, 'UTF-8') ?>" alt="Foto atual"></div>
              <?php else: ?>
                <div class="adm-foto-vazia"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg></div>
              <?php endif; ?>
              <div class="adm-foto-col">
                <span><?= !empty($consumivelEditar['foto']) ? 'Foto atual do consumível. Carrega um novo ficheiro para a substituir.' : 'Ainda sem foto. Carrega uma imagem para este consumível.' ?></span>
                <input type="file" name="foto" accept="image/png, image/jpeg, image/webp">
              </div>
            </div>
          </div>
          <div class="field full"><label>Descrição</label><textarea name="descricao" rows="2"><?= htmlspecialchars($consumivelEditar['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></div>
        </div>
        <div class="adm-form-actions">
          <button type="submit" class="btn btn-adm">Guardar consumível</button>
          <?php if ($consumivelEditar): ?><a href="catalogo.php?aba=consumiveis" class="btn btn-ghost">Cancelar</a><?php endif; ?>
        </div>
      </form>
    </div>

    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Nome</th><th>Tipo</th><th>Preço</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($consumiveis as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['nome'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['tipo'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format((float) $c['preco'], 2, ',', '.') ?> €</td>
            <td class="adm-table-actions">
              <a class="adm-icon-link" href="catalogo.php?aba=consumiveis&editar=<?= $c['id'] ?>" title="Editar">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
              </a>
              <form method="post" action="catalogo.php" onsubmit="return confirm('Remover este consumível?')">
                <input type="hidden" name="acao" value="remover_consumivel"><input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button type="submit" class="adm-icon-link" title="Remover"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6m5 0V4h4v2"/></svg></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  <?php elseif ($aba === 'compatibilidades'): ?>

    <div class="adm-form-card">
      <h2>Nova compatibilidade entre peças</h2>
      <form method="post" action="catalogo.php">
        <input type="hidden" name="acao" value="add_compatibilidade">
        <div class="adm-form-grid">
          <div class="field">
            <label>Peça original</label>
            <select name="original" required>
              <?php foreach ($pecas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Peça substituta</label>
            <select name="substituta" required>
              <?php foreach ($pecas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field full"><label>Observações</label><input type="text" name="observacoes"></div>
        </div>
        <div class="adm-form-actions"><button type="submit" class="btn btn-adm">Adicionar compatibilidade</button></div>
      </form>
    </div>

    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Peça original</th><th>Peça substituta</th><th>Observações</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($compatibilidades as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['original_nome'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['substituta_nome'], ENT_QUOTES, 'UTF-8') ?></td>
            <td class="adm-td-wrap"><?= htmlspecialchars($c['observacoes'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
            <td class="adm-table-actions">
              <form method="post" action="catalogo.php" onsubmit="return confirm('Remover esta compatibilidade?')">
                <input type="hidden" name="acao" value="remover_compatibilidade">
                <input type="hidden" name="original" value="<?= $c['peca_original_id'] ?>">
                <input type="hidden" name="substituta" value="<?= $c['peca_substituta_id'] ?>">
                <button type="submit" class="adm-icon-link" title="Remover"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6m5 0V4h4v2"/></svg></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<script src="/lsis1/meireles-connect-lsis1_grupo01/JS/pesquisaTabela.js"></script>

</body>
</html>
