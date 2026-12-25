<h1>Пациенты</h1>
<form method="get" action="/patient/list">
    <label>Последний визит за (дней):
        <input type="number" name="days" value="<?= htmlspecialchars($_GET['days'] ?? '') ?>">
    </label>
    <button type="submit">Фильтр</button>
</form>
<p><a href="/patient/create">+ Новый пациент</a></p>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>ФИО</th><th>Телефон</th><th>Визит</th><th>Сумма</th><th></th></tr>
    <?php foreach ($patients as $p): ?>
    <tr>
        <td><?= (int)$p['id'] ?></td>
        <td>
            <?= htmlspecialchars($p['full_name']) ?>
            <?php if (in_array((int)$p['id'], $fav ?? [], true)): ?> ★<?php endif; ?>
        </td>
        <td><?= htmlspecialchars($p['phone']) ?></td>
        <td><?= htmlspecialchars($p['last_visit'] ?? '—') ?></td>
        <td><?= number_format($p['check_sum'], 2, ',', ' ') ?> ₽</td>
        <td>
            <a href="/patient/edit/<?= (int)$p['id'] ?>">Ред.</a> |
            <a href="/patient/list?fav=<?= (int)$p['id'] ?>">★</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>