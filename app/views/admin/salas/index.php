<?php
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5>Salas de Aula</h5>
        <a href="index.php?rota=admin/salas/form" class="btn btn-primario btn-pequeno">+ Nova Sala</a>
    </div>

    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Sala</th>
                    <th class="centralizado">Capacidade</th>
                    <th class="centralizado">Turmas</th>
                    <th class="centralizado">Alunos Actuais</th>
                    <th>Descrição</th>
                    <th class="centralizado">Ocupação</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($salas)): ?>
                    <tr>
                        <td colspan="7" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhuma sala cadastrada.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($salas as $sala): ?>
                        <?php
                        /* Calcula a % de ocupação da sala */
                        $pct = $sala['capacidade'] > 0
                            ? min(100, round($sala['total_alunos'] * 100 / $sala['capacidade']))
                            : 0;
                        $corBarra = $pct >= 90 ? 'barra-vermelha' : 'barra-verde';
                        ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($sala['nome']) ?></td>
                            <td class="centralizado"><?= $sala['capacidade'] ?> lugares</td>
                            <td class="centralizado"><?= $sala['total_turmas'] ?></td>
                            <td class="centralizado negrito"><?= $sala['total_alunos'] ?></td>
                            <td class="texto-fraco texto-pequeno"><?= htmlspecialchars($sala['descricao'] ?? '—') ?></td>
                            <td style="min-width: 120px;">
                                <div class="barra-progresso" title="<?= $pct ?>% ocupada">
                                    <div class="barra-progresso-fill <?= $corBarra ?>" style="width: <?= $pct ?>%;">
                                        <?= $pct ?>%
                                    </div>
                                </div>
                            </td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/salas/form&id=<?= $sala['id'] ?>"
                                   class="btn btn-secundario btn-pequeno">&#9998;</a>
                                <a href="index.php?rota=admin/salas/remover&id=<?= $sala['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($sala['nome']) ?>">&#128465;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
