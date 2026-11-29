<?php
// Portfólio: layout editorial, fotos grandes e legenda abaixo da foto.
// Ordem dos filtros: os 3 segmentos primeiro, depois qualquer outra categoria.
$order = ['Residencial' => 1, 'Corporativo' => 2, 'Comercial' => 3];
$categories = $categories ?? [];
usort($categories, static fn ($a, $b) => ($order[$a] ?? 9) <=> ($order[$b] ?? 9) ?: strcmp($a, $b));
?>
<section class="section page-top">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('projetos.head_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('projetos.head_eyebrow')) ?></p><?php endif; ?>
            <h1 class="display"><?= e(c('projetos.head_title')) ?></h1>
            <?php if (c('projetos.head_text') !== ''): ?><p class="lead"><?= nl2br(e(c('projetos.head_text'))) ?></p><?php endif; ?>
        </div>

        <?php if (count($categories) > 1): ?>
            <div class="filters reveal" role="toolbar" aria-label="Filtrar por segmento">
                <button class="filter is-active" data-filter="all" type="button"><?= e(c('projetos.filter_all')) ?></button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter" data-filter="<?= e($cat) ?>" type="button"><?= e($cat) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($projects)): ?>
            <div class="empty-state reveal">
                <p><?= e(c('projetos.empty_text')) ?></p>
            </div>
        <?php else: ?>
            <div class="works works--page">
                <?php foreach ($projects as $i => $p): ?>
                    <?php $this->partial('site/partials/work-card', ['p' => $p, 'i' => $i, 'challengeLabel' => c('home.challenge_label')]); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php $this->partial('site/partials/contact-band'); ?>
