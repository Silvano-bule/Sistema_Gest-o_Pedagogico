<?php
$tituloPagina = $classe ? 'Editar Classe' : 'Nova Classe';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 560px;">
    <div class="cartao-cabecalho">
        <h5> <?= $classe ? 'Editar Classe' : 'Nova Classe' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/classes/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $classe['id'] ?? 0 ?>">

            <div class="form-grupo">
                <label class="form-rotulo">Nome da Classe *</label>
                <input type="text" class="form-controle" name="nome"
                       value="<?= htmlspecialchars($classe['nome'] ?? '') ?>"
                       placeholder="Ex: 12ª Ciências A" required>
            </div>

            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Ano Lectivo *</label>
                    <input type="number" class="form-controle" name="ano_letivo"
                           value="<?= $classe['ano_letivo'] ?? date('Y') ?>"
                           min="2000" max="2099" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Turno *</label>
                    <select class="form-controle" name="turno">
                        <?php $turnoAtual = $classe['turno'] ?? 'manha'; ?>
                        <option value="manha" <?= $turnoAtual === 'manha' ? 'selected' : '' ?>>Manhã</option>
                        <option value="tarde" <?= $turnoAtual === 'tarde' ? 'selected' : '' ?>>Tarde</option>
                        <option value="noite" <?= $turnoAtual === 'noite' ? 'selected' : '' ?>>Noite</option>
                    </select>
                </div>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Curso *</label>
                <select class="form-controle" name="curso_id" required>
                    <option value="">— Selecione o curso —</option>
                    <?php foreach ($cursos as $curso): ?>
                        <option value="<?= $curso['id'] ?>"
                            <?= ($classe['curso_id'] ?? 0) == $curso['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($curso['nome']) ?>
                            (<?= $curso['tipo'] === 'puniv' ? 'PUNIV' : 'Técnico' ?>,
                            <?= $curso['duracao_anos'] ?> anos)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Sala de Aula</label>
                <select class="form-controle" name="sala_id">
                    <option value="">— Sem sala definida —</option>
                    <?php foreach ($salas as $sala): ?>
                        <option value="<?= $sala['id'] ?>"
                            <?= ($classe['sala_id'] ?? 0) == $sala['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sala['nome']) ?>
                            (<?= $sala['capacidade'] ?> lugares,
                            <?= $sala['total_alunos'] ?> alunos actuais)
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="form-dica">Associar uma sala permite monitorizar a ocupação no dashboard.</span>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario"> Salvar</button>
                <a href="index.php?rota=admin/classes" class="btn btn-secundario"> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
