<?php
use App\Core\Session;
use App\Models\Setting;

// Textos: Painel > Textos e imagens do site > Contato.
// Telefone, e-mail, endereço e horário: Painel > Configurações > Geral.
$email = (string) Setting::get('contact_email', '');
$phone = (string) Setting::get('contact_phone', '');
$address = (string) Setting::get('contact_address', '');
$hours = (string) Setting::get('business_hours', '');
$waLink = whatsapp_link();
$igLink = instagram_url();

$emailDisplay = $email !== '' ? $email : 'contato@mafedo.com.br';
$addressDisplay = $address !== '' ? $address : 'São Paulo, SP';
$hoursDisplay = $hours !== '' ? $hours : 'Seg. a Sex., 8h às 18h';

$workTypes = ['Residencial', 'Corporativo', 'Comercial'];
$archOptions = ['Sim', 'Não', 'Em desenvolvimento'];

$err = static fn (string $k) => isset($errors[$k]) ? '<span class="field-error">' . e($errors[$k]) . '</span>' : '';
$hasErr = static fn (string $k) => isset($errors[$k]) ? ' has-error' : '';
$flashError = Session::flash('error');
?>
<section class="section page-top">
    <div class="container">
        <div class="sx-head reveal">
            <?php if (c('contato.head_eyebrow') !== ''): ?><p class="eyebrow"><?= e(c('contato.head_eyebrow')) ?></p><?php endif; ?>
            <h1 class="display"><?= e(c('contato.head_title')) ?></h1>
            <?php if (c('contato.head_text') !== ''): ?><p class="lead"><?= nl2br(e(c('contato.head_text'))) ?></p><?php endif; ?>
        </div>

        <div class="contact-grid">
            <div class="reveal" data-delay="1">
                <div class="form-card">
                    <h2 class="form-card__title"><?= e(c('contato.form_title')) ?></h2>
                    <?php if (!empty($sent)): ?>
                        <div class="notice notice--ok" role="status"><?= e(c('contato.form_success')) ?></div>
                    <?php elseif ($flashError): ?>
                        <div class="notice notice--err" role="alert"><?= e($flashError) ?></div>
                    <?php endif; ?>

                    <form class="form" method="post" action="<?= e(url('/contato')) ?>" novalidate>
                        <?= csrf_field() ?>
                        <div class="hp" aria-hidden="true">
                            <label>Não preencha<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <div class="field<?= $hasErr('name') ?>">
                            <label for="name"><?= e(c('contato.field_name')) ?> *</label>
                            <input id="name" name="name" value="<?= e(old('name')) ?>" autocomplete="name" required maxlength="160">
                            <?= $err('name') ?>
                        </div>
                        <div class="row">
                            <div class="field<?= $hasErr('phone') ?>">
                                <label for="phone"><?= e(c('contato.field_phone')) ?> *</label>
                                <input id="phone" type="tel" name="phone" inputmode="tel" autocomplete="tel" placeholder="(11) 90000-0000" value="<?= e(old('phone')) ?>" required maxlength="40">
                                <?= $err('phone') ?>
                            </div>
                            <div class="field<?= $hasErr('email') ?>">
                                <label for="email"><?= e(c('contato.field_email')) ?></label>
                                <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" autocomplete="email" maxlength="160">
                                <?= $err('email') ?>
                            </div>
                        </div>

                        <fieldset class="field choice<?= $hasErr('work_type') ?>">
                            <legend><?= e(c('contato.field_type')) ?></legend>
                            <div class="choice__opts">
                                <?php foreach ($workTypes as $wt): ?>
                                    <label class="choice__opt"><input type="radio" name="work_type" value="<?= e($wt) ?>" <?= old('work_type') === $wt ? 'checked' : '' ?>><span><?= e($wt) ?></span></label>
                                <?php endforeach; ?>
                            </div>
                            <?= $err('work_type') ?>
                        </fieldset>

                        <div class="field<?= $hasErr('location_area') ?>">
                            <label for="location_area"><?= e(c('contato.field_location')) ?></label>
                            <input id="location_area" name="location_area" value="<?= e(old('location_area')) ?>" placeholder="<?= e(c('contato.field_location_ph')) ?>" maxlength="200">
                            <?= $err('location_area') ?>
                        </div>

                        <fieldset class="field choice<?= $hasErr('architecture_project') ?>">
                            <legend><?= e(c('contato.field_arch')) ?></legend>
                            <div class="choice__opts">
                                <?php foreach ($archOptions as $ao): ?>
                                    <label class="choice__opt"><input type="radio" name="architecture_project" value="<?= e($ao) ?>" <?= old('architecture_project') === $ao ? 'checked' : '' ?>><span><?= e($ao) ?></span></label>
                                <?php endforeach; ?>
                            </div>
                            <?= $err('architecture_project') ?>
                        </fieldset>

                        <div class="field<?= $hasErr('message') ?>">
                            <label for="message"><?= e(c('contato.field_message')) ?></label>
                            <textarea id="message" name="message" placeholder="<?= e(c('contato.field_message_ph')) ?>" maxlength="5000"><?= e(old('message')) ?></textarea>
                            <?= $err('message') ?>
                        </div>
                        <div>
                            <button class="btn btn--dark btn--block" type="submit"><?= e(c('contato.form_button')) ?></button>
                            <?php if (c('contato.form_note') !== ''): ?>
                                <p class="form-note"><?= e(c('contato.form_note')) ?> <a href="<?= e(url('/politica-de-privacidade')) ?>"><?= e(c('legal.privacy_title')) ?></a>.</p>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <aside class="contact-aside reveal">
                <?php if ($waLink !== ''): ?>
                <div class="wa-box">
                    <h2><?= e(c('contato.wa_title')) ?></h2>
                    <?php if (c('contato.wa_text') !== ''): ?><p><?= e(c('contato.wa_text')) ?></p><?php endif; ?>
                    <a class="btn btn--light" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(c('contato.btn_whatsapp')) ?></a>
                </div>
                <?php endif; ?>

                <dl class="contact-info">
                    <?php if ($phone !== ''): ?>
                        <div><dt><?= e(c('contato.label_phone')) ?></dt><dd><a href="tel:<?= e(preg_replace('/\D+/', '', $phone)) ?>"><?= e($phone) ?></a></dd></div>
                    <?php endif; ?>
                    <div><dt><?= e(c('contato.label_email')) ?></dt><dd><a href="mailto:<?= e($emailDisplay) ?>"><?= e($emailDisplay) ?></a></dd></div>
                    <div><dt><?= e(c('contato.label_address')) ?></dt><dd><?= nl2br(e($addressDisplay)) ?></dd></div>
                    <div><dt><?= e(c('contato.label_hours')) ?></dt><dd><?= e($hoursDisplay) ?></dd></div>
                    <?php if (c('contato.btn_instagram') !== ''): ?>
                        <?php $igHandle = trim((string) parse_url($igLink, PHP_URL_PATH), '/'); ?>
                        <div><dt><?= e(c('contato.btn_instagram')) ?></dt><dd><a href="<?= e($igLink) ?>" target="_blank" rel="noopener"><?= e($igHandle !== '' ? '@' . $igHandle : $igLink) ?></a></dd></div>
                    <?php endif; ?>
                </dl>
            </aside>
        </div>
    </div>
</section>
