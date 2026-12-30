<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}

$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $codigos = $_POST['permissoes'] ?? [];
    $res = guardarPermissoesTipo($tipo, $codigos);
    $sucesso = $res['sucesso'];
}

$matriz = obterMatrizPermissoes();
$rotulosTipo = ['admin' => 'Admin', 'responsavel' => 'Responsável de loja', 'cat' => 'CAT', 'consumidor' => 'Consumidor'];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de permissões — Área Administrador</title>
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
      <div class="adm-head-acoes">
        <a href="utilizadores.php" class="btn-registar-garantia">Gestão de utilizadores</a>
        <a href="painel.php" class="btn-registar-garantia">Voltar ao menu</a>
      </div>
    </div>
    <h1>Gestão de permissões</h1>
    <p>Define que módulos cada perfil de utilizador pode aceder. As alterações aplicam-se imediatamente.</p>
  </div>

  <?php if ($sucesso): ?><p class="adm-msg-ok">Permissões guardadas com sucesso.</p><?php endif; ?>

  <?php foreach ($rotulosTipo as $tipo => $rotulo): ?>
    <div class="adm-form-card">
      <h2><?= $rotulo ?></h2>
      <form method="post" action="permissoes.php">
        <input type="hidden" name="tipo" value="<?= $tipo ?>">
        <div class="adm-table-wrap" style="margin-bottom:16px;">
          <table class="adm-table adm-perm-table">
            <thead><tr><th>Permissão</th><th>Ativa</th></tr></thead>
            <tbody>
              <?php foreach (ADMIN_PERMISSOES_DISPONIVEIS as $codigo => $nome): ?>
              <tr>
                <td><?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <input type="checkbox" name="permissoes[]" value="<?= $codigo ?>"
                    <?= in_array($codigo, $matriz[$tipo] ?? [], true) ? 'checked' : '' ?>
                    <?= $tipo === 'admin' ? 'title="Recomenda-se manter o admin com acesso total"' : '' ?>>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <button type="submit" class="btn btn-adm">Guardar permissões de "<?= $rotulo ?>"</button>
      </form>
    </div>
  <?php endforeach; ?>

</main>

<?php include '../../includes/footer.php'; ?>

</body>
</html>
