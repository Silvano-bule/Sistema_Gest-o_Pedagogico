<?php
$tituloPagina = 'Cursos';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5> Cursos</h5>
        <a href="index.php?rota=admin/cursos/form" class="btn btn-primario btn-pequeno">+ Novo Curso</a>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome do Curso</th>
                    <th>Tipo</th>
                    <th>Duração</th>
                    <th>Descrição</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cursos)): ?>
                    <tr>
                        <td colspan="6" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhum curso cadastrado.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($cursos as $curso): ?>
                        <tr>
                            <td class="texto-fraco"><?= $curso['id'] ?></td>
                            <td class="negrito"><?= htmlspecialchars($curso['nome']) ?></td>
                            <td>
                                <?php if ($curso['tipo'] === 'puniv'): ?>
                                    <span class="badge" style="background: #1a3a5c; color: #fff;">PUNIV</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #f39c12; color: #fff;">Técnico</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                 <?= $curso['duracao_anos'] ?> ano<?= $curso['duracao_anos'] > 1 ? 's' : '' ?>
                            </td>
                            <td class="texto-fraco texto-pequeno"><?= htmlspecialchars($curso['descricao'] ?? '—') ?></td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/cursos/form&id=<?= $curso['id'] ?>"
                                   class="btn btn-secundario btn-pequeno">&#9998;</a>
                                <a href="index.php?rota=admin/cursos/remover&id=<?= $curso['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($curso['nome']) ?>">&#128465;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>