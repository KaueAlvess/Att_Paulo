<section class="card">
    <h2 class="title"><?= $person ? 'Editar Pessoa' : 'Nova Pessoa' ?></h2>
    <form method="post" action="index.php?action=<?= $action ?>" enctype="multipart/form-data">
        <label>Nome
            <input name="name" value="<?= $person ? htmlspecialchars($person['name']) : '' ?>" required>
        </label>
        <label>Idade
            <input name="age" type="number" value="<?= $person ? htmlspecialchars($person['age']) : '18' ?>" required>
        </label>

        <label>Foto de Perfil (arquivo)
            <input name="photo_file" type="file" accept="image/*">
        </label>
        <label>Ou URL da imagem
            <input name="photo_url" type="url" placeholder="https://example.com/foto.jpg" value="<?= $person && !empty($person['photo']) && (strpos($person['photo'],'http')===0) ? htmlspecialchars($person['photo']) : '' ?>">
        </label>

        <?php if ($person && !empty($person['photo'])): ?>
            <div style="text-align:center;margin:12px 0">
                <?php $src = htmlspecialchars($person['photo']); ?>
                <img src="<?= $src ?>" alt="foto" style="width:120px;height:120px;border-radius:12px;object-fit:cover;border:1px solid rgba(0,0,0,0.06)">
            </div>
        <?php endif; ?>

        <div style="margin-top:12px;display:flex;gap:8px;justify-content:center;">
            <button class="btn" type="submit">Salvar</button>
            <a class="btn ghost" href="index.php">Cancelar</a>
        </div>
    </form>
</section>
