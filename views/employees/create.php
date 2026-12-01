<?php use App\Core\Csrf; ?>

<h1>Add Employee</h1>

<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="index.php?route=employees_create">
        <?= Csrf::field() ?>

        <div class="form-group">
            <label>Department *</label>
            <select name="department_id">
                <option value="">-- Select Department --</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept['id'] ?>" <?= (string)($old['department_id'] ?? '') === (string)$dept['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dept['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['department_id'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['department_id'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Employee Code *</label>
            <input type="text" name="employee_code" placeholder="EMP-001"
                   value="<?= htmlspecialchars($old['employee_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['employee_code'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['employee_code'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="full_name"
                   value="<?= htmlspecialchars($old['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['full_name'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['email'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Phone (optional)</label>
            <input type="text" name="phone"
                   value="<?= htmlspecialchars($old['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Job Title *</label>
            <input type="text" name="job_title"
                   value="<?= htmlspecialchars($old['job_title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['job_title'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['job_title'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Salary *</label>
            <input type="number" step="0.01" name="salary"
                   value="<?= htmlspecialchars($old['salary'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['salary'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['salary'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Hire Date *</label>
            <input type="date" name="hire_date"
                   value="<?= htmlspecialchars($old['hire_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['hire_date'])): ?>
                <div class="field-error"><?= htmlspecialchars($errors['hire_date'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-success">Save Employee</button>
        <a href="index.php?route=employees" class="btn btn-secondary">Cancel</a>
    </form>
</div>
