<form action="<?= site_url('logout') ?>" method="post">
    <?= csrf_field() ?>
    <button type="submit">Cerrar sesión</button>
</form>