<?php
use App\Models\Setting;
$companyName = (string) Setting::get('company_name', 'Mafedo Engenharia');
// Padrão: logo oficial horizontal em versão clara (o header é escuro).
$logo = (string) (Setting::get('logo_header') ?: Setting::get('company_logo') ?: '/assets/images/brand/logo-horizontal-branco.png');
$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
// Rótulos editáveis em Painel > Textos e imagens do site > Geral > Menu.
$navItems = array_filter([
    '/'         => c('geral.nav_home'),
    '/sobre'    => c('geral.nav_about'),
    '/servicos' => c('geral.nav_services'),
    '/projetos' => c('geral.nav_projects'),
    '/metodo'   => c('geral.nav_method'),
    '/contato'  => c('geral.nav_contact'),
], static fn ($label) => trim($label) !== '');
$navCta = c('geral.nav_cta');
$isActive = static function (string $href) use ($path): string {
    if ($href === '/') return $path === '/' ? ' is-active' : '';
    return str_starts_with($path, $href) ? ' is-active' : '';
};
?>
<header class="site-header">
    <div class="container">
        <a class="brand" href="<?= e(url('/')) ?>" aria-label="<?= e($companyName) ?>, página inicial">
            <?php if ($logo !== ''): ?>
                <img src="<?= e(upload_url($logo)) ?>" alt="<?= e($companyName) ?>" class="brand__img">
            <?php else: ?>
                <span class="brand__word">MAFEDO<span class="brand__dot">.</span></span>
                <span class="brand__tag">ENGENHARIA</span>
            <?php endif; ?>
        </a>

        <nav class="nav" id="mainNav" aria-label="Navegação principal">
            <?php foreach ($navItems as $href => $label): ?>
                <a class="<?= trim($isActive($href)) ?>" href="<?= e(url($href)) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <?php if ($navCta !== ''): ?>
            <div class="nav__cta">
                <a class="btn" href="<?= e(url('/contato')) ?>"><?= e($navCta) ?></a>
            </div>
            <?php endif; ?>
        </nav>

        <div class="header-cta">
            <?php if ($navCta !== ''): ?><a class="btn" href="<?= e(url('/contato')) ?>"><?= e($navCta) ?></a><?php endif; ?>
            <button class="nav-toggle" aria-label="Abrir menu" aria-controls="mainNav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
    <div class="nav-backdrop" id="navBackdrop" aria-hidden="true"></div>
</header>
