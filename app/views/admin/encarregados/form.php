<?php
$tituloPagina = $encarregado ? 'Editar Encarregado' : 'Novo Encarregado';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 600px;">
    <div class="cartao-cabecalho">
        <h5> <?= $encarregado ? 'Editar Encarregado' : 'Cadastrar Encarregado' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/encarregados/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $encarregado['id'] ?? 0 ?>">

            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Nome Completo *</label>
                    <input type="text" class="form-controle" name="nome"
                           value="<?= htmlspecialchars($encarregado['nome'] ?? '') ?>" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">E-mail *</label>
                    <input type="email" class="form-controle" name="email"
                           value="<?= htmlspecialchars($encarregado['email'] ?? '') ?>" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">
                        Senha <?= !$encarregado ? '*' : '(deixe em branco para manter)' ?>
                    </label>
                    <input type="password" class="form-controle" name="senha"
                           <?= !$encarregado ? 'required' : '' ?>>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Telefone</label>
                    <input type="text" class="form-controle" name="telefone"
                           value="<?= htmlspecialchars($encarregado['telefone'] ?? '') ?>"
                           placeholder="912 345 678">
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Parentesco / Relação</label>
                    <input type="text" class="form-controle" name="parentesco"
                           value="<?= htmlspecialchars($encarregado['parentesco'] ?? '') ?>"
                           placeholder="Ex: Pai, Mãe, Tio, Tutor">
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Aluno Vinculado</label>
                    <select class="form-controle" name="aluno_id">
                        <option value="">— Selecione o aluno —</option>
                        <?php foreach ($alunos as $aluno): ?>
                            <option value="<?= $aluno['id'] ?>"
                                <?= ($encarregado['aluno_id'] ?? 0) == $aluno['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($aluno['nome']) ?>
                                (Matr: <?= $aluno['matricula'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario">
                     <?= $encarregado ? 'Salvar' : 'Cadastrar' ?>
                </button>
                <a href="index.php?rota=admin/encarregados" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
