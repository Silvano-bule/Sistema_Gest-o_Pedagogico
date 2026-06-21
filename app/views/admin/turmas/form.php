<?php
$tituloPagina = $turma ? 'Editar Turma' : 'Nova Turma';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 560px;">
    <div class="cartao-cabecalho">
        <h5> <?= $turma ? 'Editar Turma' : 'Nova Turma' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/turmas/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $turma['id'] ?? 0 ?>">

            <div class="form-grupo">
                <label class="form-rotulo">Nome da Turma *</label>
                <input type="text" class="form-controle" name="nome"
                       value="<?= htmlspecialchars($turma['nome'] ?? '') ?>"
                       placeholder="Ex: 12ª Ciências A" required>
            </div>

            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Ano Lectivo *</label>
                    <input type="number" class="form-controle" name="ano_letivo"
                           value="<?= $turma['ano_letivo'] ?? date('Y') ?>"
                           min="2000" max="2099" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Turno *</label>
                    <select class="form-controle" name="turno">
                        <?php $turnoAtual = $turma['turno'] ?? 'manha'; ?>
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
                            <?= ($turma['curso_id'] ?? 0) == $curso['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($curso['nome']) ?>
                            (<?= $curso['tipo'] === 'puniv' ? 'PUNIV' : 'Técnico' ?>,
                            <?= $curso['duracao_anos'] ?> anos)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Campo de sala — novo campo que permite saber quantos alunos há em cada sala -->
            <div class="form-grupo">
                <label class="form-rotulo">Sala de Aula</label>
                <select class="form-controle" name="sala_id">
                    <option value="">— Sem sala definida —</option>
                    <?php foreach ($salas as $sala): ?>
                        <option value="<?= $sala['id'] ?>"
                            <?= ($turma['sala_id'] ?? 0) == $sala['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sala['nome']) ?>
                            (<?= $sala['capacidade'] ?> lugares,
                            <?= $sala['total_alunos'] ?> alunos actuais)
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="form-dica">Associar uma sala permite monitorizar a ocupação no dashboard.</span>
            </div>

            <!-- Director de Turma -->
            <div class="form-grupo">
                <label class="form-rotulo">Director de Turma</label>
                <select class="form-controle" name="diretor_id">
                    <option value="">— Sem director definido —</option>
                    <?php foreach ($professores as $prof): ?>
                        <option value="<?= $prof['id'] ?>"
                            <?= ($turma['diretor_id'] ?? 0) == $prof['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($prof['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="form-dica">O director de turma é responsável pelos relatórios e comunicação com os encarregados.</span>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario"> Salvar</button>
                <a href="index.php?rota=admin/turmas" class="btn btn-secundario"> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
