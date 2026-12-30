<?php
require_once '../../includes/bll/adminBLL.php';

if (!sessaoIniciada() || !ehTipo('admin')) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Área Administrador — Meireles Connect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/index.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCliente.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaCat.css">
<link rel="stylesheet" href="/lsis1/meireles-connect-lsis1_grupo01/CSS/areaAdmin.css">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<main class="area-cliente wrap">

  <div class="ac-head ac-head-adm">
    <span class="eyebrow"><span class="dot"></span>Área Administrador</span>
    <h1>Olá, <?= htmlspecialchars(explode(' ', utilizadorNome())[0], ENT_QUOTES, 'UTF-8') ?>.</h1>
    <p>Gere utilizadores, catálogo, pedidos, encomendas, garantias e consulta relatórios e dashboards de toda a plataforma.</p>
  </div>

  <div class="ac-grid">

    <a href="utilizadores.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
      <h3>Gestão de utilizadores</h3>
      <p>Consumidores, lojas, CATs e admins. Editar, ativar/desativar e geri permissões.</p>
    </a>

    <a href="catalogo.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></div>
      <h3>Gestão do catálogo</h3>
      <p>Produtos, peças, consumíveis, preços, compatibilidades e conteúdos de apoio.</p>
    </a>

    <a href="assistencia.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg></div>
      <h3>Pedidos de assistência</h3>
      <p>Vê todos os pedidos, atribui a um CAT e acompanha o histórico.</p>
    </a>

    <a href="encomendas.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg></div>
      <h3>Gestão de encomendas</h3>
      <p>Acompanha encomendas por estado e por loja. Exporta para Excel.</p>
    </a>

    <a href="garantias.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
      <h3>Gestão de garantias</h3>
      <p>Acesso global às garantias ativas e validação de provas de compra.</p>
    </a>

    <a href="identificacao_pecas.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></div>
      <h3>Identificação de peças</h3>
      <p>Todos os pedidos de identificação de peça submetidos por foto.</p>
    </a>

    <a href="relatorios.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg></div>
      <h3>Relatórios</h3>
      <p>Vendas, encomendas, pedidos de assistência e tempos médios de resolução.</p>
    </a>

    <a href="dashboard.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18.7 8 13 13.7l-3-3L7 13.6"/></svg></div>
      <h3>Dashboard operacional</h3>
      <p>Gráficos interativos com filtragem temporal e comparação entre períodos.</p>
    </a>

    <a href="dashboards_tematicos.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/><circle cx="12" cy="12" r="9"/></svg></div>
      <h3>Dashboards temáticos</h3>
      <p>Financeiro, CEO, Operações de loja e Marketing/Clientes.</p>
    </a>

    <a href="sugestoes.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
      <h3>Sugestões de clientes</h3>
      <p>Consulta as sugestões enviadas pelos clientes para melhorias do portal.</p>
    </a>

    <a href="perguntas.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
      <h3>Perguntas de clientes</h3>
      <p>Perguntas enviadas pelo formulário de contactos. Responde e envia por email.</p>
    </a>

    <a href="conteudos.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg></div>
      <h3>Gestão de Conteúdos</h3>
      <p>Conteúdos de apoio (vídeo) de produtos e peças, e receitas em vídeo.</p>
    </a>

    <a href="perfil.php" class="ac-card ac-card-adm">
      <div class="ac-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
      <h3>O meu perfil</h3>
      <p>Dados pessoais e palavra-passe.</p>
    </a>

  </div>

</main>

<?php include '../../includes/footer.php'; ?>

</body>
</html>
