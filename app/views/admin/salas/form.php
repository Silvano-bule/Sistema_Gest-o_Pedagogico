<?php
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 480px;">
    <div class="cartao-cabecalho">
        <h5><?= $sala ? 'Editar Sala' : 'Nova Sala' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/salas/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $sala['id'] ?? 0 ?>">

            <div class="form-grupo">
                <label class="form-rotulo">Nome da Sala *</label>
                <input type="text" class="form-controle" name="nome"
                       value="<?= htmlspecialchars($sala['nome'] ?? '') ?>"
                       placeholder="Ex: Sala 101, Laboratório de Física" required>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Capacidade (número de lugares) *</label>
                <input type="number" class="form-controle" name="capacidade"
                       value="<?= $sala['capacidade'] ?? 30 ?>"
                       min="1" max="200" required style="max-width: 160px;">
                <span class="form-dica">Número máximo de alunos que a sala comporta.</span>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Descrição / Observações</label>
                <textarea class="form-controle" name="descricao" rows="3"
                          placeholder="Ex: Equipada com projector, piso 2..."><?= htmlspecialchars($sala['descricao'] ?? '') ?></textarea>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario">Salvar</button>
                <a href="index.php?rota=admin/salas" class="btn btn-secundario"> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
