<?php
// Todos os textos e imagens: Painel > Textos e imagens do site > Página inicial / Geral.
// Ordem (revisão do cliente): 01 abertura, 02 números, 03 portfólio selecionado,
// 04 expertise, 05 método, 06 apresentação, 07 arquitetos, 08 depoimentos,
// 09 convite para atendimento, 10 rodapé.
$waLink = whatsapp_link();
$jumps = array_filter([
    '#portfolio'      => c('home.jump_projects'),
    '#expertise'      => c('home.jump_services'),
    '#metodo'         => c('home.jump_method'),
    '#intro'          => c('home.jump_about'),
    '#contato-rapido' => c('home.jump_contact'),
], static fn ($l) => trim($l) !== '');
$steps = content_items('geral', 'metodo_itens');
$partners = content_items('home', 'parceiros_itens');
$testimonials = content_items('home', 'depoimentos_itens');
?>

<!-- 01 ABERTURA -->
<section class="hero">
    <div class="hero__media">
        <?= picture(c('home.hero_image'), '', 'fetchpriority="high" decoding="async"') ?>
    </div>
    <div class="hero__overlay"></div>
    <div class="container">
        <div class="hero__inner">
            <?php if (c('home.hero_eyebrow') !== ''): ?><p class="eyebrow eyebrow--light"><?= e(c('home.hero_eyebrow')) ?></p><?php endif; ?>
            <h1 class="display"><?= e(c('home.hero_title')) ?></h1>
            <?php if (c('home.hero_subtitle') !== ''): ?><p class="lead"><?= nl2br(e(c('home.hero_subtitle'))) ?></p><?php endif; ?>
            <div class="btn-group">
                <?php if (c('home.hero_btn1') !== ''): ?>
                    <a class="btn btn--light" href="#portfolio"><?= e(c('home.hero_btn1')) ?></a>
                <?php endif; ?>
                <?php if (c('home.hero_btn2') !== ''): ?>
                    <a class="btn btn--outline" href="<?= e($waLink !== '' ? $waLink : url('/contato')) ?>"<?= $waLink !== '' ? ' target="_blank" rel="noopener"' : '' ?>><?= e(c('home.hero_btn2')) ?></a>
                <?php endif; ?>
            </div>
            <?php if (c('geral.tagline') !== ''): ?><p class="hero__signature"><?= e(c('geral.tagline')) ?></p><?php endif; ?>
        </div>
    </div>
    <?php if ($jumps): ?>
    <nav class="hero__jump" aria-label="Atalhos da página">
        <?php foreach ($jumps as $href => $label): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?>
    </nav>
    <?php endif; ?>
</section>

<!-- 02 NÚMEROS -->
<?php $this->partial('site/partials/numbers'); ?>

<!-- 03 PORTFÓLIO SELECIONADO -->
<section class="section section--soft" id="portfolio">
    <div class="container">
        <div class="sx-head sx-head--row reveal">
            <div>
                <?php if (c('home.projects_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('home.projects_eyebrow')) ?></p><?php endif; ?>
                <h2><?= e(c('home.projects_title')) ?></h2>
            </div>
            <?php if (c('home.projects_text') !== ''): ?><p class="muted"><?= e(c('home.projects_text')) ?></p><?php endif; ?>
        </div>

        <?php if (empty($featuredProjects)): ?>
            <div class="empty-state reveal"><p><?= e(c('projetos.empty_text')) ?></p></div>
        <?php else: ?>
            <div class="works">
                <?php foreach ($featuredProjects as $i => $p): ?>
                    <?php $this->partial('site/partials/work-card', ['p' => $p, 'i' => $i, 'challengeLabel' => c('home.challenge_label')]); ?>
                <?php endforeach; ?>
            </div>
            <?php if (c('home.projects_btn') !== ''): ?>
                <div class="btn-group btn-group--center" style="margin-top:48px">
                    <a class="btn btn--ghost-dark" href="<?= e(url('/projetos')) ?>"><?= e(c('home.projects_btn')) ?> <span class="arrow">→</span></a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<!-- 04 NOSSA EXPERTISE -->
<?php if (!empty($featuredServices)): ?>
<section class="section" id="expertise">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('home.services_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('home.services_eyebrow')) ?></p><?php endif; ?>
            <h2><?= e(c('home.services_title')) ?></h2>
        </div>
        <div class="svc-list">
            <?php foreach ($featuredServices as $i => $s): ?>
                <a class="svc-row reveal" data-delay="<?= $i % 3 ?>" href="<?= e(url('/servicos/' . $s['slug'])) ?>">
                    <span class="svc-row__ico"><?= icon(service_icon_name(($s['icon'] ?? '') ?: $s['slug'] . ' ' . $s['title'])) ?></span>
                    <span>
                        <span class="svc-row__title"><?= e($s['title']) ?></span>
                        <?php if (!empty($s['short_description'])): ?><span class="svc-row__desc"><?= e($s['short_description']) ?></span><?php endif; ?>
                    </span>
                    <span class="svc-row__go" aria-hidden="true"><?= icon('arrow') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 05 MÉTODO DE TRABALHO -->
<?php if ($steps): ?>
<section class="section section--navy" id="metodo">
    <div class="container">
        <div class="sx-head sx-head--row reveal">
            <div>
                <p class="eyebrow"><?= e(c('geral.method_eyebrow')) ?></p>
                <h2><?= e(c('geral.method_title')) ?></h2>
            </div>
            <?php if (c('geral.method_text') !== ''): ?><p class="muted"><?= e(c('geral.method_text')) ?></p><?php endif; ?>
        </div>
        <ol class="method">
            <?php foreach ($steps as $i => $st): ?>
                <li class="method__step reveal" data-delay="<?= $i % 3 ?>">
                    <span class="method__n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <h3><?= e($st['title']) ?></h3>
                    <p><?= e($st['text']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
        <?php if (c('geral.method_btn') !== ''): ?>
            <div class="btn-group" style="margin-top:48px">
                <a class="btn btn--outline" href="<?= e(url('/metodo')) ?>"><?= e(c('geral.method_btn')) ?> <span class="arrow">→</span></a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- 06 APRESENTAÇÃO DA MAFEDO -->
<section class="section" id="intro">
    <div class="container split">
        <div class="split__content reveal">
            <?php if (c('home.about_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('home.about_eyebrow')) ?></p><?php endif; ?>
            <h2 class="display"><?= e(c('home.about_title')) ?></h2>
            <div class="prose-text"><?= content_paragraphs(c('home.about_text')) ?></div>
            <?php if (c('home.about_btn') !== ''): ?>
                <div class="btn-group" style="margin-top:28px">
                    <a class="btn btn--ghost-dark" href="<?= e(url('/sobre')) ?>"><?= e(c('home.about_btn')) ?> <span class="arrow">→</span></a>
                </div>
            <?php endif; ?>
        </div>
        <figure class="split__media split__media--tall reveal" data-delay="1">
            <?= picture(c('home.about_image'), c('home.about_title')) ?>
        </figure>
    </div>
</section>

<!-- 07 PARCERIA COM ARQUITETOS -->
<section class="section section--soft" id="arquitetos">
    <div class="container split split--text-first">
        <figure class="split__media reveal">
            <?= picture(c('home.arch_image'), c('home.arch_title')) ?>
        </figure>
        <div class="split__content reveal" data-delay="1">
            <?php if (c('home.arch_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('home.arch_eyebrow')) ?></p><?php endif; ?>
            <h2 class="display"><?= e(c('home.arch_title')) ?></h2>
            <div class="prose-text"><?= content_paragraphs(c('home.arch_text')) ?></div>
            <?php if (c('home.arch_btn') !== ''): ?>
                <div class="btn-group" style="margin-top:28px">
                    <a class="btn btn--dark" href="<?= e($waLink !== '' ? $waLink : url('/contato')) ?>"<?= $waLink !== '' ? ' target="_blank" rel="noopener"' : '' ?>><?= e(c('home.arch_btn')) ?></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($partners): ?>
    <div class="container">
        <div class="partners reveal">
            <?php if (c('home.partners_title') !== ''): ?><p class="partners__title"><?= e(c('home.partners_title')) ?></p><?php endif; ?>
            <ul class="partners__list">
                <?php foreach ($partners as $pt): ?>
                    <li><?= $pt['logo'] !== '' ? picture($pt['logo'], $pt['name']) : '<span>' . e($pt['name']) . '</span>' ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>
</section>

<!-- 08 DEPOIMENTOS -->
<?php if ($testimonials): ?>
<section class="section" id="depoimentos">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('home.testi_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('home.testi_eyebrow')) ?></p><?php endif; ?>
            <h2><?= e(c('home.testi_title')) ?></h2>
        </div>
        <div class="testimonials">
            <?php foreach ($testimonials as $i => $t): ?>
                <figure class="testimonial reveal" data-delay="<?= $i % 3 ?>">
                    <blockquote><?= nl2br(e($t['quote'])) ?></blockquote>
                    <figcaption>
                        <?php if ($t['name'] !== ''): ?><strong><?= e($t['name']) ?></strong><?php endif; ?>
                        <?php if ($t['role'] !== ''): ?><span><?= e($t['role']) ?></span><?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 09 CONVITE PARA ATENDIMENTO -->
<?php $this->partial('site/partials/contact-band'); ?>
