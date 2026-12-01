<?php use App\Core\Csrf; ?>

<h1>Edit Department</h1>

<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="index.php?route=departments_edit">
        <?= Csrf::field() ?>
        <input type="hidden" name="id" value="<?= $departmentId ?>">

        <div class="form-group">
            <label>Department Name *</label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['name'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Department Code *</label>
            <input type="text" name="code"
                   value="<?= htmlspecialchars($old['code'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['code'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['code'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Description (optional)</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($old['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit" class="btn btn-warning">Update Department</button>
        <a href="index.php?route=departments" class="btn btn-secondary">Cancel</a>
    </form>
</div>