<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/bll/carrinhoBLL.php';
require_once __DIR__ . '/bll/favoritoBLL.php';
$ehCat   = sessaoIniciada() && ehTipo('cat');
$ehAdmin = sessaoIniciada() && ehTipo('admin');
$ehResponsavel = sessaoIniciada() && ehTipo('responsavel');
$ehBackoffice = $ehCat || $ehAdmin || $ehResponsavel;
$carrinhoTotalItens  = $ehBackoffice ? 0 : carrinhoBLL_contarItens();
$favoritosTotalItens = (!$ehBackoffice && favoritoBLL_ehConsumidor()) ? favoritoBLL_contarItens() : 0;
?>
<header>
  <div class="wrap nav">
    <a href="<?= $ehAdmin ? '/lsis1/meireles-connect-lsis1_grupo01/pages/admin/painel.php' : ($ehCat ? '/lsis1/meireles-connect-lsis1_grupo01/pages/cat/painel.php' : ($ehResponsavel ? '/lsis1/meireles-connect-lsis1_grupo01/pages/loja/painel.php' : '/lsis1/meireles-connect-lsis1_grupo01/index.php')) ?>" aria-label="Meireles Connect — início"><img src="/lsis1/meireles-connect-lsis1_grupo01/img/logo.png" alt="Meireles" class="logo"></a>
    <?php if (!$ehBackoffice): ?>
    <nav class="nav-links" aria-label="Principal">
      <a href="/lsis1/meireles-connect-lsis1_grupo01/pages/catalogo.php">Catálogo</a>
      <a href="/lsis1/meireles-connect-lsis1_grupo01/index.php#servicos">Serviços</a>
      <a href="/lsis1/meireles-connect-lsis1_grupo01/pages/catalogo.php?tab=pecas">Peças</a>
      <a href="/lsis1/meireles-connect-lsis1_grupo01/pages/marca.php">A Marca</a>
      <a href="/lsis1/meireles-connect-lsis1_grupo01/index.php#contactos">Contactos</a>
    </nav>
    <?php endif; ?>
    <div class="nav-actions<?= $ehBackoffice ? ' nav-actions-cat' : '' ?>">
      <?php if (!$ehBackoffice && sessaoIniciada() && ehTipo('consumidor')): ?>
      <a class="icon-btn" href="/lsis1/meireles-connect-lsis1_grupo01/pages/favoritos.php" aria-label="Favoritos (<?= $favoritosTotalItens ?> <?= $favoritosTotalItens === 1 ? 'item' : 'itens' ?>)">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17.3 5.8 21l1.6-7.1L2 9.3l7.2-.6L12 2l2.8 6.7 7.2.6-4.9 4.6 1.6 7.1z"/></svg>
        <?php if ($favoritosTotalItens > 0): ?>
        <span class="cart-badge fav-badge"><?= $favoritosTotalItens ?></span>
        <?php endif; ?>
      </a>
      <?php endif; ?>
      <?php if (!$ehBackoffice): ?>
      <a class="icon-btn" href="/lsis1/meireles-connect-lsis1_grupo01/pages/carrinho.php" aria-label="Carrinho (<?= $carrinhoTotalItens ?> <?= $carrinhoTotalItens === 1 ? 'item' : 'itens' ?>)">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
        <?php if ($carrinhoTotalItens > 0): ?>
        <span class="cart-badge"><?= $carrinhoTotalItens ?></span>
        <?php endif; ?>
      </a>
      <?php endif; ?>
      <?php if (sessaoIniciada()): ?>

      <span class="nav-user<?= $ehAdmin ? ' nav-user-adm' : (($ehCat || $ehResponsavel) ? ' nav-user-cat' : '') ?>"><?= $ehBackoffice ? '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>' : '' ?>Olá, <?= htmlspecialchars(utilizadorNome(), ENT_QUOTES, 'UTF-8') ?></span>

      <?php if (!$ehBackoffice): ?>
        <a href="/lsis1/meireles-connect-lsis1_grupo01/pages/area_cliente.php" class="icon-btn" title="Área de cliente" aria-label="Área de cliente">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
      <?php endif; ?>

      <a href="/lsis1/meireles-connect-lsis1_grupo01/pages/logout.php" class="btn <?= $ehBackoffice ? 'btn-logout-cat' : 'btn-ghost' ?>">Sair</a>

    <?php else: ?>
      <a href="/lsis1/meireles-connect-lsis1_grupo01/pages/login.php" class="btn btn-ghost">Entrar</a>
      <a href="/lsis1/meireles-connect-lsis1_grupo01/pages/registar.php" class="btn btn-primary">Criar conta</a>
    <?php endif; ?>
    </div>
  </div>
</header>