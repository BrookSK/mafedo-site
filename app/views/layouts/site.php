<?php
use App\Models\Setting;

$meta = $meta ?? [];
$companyName = (string) Setting::get('company_name', 'Mafedo Engenharia');
$siteTitle = (string) Setting::get('seo_site_title', $companyName);

$pageTitle = $meta['title'] ?? $siteTitle;
$metaDesc = $meta['description'] ?? (string) Setting::get('seo_meta_description', '');
$canonical = $meta['canonical'] ?? (base_url() . ($_SERVER['REQUEST_URI'] ?? '/'));
$canonical = strtok($canonical, '?'); // remove querystring do canonical
$ogImageSetting = (string) Setting::get('seo_og_image', '');
$ogImage = ($meta['og_image'] ?? '') ?: ($ogImageSetting !== '' ? upload_url($ogImageSetting) : asset('images/brand/og-mafedo.jpg'));
$ogType = $meta['og_type'] ?? 'website';
$ga = (string) Setting::get('seo_google_analytics', '');
$searchConsole = (string) Setting::get('seo_search_console', '');
$structured = $meta['structured'] ?? null;
$robots = $meta['robots'] ?? 'index, follow';
// Páginas com hero escuro (home, projeto) usam header transparente sobre a imagem;
// as demais usam header sólido desde o topo para o menu ter contraste.
$heroHeader = !empty($meta['hero_header']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102438">
    <title><?= e($pageTitle) ?></title>
    <?php if ($metaDesc !== ''): ?><meta name="description" content="<?= e($metaDesc) ?>"><?php endif; ?>
    <meta name="robots" content="<?= e($robots) ?>">
    <meta name="author" content="<?= e($companyName) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <?php if ($searchConsole !== ''): ?><meta name="google-site-verification" content="<?= e($searchConsole) ?>"><?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:site_name" content="<?= e($companyName) ?>">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDesc) ?>">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <?php if ($ogImage !== ''): ?><meta property="og:image" content="<?= e($ogImage) ?>"><meta property="og:image:alt" content="<?= e($companyName) ?>"><?php endif; ?>

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaDesc) ?>">
    <?php if ($ogImage !== ''): ?><meta name="twitter:image" content="<?= e($ogImage) ?>"><?php endif; ?>

    <?php if (Setting::get('company_favicon')): ?>
        <link rel="icon" href="<?= e(upload_url((string) Setting::get('company_favicon'))) ?>">
    <?php else: ?>
        <!-- Símbolo oficial da marca (recortado da logo) -->
        <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('images/brand/favicon-32.png')) ?>">
        <link rel="icon" type="image/png" sizes="48x48" href="<?= e(asset('images/brand/favicon-48.png')) ?>">
    <?php endif; ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('images/brand/apple-touch-icon.png')) ?>">
    <link rel="manifest" href="<?= e(base_url()) ?>/site.webmanifest">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Manrope (texto e títulos) + Cormorant Garamond (títulos pontuais), conforme a revisão do cliente -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="style" href="<?= e(asset('css/site.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">

    <?php if ($structured !== null): ?>
        <script type="application/ld+json"><?= json_encode($structured, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>

    <?php // LGPD: o Google Analytics só é carregado pelo site.js depois que o visitante clica em "Aceitar" no aviso de cookies. ?>
</head>
<body class="<?= $heroHeader ? 'has-hero' : 'no-hero' ?>"<?= $ga !== '' ? ' data-ga="' . e($ga) . '"' : '' ?>>
    <?php $this->partial('site/partials/header'); ?>

    <main id="conteudo">
        <?= $this->content() ?>
    </main>

    <?php $this->partial('site/partials/footer'); ?>
    <?php $this->partial('site/partials/floats'); ?>

    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
