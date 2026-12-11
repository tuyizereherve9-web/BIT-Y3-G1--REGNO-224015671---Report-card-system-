<p><a href="<?= e(url('users/index')) ?>">← All users</a></p>
<h2><?= $mode === 'edit' ? 'Edit user' : 'Add user' ?></h2>
<div class="card">
  <form method="post" action="<?= e(url($mode === 'edit' ? 'users/update' : 'users/store')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <?php if ($mode === 'edit'): ?><input type="hidden" name="id" value="<?= (int)$target['user_id'] ?>"><?php endif; ?>
    <div class="field"><label for="username">Username</label>
      <input id="username" name="username" value="<?= e($old['username']) ?>" required minlength="3" maxlength="50" data-label="Username">
      <small class="field-error"><?= e(isset($errors['username']) ? $errors['username'] : '') ?></small></div>
    <div class="field"><label for="email">Email</label>
      <input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required data-label="Email">
      <small class="field-error"><?= e(isset($errors['email']) ? $errors['email'] : '') ?></small></div>
    <div class="field"><label for="role">Role</label>
      <select id="role" name="role" required data-label="Role">
        <option value="teacher" <?= selected($old['role'], 'teacher') ?>>Teacher</option>
        <option value="parent" <?= selected($old['role'], 'parent') ?>>Parent</option>
      </select>
      <small class="field-error"><?= e(isset($errors['role']) ? $errors['role'] : '') ?></small></div>
    <div class="field"><label for="password"><?= $mode === 'edit' ? 'New password (leave empty to keep the old one)' : 'Password (at least 6 characters)' ?></label>
      <input id="password" type="password" name="password" minlength="6" data-label="Password" autocomplete="new-password" <?= $mode === 'create' ? 'required' : '' ?>>
      <small class="field-error"><?= e(isset($errors['password']) ? $errors['password'] : '') ?></small></div>
    <button class="btn"><?= $mode === 'edit' ? 'Save changes' : 'Create user' ?></button>
  </form>
</div>
<?php if ($mode === 'edit'): ?>
<div class="card danger-zone">
  <h3>Delete user</h3>
  <p>A teacher who already entered marks cannot be deleted until those marks are removed.</p>
  <form method="post" action="<?= e(url('users/delete')) ?>" data-confirm="Delete this user account?">
    <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$target['user_id'] ?>">
    <button class="btn danger">Delete user</button>
  </form>
</div>
<?php endif; ?>
