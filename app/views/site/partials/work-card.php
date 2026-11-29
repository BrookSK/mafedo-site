<?php
// Card editorial de obra: foto grande, legenda abaixo (sem texto sobre a foto).
// Usado na página inicial e no portfólio. Parâmetros: $p (projeto), $i (índice), $challengeLabel.
$challengeLabel = $challengeLabel ?? 'Desafio';
$meta = array_filter([(string) ($p['category'] ?? ''), (string) ($p['location'] ?? '')], static fn ($v) => trim($v) !== '');
?>
<a class="work reveal" data-delay="<?= (int) ($i ?? 0) % 3 ?>" data-category="<?= e($p['category'] ?? '') ?>" href="<?= e(url('/projetos/' . $p['slug'])) ?>">
    <span class="work__media"><?= picture($p['main_image'] ?? null, (string) $p['title']) ?></span>
    <span class="work__cap">
        <?php if ($meta): ?><span class="work__meta"><?= e(implode(' · ', $meta)) ?></span><?php endif; ?>
        <span class="work__title"><?= e($p['title']) ?></span>
        <?php if (!empty($p['challenge_title'])): ?>
            <span class="work__challenge"><em><?= e($challengeLabel) ?>:</em> <?= e($p['challenge_title']) ?></span>
        <?php endif; ?>
    </span>
</a>
