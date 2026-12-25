<h1><?= $patient ? 'Редактирование' : 'Создание' ?> пациента</h1>
<form method="post" action="<?= $patient ? '/patient/edit/' . (int)$patient['id'] : '/patient/create' ?>">
    <label>ФИО: <input name="full_name" required value="<?= htmlspecialchars($patient['full_name'] ?? '') ?>"></label><br>
    <label>Телефон: <input name="phone" required value="<?= htmlspecialchars($patient['phone'] ?? '') ?>"></label><br>
    <label>Визит: <input type="date" name="last_visit" value="<?= htmlspecialchars($patient['last_visit'] ?? '') ?>"></label><br>
    <button type="submit">Сохранить</button>
</form>