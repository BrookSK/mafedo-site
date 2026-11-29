<?php
// Sobre nós: história, evolução, liderança, equipe técnica, padrão Mafedo e
// missão/visão/valores. Textos: Painel > Textos e imagens do site > Sobre nós / Geral.
// Não repete o conteúdo da página inicial (números, portfólio, método).
$milestones = content_items('sobre', 'evolucao_itens');
$founders = content_items('sobre', 'fundadores_itens');
$teamPhotos = content_items('sobre', 'equipe_fotos');
?>

<!-- HISTÓRIA -->
<section class="section page-top">
    <div class="container">
        <div class="about-intro">
            <div class="about-intro__text reveal">
                <?php if (c('sobre.intro_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('sobre.intro_eyebrow')) ?></p><?php endif; ?>
                <h1 class="display"><?= e(c('sobre.intro_title')) ?></h1>
                <div class="about-intro__body prose-text"><?= content_paragraphs(c('sobre.intro_text')) ?></div>
            </div>
            <figure class="about-intro__media reveal" data-delay="1">
                <?= picture(c('sobre.intro_image'), c('sobre.intro_title')) ?>
            </figure>
        </div>
    </div>
</section>

<!-- EVOLUÇÃO -->
<?php if ($milestones): ?>
<section class="section section--soft">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('sobre.evo_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('sobre.evo_eyebrow')) ?></p><?php endif; ?>
            <h2><?= e(c('sobre.evo_title')) ?></h2>
        </div>
        <ol class="timeline">
            <?php foreach ($milestones as $i => $m): ?>
                <li class="timeline__item reveal" data-delay="<?= $i % 3 ?>">
                    <span class="timeline__period"><?= e($m['period']) ?></span>
                    <?php if ($m['title'] !== ''): ?><h3><?= e($m['title']) ?></h3><?php endif; ?>
                    <?php if ($m['text'] !== ''): ?><p class="muted"><?= e($m['text']) ?></p><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<!-- LIDERANÇA -->
<?php if ($founders): ?>
<section class="section">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('sobre.founders_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('sobre.founders_eyebrow')) ?></p><?php endif; ?>
            <h2><?= e(c('sobre.founders_title')) ?></h2>
        </div>
        <div class="people">
            <?php foreach ($founders as $i => $p): ?>
                <article class="person reveal" data-delay="<?= $i % 3 ?>">
                    <div class="person__photo"><?= media_or_placeholder($p['photo'], $p['name'], 'Foto a enviar') ?></div>
                    <h3><?= e($p['name']) ?></h3>
                    <?php if ($p['role'] !== ''): ?><p class="person__role"><?= e($p['role']) ?></p><?php endif; ?>
                    <?php if ($p['text'] !== ''): ?><p class="muted"><?= e($p['text']) ?></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- EQUIPE TÉCNICA -->
<section class="section section--soft">
    <div class="container">
        <div class="sx-head sx-head--row reveal">
            <div>
                <?php if (c('sobre.team_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('sobre.team_eyebrow')) ?></p><?php endif; ?>
                <h2><?= e(c('sobre.team_title')) ?></h2>
            </div>
            <?php if (c('sobre.team_text') !== ''): ?><p class="muted"><?= e(c('sobre.team_text')) ?></p><?php endif; ?>
        </div>
        <?php if ($teamPhotos): ?>
        <div class="team-photos team-photos--<?= count($teamPhotos) ?>">
            <?php foreach ($teamPhotos as $i => $tp): ?>
                <figure class="team-photo reveal" data-delay="<?= $i % 3 ?>">
                    <?= media_or_placeholder($tp['image'], $tp['caption'], 'Foto a enviar') ?>
                    <figcaption><?= e($tp['caption']) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- O PADRÃO MAFEDO -->
<?php $this->partial('site/partials/diffs', ['full' => true]); ?>

<!-- MISSÃO, VISÃO E VALORES (só nesta página) -->
<?php $this->partial('site/partials/mvv'); ?>

<?php $this->partial('site/partials/contact-band'); ?>
