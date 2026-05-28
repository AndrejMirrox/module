<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>

<?php if ($arResult['SUCCESS']): ?>
    <div style="color: green; margin-bottom: 16px;">
        ✅ Ваше сообщение отправлено! Мы свяжемся с вами по email.
    </div>
<?php endif; ?>

<?php if (!empty($arResult['ERRORS'])): ?>
    <div style="color: red; margin-bottom: 16px;">
        <?php foreach ($arResult['ERRORS'] as $error): ?>
            <div>⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <?= bitrix_sessid_post() ?>

    <div style="margin-bottom: 12px;">
        <label>Имя<br>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                   style="width: 300px; padding: 6px;">
        </label>
    </div>

    <div style="margin-bottom: 12px;">
        <label>Email<br>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   style="width: 300px; padding: 6px;">
        </label>
    </div>

    <div style="margin-bottom: 12px;">
        <label>Сообщение<br>
            <textarea name="message" rows="5"
                      style="width: 300px; padding: 6px;"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
        </label>
    </div>

    <button type="submit" style="padding: 8px 20px;">Отправить</button>
</form>
