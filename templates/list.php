<section class="fancy-card">
    <div class="fancy-header">
        <div>
            <div class="fancy-title">Lista de Pessoas</div>
            <div class="fancy-sub">Registros cadastrados — interaja pelos botões à direita</div>
        </div>
        <div class="small-muted"><?= count($people) ?> pessoa(s)</div>
    </div>

    <?php if (empty($people)): ?>
        <p class="muted" style="text-align:center">Nenhuma pessoa cadastrada.</p>
    <?php else: ?>
        <table class="fancy-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th style="text-align:right">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($people as $p): 
                $initial = strtoupper(substr(trim($p['name']),0,1));
            ?>
                <tr>
                    <td class="small-muted"><?=htmlspecialchars($p['id'])?></td>
                    <td>
                        <div class="name-cell">
                            <?php if (!empty($p['photo'])): 
                                $src = htmlspecialchars($p['photo']);
                            ?>
                                <div class="avatar" style="padding:0;overflow:hidden"><img src="<?= $src ?>" alt="<?=htmlspecialchars($p['name'])?>" style="width:44px;height:44px;object-fit:cover;display:block"></div>
                            <?php else: ?>
                                <div class="avatar"><?=htmlspecialchars($initial)?></div>
                            <?php endif; ?>
                            <div>
                                <div style="font-weight:700;color:var(--accent)"><?=htmlspecialchars($p['name'])?></div>
                                <div class="small-muted">ID: <?=htmlspecialchars($p['id'])?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge"><?=htmlspecialchars($p['age'])?> anos</span></td>
                    <td class="actions" style="text-align:right">
                        <a href="index.php?action=edit&id=<?=urlencode($p['id'])?>" class="btn edit">✏️ Editar</a>
                        <a href="index.php?action=delete&id=<?=urlencode($p['id'])?>" class="btn delete" onclick="return confirm('Excluir?')">🗑️ Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
