<?php
// Método Mafedo: etapas (Geral > Etapas do método), segurança e transparência,
// responsabilidade técnica. Textos: Painel > Textos e imagens do site > Método Mafedo / Geral.
$steps = content_items('geral', 'metodo_itens');
$safe = content_items('metodo', 'seguranca_itens');
$certs = content_lines(c('geral.certifications'));
?>

<!-- TOPO -->
<section class="section page-top">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('metodo.head_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('metodo.head_eyebrow')) ?></p><?php endif; ?>
            <h1 class="display"><?= e(c('metodo.head_title')) ?></h1>
            <?php if (c('metodo.head_text') !== ''): ?><p class="lead"><?= nl2br(e(c('metodo.head_text'))) ?></p><?php endif; ?>
        </div>
    </div>
</section>

<!-- ETAPAS, COM FOTOS INTERNAS -->
<?php if ($steps): ?>
<section class="section section--flush-top">
    <div class="container">
        <div class="method-rows">
            <?php foreach ($steps as $i => $st): ?>
                <article class="method-row reveal">
                    <figure class="method-row__media"><?= media_or_placeholder($st['image'], $st['title'], 'Foto interna a enviar') ?></figure>
                    <div class="method-row__body">
                        <span class="method__n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <h2><?= e($st['title']) ?></h2>
                        <p class="muted"><?= e($st['text']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SUA OBRA CONDUZIDA COM SEGURANÇA E TRANSPARÊNCIA -->
<?php if ($safe): ?>
<section class="section section--soft" id="transparencia">
    <div class="container">
        <div class="safe">
            <div class="safe__head reveal">
                <?php if (c('metodo.safe_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('metodo.safe_eyebrow')) ?></p><?php endif; ?>
                <h2 class="display"><?= e(c('metodo.safe_title')) ?></h2>
                <?php if (c('metodo.safe_text') !== ''): ?><p class="muted"><?= e(c('metodo.safe_text')) ?></p><?php endif; ?>
                <?php if (c('metodo.safe_image') !== ''): ?>
                    <figure class="safe__media"><?= picture(c('metodo.safe_image'), c('metodo.safe_title')) ?></figure>
                <?php endif; ?>
            </div>
            <dl class="safe__list">
                <?php foreach ($safe as $i => $s): ?>
                    <div class="safe__item reveal" data-delay="<?= $i % 3 ?>">
                        <dt><?= e($s['title']) ?></dt>
                        <?php if ($s['text'] !== ''): ?><dd><?= e($s['text']) ?></dd><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- RESPONSABILIDADE TÉCNICA -->
<?php if (c('geral.cred_title') !== '' || c('geral.crea') !== ''): ?>
<section class="section">
    <div class="container">
        <div class="cred reveal">
            <span class="cred__ico"><?= icon('shield') ?></span>
            <div>
                <h2><?= e(c('geral.cred_title')) ?></h2>
                <?php if (c('geral.cred_text') !== ''): ?><p class="muted"><?= e(c('geral.cred_text')) ?></p><?php endif; ?>
                <ul class="cred__list">
                    <?php if (c('geral.crea') !== ''): ?><li><?= e(c('geral.crea')) ?></li><?php endif; ?>
                    <?php foreach ($certs as $cert): ?><li><?= e($cert) ?></li><?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $this->partial('site/partials/contact-band'); ?>
