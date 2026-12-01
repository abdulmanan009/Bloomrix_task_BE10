<?php
use App\Core\Auth;
use App\Core\Csrf;
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
    <h1>Departments (<?= count($departments) ?>)</h1>
    <?php if (Auth::isAdmin()): ?>
        <a href="index.php?route=departments_create" class="btn btn-success">+ Add Department</a>
    <?php endif; ?>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Description</th>
                <th>Employees</th>
                <?php if (Auth::isAdmin()): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($departments as $dept): ?>
                <tr>
                    <td><?= htmlspecialchars($dept['code'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($dept['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($dept['description'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $dept['employee_count'] ?></td>
                    <?php if (Auth::isAdmin()): ?>
                        <td style="white-space:nowrap;">
                            <a href="index.php?route=departments_edit&id=<?= $dept['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form method="POST" action="index.php?route=departments_delete" style="display:inline;"
                                  onsubmit="return confirm('Delete this department?');">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= $dept['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>