<?php
$tituloPagina = $disciplina ? 'Editar Disciplina' : 'Nova Disciplina';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 500px;">
    <div class="cartao-cabecalho">
        <h5> <?= $disciplina ? 'Editar Disciplina' : 'Nova Disciplina' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/disciplinas/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $disciplina['id'] ?? 0 ?>">

            <div class="form-grupo">
                <label class="form-rotulo">Nome da Disciplina *</label>
                <input type="text" class="form-controle" name="nome"
                       value="<?= htmlspecialchars($disciplina['nome'] ?? '') ?>"
                       placeholder="Ex: Matemática, Português" required>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Curso</label>
                <select class="form-controle" name="curso_id">
                    <option value="">— Sem curso vinculado —</option>
                    <?php foreach ($cursos as $curso): ?>
                        <option value="<?= $curso['id'] ?>"
                            <?= ($disciplina['curso_id'] ?? 0) == $curso['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($curso['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Descrição</label>
                <textarea class="form-controle" name="descricao" rows="2"
                          placeholder="Breve descrição da disciplina..."><?= htmlspecialchars($disciplina['descricao'] ?? '') ?></textarea>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario"> Salvar</button>
                <a href="index.php?rota=admin/disciplinas" class="btn btn-secundario"> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
