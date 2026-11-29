<?php
// Página de cada obra: ficha técnica, desafio técnico, particularidades,
// contribuição da Mafedo e galeria de detalhes. Dados: Painel > Projetos.
$spec = [
    c('projetos.label_name')      => $project['title'] ?? '',
    c('projetos.label_segment')   => $project['category'] ?? '',
    c('projetos.label_location')  => $project['location'] ?? '',
    c('projetos.label_area')      => $project['area'] ?? '',
    c('projetos.label_scope')     => $project['scope'] ?? '',
    c('projetos.label_duration')  => $project['duration'] ?? '',
    c('projetos.label_architect') => $project['architect'] ?? '',
    c('projetos.label_execution') => c('projetos.execution_value'),
];
$spec = array_filter($spec, static fn ($v) => trim((string) $v) !== '');
$story = array_filter([
    c('projetos.challenge_title')    => trim((string) ($project['challenge'] ?? '')),
    c('projetos.execution_title')    => trim((string) ($project['execution_notes'] ?? '')),
    c('projetos.contribution_title') => trim((string) ($project['contribution'] ?? '')),
], static fn ($v) => $v !== '');
?>
<!-- TOPO da obra -->
<section class="detail-hero">
    <div class="detail-hero__media">
        <?= picture($project['main_image'] ?? null, (string) $project['title'], 'fetchpriority="high" decoding="async"') ?>
    </div>
    <div class="detail-hero__overlay"></div>
    <div class="container">
        <div class="detail-hero__inner">
            <?php if (!empty($project['category'])): ?><p class="eyebrow eyebrow--light"><?= e($project['category']) ?></p><?php endif; ?>
            <h1 class="display"><?= e($project['title']) ?></h1>
            <?php if (!empty($project['challenge_title'])): ?>
                <p class="detail-hero__challenge"><?= e(c('home.challenge_label')) ?>: <?= e($project['challenge_title']) ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container project-body">
        <aside class="spec reveal">
            <h2 class="spec__title"><?= e(c('projetos.spec_title')) ?></h2>
            <dl>
                <?php foreach ($spec as $k => $v): ?>
                    <div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
                <?php endforeach; ?>
            </dl>
        </aside>

        <div class="project-story">
            <?php if (!empty($project['description'])): ?>
                <div class="reveal">
                    <h2><?= e(c('projetos.about_title')) ?></h2>
                    <div class="prose-text"><?= content_paragraphs((string) $project['description']) ?></div>
                </div>
            <?php endif; ?>

            <?php foreach ($story as $title => $text): ?>
                <div class="story-block reveal">
                    <h3><?= e($title) ?></h3>
                    <div class="muted"><?= content_paragraphs($text) ?></div>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($characteristics)): ?>
                <div class="story-block reveal">
                    <h3><?= e(c('projetos.features_title')) ?></h3>
                    <ul class="list-check">
                        <?php foreach ($characteristics as $ch): ?><li><?= e($ch) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($images)): ?>
<section class="section section--soft">
    <div class="container">
        <div class="sx-head reveal"><p class="eyebrow"><?= e(c('projetos.gallery_eyebrow')) ?></p><h2><?= e(c('projetos.gallery_title')) ?></h2></div>
        <div class="gallery gallery--<?= min(count($images), 4) ?>">
            <?php foreach ($images as $img): ?>
                <a href="<?= e(upload_url($img['image'])) ?>" data-lightbox data-alt="<?= e($img['alt_text'] ?: $project['title']) ?>" class="reveal">
                    <?= picture($img['image'], (string) ($img['alt_text'] ?: $project['title'])) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="section cta-band">
    <div class="container reveal">
        <h2 class="display"><?= e(c('projetos.cta_title')) ?></h2>
        <div class="btn-group cta-band__actions">
            <a class="btn btn--light" href="<?= e(url('/contato')) ?>"><?= e(c('projetos.cta_btn1')) ?></a>
            <a class="btn btn--outline" href="<?= e(url('/projetos')) ?>"><?= e(c('projetos.cta_btn2')) ?></a>
        </div>
    </div>
</section>

<?php if (!empty($related)): ?>
<section class="section">
    <div class="container">
        <div class="sx-head reveal"><h2><?= e(c('projetos.related_title')) ?></h2></div>
        <div class="works works--related">
            <?php foreach ($related as $i => $p): ?>
                <?php $this->partial('site/partials/work-card', ['p' => $p, 'i' => $i, 'challengeLabel' => c('home.challenge_label')]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
