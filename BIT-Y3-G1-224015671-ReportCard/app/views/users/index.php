<div class="page-head"><h2>Users</h2><a class="btn" href="<?= e(url('users/create')) ?>">+ Add user</a></div>
<div class="card">
  <form method="get" action="<?= e(url('users/index')) ?>" class="inline">
    <input type="hidden" name="r" value="users/index">
    <select name="role" aria-label="Filter by role">
      <option value="">All roles</option>
      <?php foreach (['admin', 'teacher', 'parent'] as $ro): ?><option value="<?= e($ro) ?>" <?= selected($role, $ro) ?>><?= e(ucfirst($ro)) ?></option><?php endforeach; ?>
    </select>
    <button class="btn">Filter</button>
  </form>
</div>
<div class="table-wrap"><table>
  <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= e($r['username']) ?></td><td><?= e($r['email']) ?></td><td><span class="badge"><?= e($r['role']) ?></span></td><td><?= e($r['created_at']) ?></td>
        <td class="actions"><?php if ($r['role'] !== 'admin'): ?><a class="btn small" href="<?= e(url('users/edit', ['id' => $r['user_id']])) ?>">Edit</a><?php endif; ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
