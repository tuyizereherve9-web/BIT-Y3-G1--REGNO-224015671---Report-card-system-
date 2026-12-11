<div class="card narrow">
  <h2>Login</h2>
  <?php if (!empty($errors['form'])): ?><div class="flash error"><?= e($errors['form']) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('auth/login')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <div class="field"><label for="username">Username</label>
      <input id="username" name="username" value="<?= e($old['username']) ?>" required data-label="Username" autofocus>
      <small class="field-error"><?= e(isset($errors['username']) ? $errors['username'] : '') ?></small></div>
    <div class="field"><label for="password">Password</label>
      <input id="password" type="password" name="password" required data-label="Password">
      <small class="field-error"><?= e(isset($errors['password']) ? $errors['password'] : '') ?></small></div>
    <button class="btn">Login</button>
  </form>
  <p>Parent without an account? <a href="<?= e(url('auth/register')) ?>">Register here</a></p>
</div>
