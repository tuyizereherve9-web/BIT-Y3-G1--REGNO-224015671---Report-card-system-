<div class="page-head"><h2>Subjects</h2><a class="btn" href="<?= e(url('subjects/create')) ?>">+ Add subject</a></div>
<div class="table-wrap"><table>
  <thead><tr><th>Code</th><th>Name</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= e($r['code']) ?></td><td><?= e($r['name']) ?></td>
        <td class="actions"><a class="btn small" href="<?= e(url('subjects/edit', ['id' => $r['subject_id']])) ?>">Edit</a></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="3">No subjects yet.</td></tr><?php endif; ?>
  </tbody>
</table></div>
