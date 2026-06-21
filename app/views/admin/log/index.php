<?php
$tituloPagina = 'Log de Actividades';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
        <h5>&#128196; Log de Actividades</h5>
        <span style="font-size:0.82rem; color:var(--cor-texto-fraco);">
            <?= number_format($total) ?> registo(s) no total
        </span>
    </div>

    <!-- Filtros -->
    <form method="GET" action="index.php" style="padding: 14px 20px; border-bottom: 1px solid var(--cor-borda); display:flex; flex-wrap:wrap; gap:10px; align-items:flex-end;">
        <input type="hidden" name="rota" value="admin/log">

        <div>
            <label class="form-rotulo">Módulo</label>
            <select class="form-controle" name="modulo" style="min-width:140px;">
                <option value="">Todos</option>
                <?php foreach ($modulos as $m): ?>
                    <option value="<?= htmlspecialchars($m) ?>"
                        <?= ($filtroModulo === $m) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="form-rotulo">Pesquisar</label>
            <input type="text" class="form-controle" name="busca"
                   value="<?= htmlspecialchars($filtroBusca) ?>"
                   placeholder="Utilizador, acção..."
                   style="min-width:220px;">
        </div>

        <button type="submit" class="btn btn-primario btn-pequeno">&#128269; Filtrar</button>
        <a href="index.php?rota=admin/log" class="btn btn-secundario btn-pequeno">Limpar</a>
    </form>

    <?php if (empty($registos)): ?>
        <div style="padding:32px; text-align:center; color:var(--cor-texto-fraco);">
            Nenhum registo encontrado.
        </div>
    <?php else: ?>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Data/Hora</th>
                    <th>Utilizador</th>
                    <th>Perfil</th>
                    <th>Módulo</th>
                    <th>Acção</th>
                    <th>Detalhes</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registos as $reg): ?>
                    <tr>
                        <td style="white-space:nowrap; font-size:0.82rem;">
                            <?= date('d/m/Y H:i', strtotime($reg['criado_em'])) ?>
                        </td>
                        <td class="semi-negrito"><?= htmlspecialchars($reg['usuario_nome'] ?? '—') ?></td>
                        <td>
                            <?php
                            $perfil = $reg['usuario_perfil'] ?? '';
                            $cor = match($perfil) {
                                'admin'       => 'badge-ativo',
                                'professor'   => 'badge-info',
                                'aluno'       => 'badge-aprovado',
                                'encarregado' => 'badge-aviso',
                                default       => 'badge-inativo',
                            };
                            ?>
                            <span class="badge <?= $cor ?>"><?= htmlspecialchars(ucfirst($perfil)) ?></span>
                        </td>
                        <td>
                            <?php if ($reg['modulo']): ?>
                                <span style="background:#e8f1f9; color:var(--cor-primaria); padding:2px 7px; border-radius:4px; font-size:0.78rem;">
                                    <?= htmlspecialchars($reg['modulo']) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($reg['acao']) ?></td>
                        <td style="font-size:0.82rem; color:var(--cor-texto-fraco); max-width:260px;">
                            <?= nl2br(htmlspecialchars($reg['detalhes'] ?? '')) ?>
                        </td>
                        <td style="font-size:0.78rem; color:var(--cor-texto-fraco);">
                            <?= htmlspecialchars($reg['ip'] ?? '') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginação -->
    <?php if ($totalPaginas > 1): ?>
    <div style="padding:14px 20px; display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
        <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
            <a href="index.php?rota=admin/log&pagina=<?= $p ?>&modulo=<?= urlencode($filtroModulo) ?>&busca=<?= urlencode($filtroBusca) ?>"
               style="padding:4px 10px; border-radius:4px; border:1px solid var(--cor-borda);
                      background: <?= $p == $paginaAtual ? 'var(--cor-primaria)' : 'var(--cor-branco)' ?>;
                      color: <?= $p == $paginaAtual ? '#fff' : 'var(--cor-texto)' ?>; text-decoration:none; font-size:0.85rem;">
                <?= $p ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

    <?php endif; ?>
</div>