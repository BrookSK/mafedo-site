<?php
// Expertise: Painel > Textos e imagens do site > Expertise. A lista vem de Painel > Serviços.
?>
<section class="section page-top">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('servicos.head_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('servicos.head_eyebrow')) ?></p><?php endif; ?>
            <h1 class="display"><?= e(c('servicos.head_title')) ?></h1>
            <?php if (c('servicos.head_text') !== ''): ?><p class="lead"><?= nl2br(e(c('servicos.head_text'))) ?></p><?php endif; ?>
        </div>

        <?php if (empty($services)): ?>
            <div class="empty-state reveal">
                <p>Os segmentos serão exibidos aqui assim que forem cadastrados no painel.</p>
            </div>
        <?php else: ?>
            <div class="svc-list">
                <?php foreach ($services as $i => $s): ?>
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
        <?php endif; ?>
    </div>
</section>

<section class="section section--soft">
    <div class="container split">
        <div class="split__content reveal">
            <?php if (c('servicos.feature_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('servicos.feature_eyebrow')) ?></p><?php endif; ?>
            <h2><?= e(c('servicos.feature_title')) ?></h2>
            <?= content_paragraphs(c('servicos.feature_text'), 'muted') ?>
            <?php if (c('servicos.feature_btn') !== ''): ?>
                <div class="btn-group" style="margin-top:28px">
                    <a class="btn btn--ghost-dark" href="<?= e(url('/projetos')) ?>"><?= e(c('servicos.feature_btn')) ?> <span class="arrow">→</span></a>
                </div>
            <?php endif; ?>
        </div>
        <figure class="split__media reveal" data-delay="1">
            <?= picture(c('servicos.feature_image'), c('servicos.feature_title')) ?>
        </figure>
    </div>
</section>

<?php if (c('servicos.method_title') !== ''): ?>
<section class="section section--tight">
    <div class="container link-band reveal">
        <h2><?= e(c('servicos.method_title')) ?></h2>
        <?php if (c('servicos.method_btn') !== ''): ?>
            <a class="btn btn--dark" href="<?= e(url('/metodo')) ?>"><?= e(c('servicos.method_btn')) ?> <span class="arrow">→</span></a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php $this->partial('site/partials/contact-band'); ?>
