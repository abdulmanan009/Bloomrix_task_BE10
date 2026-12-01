<?php
use App\Core\Auth;
use App\Core\Csrf;
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
    <h1>Employees (<?= $totalRows ?>)</h1>
    <?php if (Auth::isAdmin()): ?>
        <a href="index.php?route=employees_create" class="btn btn-success">+ Add Employee</a>
    <?php endif; ?>
</div>

<form method="GET" action="index.php" class="filter-bar">
    <input type="hidden" name="route" value="employees">
    <input type="text" name="search"
           placeholder="Search name, code, email, job title..."
           value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

    <select name="department_id">
        <option value="">All Departments</option>
        <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept['id'] ?>" <?= (int)$departmentId === (int)$dept['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($dept['name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn btn-primary">Filter</button>
    <?php if ($search !== '' || $departmentId > 0): ?>
        <a href="index.php?route=employees" class="btn btn-secondary">Reset</a>
    <?php endif; ?>
</form>

<div class="card">
    <?php if (empty($employees)): ?>
        <p style="text-align:center; color:#64748b; padding:30px 0;">No employees found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Job Title</th>
                    <th>Salary</th>
                    <th>Hire Date</th>
                    <?php if (Auth::isAdmin()): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $emp): ?>
                    <tr>
                        <td><?= htmlspecialchars($emp['employee_code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($emp['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($emp['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($emp['department_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($emp['job_title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>$<?= number_format((float)$emp['salary'], 2) ?></td>
                        <td><?= htmlspecialchars($emp['hire_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <?php if (Auth::isAdmin()): ?>
                            <td style="white-space:nowrap;">
                                <a href="index.php?route=employees_edit&id=<?= $emp['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="index.php?route=employees_delete" style="display:inline;"
                                      onsubmit="return confirm('Delete this employee?');">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= $emp['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php
                    $link = 'index.php?' . http_build_query([
                        'route'         => 'employees',
                        'search'        => $search,
                        'department_id' => $departmentId ?: '',
                        'page'          => $p,
                    ]);
                    ?>
                    <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>"
                       class="page-link <?= $p === $currentPage ? 'active' : '' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>