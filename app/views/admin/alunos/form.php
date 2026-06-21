<?php
$tituloPagina = $aluno ? 'Editar Aluno' : 'Novo Aluno';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 640px;">
    <div class="cartao-cabecalho">
        <h5> <?= $aluno ? 'Editar Aluno' : 'Cadastrar Novo Aluno' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/alunos/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $aluno['id'] ?? 0 ?>">

            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Nome Completo *</label>
                    <input type="text" class="form-controle" name="nome"
                           value="<?= htmlspecialchars($aluno['nome'] ?? '') ?>"
                           placeholder="Ex: João da Silva" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">E-mail *</label>
                    <input type="email" class="form-controle" name="email"
                           value="<?= htmlspecialchars($aluno['email'] ?? '') ?>"
                           placeholder="aluno@email.com" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">
                        Senha <?= !$aluno ? '*' : '(deixe em branco para manter)' ?>
                    </label>
                    <input type="password" class="form-controle" name="senha"
                           placeholder="Mínimo 6 caracteres"
                           <?= !$aluno ? 'required' : '' ?>>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Data de Nascimento</label>
                    <input type="date" class="form-controle" name="data_nascimento"
                           value="<?= htmlspecialchars($aluno['data_nascimento'] ?? '') ?>">
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Telefone</label>
                    <input type="text" class="form-controle" name="telefone"
                           value="<?= htmlspecialchars($aluno['telefone'] ?? '') ?>"
                           placeholder="912 345 678">
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Turma</label>
                    <select class="form-controle" name="turma_id">
                        <option value="">— Sem turma definida —</option>
                        <?php foreach ($turmas as $turma): ?>
                            <option value="<?= $turma['id'] ?>"
                                <?= ($aluno['turma_id'] ?? 0) == $turma['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($turma['nome']) ?> (<?= $turma['ano_letivo'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Endereço / Bairro</label>
                <input type="text" class="form-controle" name="endereco"
                       value="<?= htmlspecialchars($aluno['endereco'] ?? '') ?>"
                       placeholder="Bairro, rua, número">
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario">
                     <?= $aluno ? 'Salvar Alterações' : 'Cadastrar Aluno' ?>
                </button>
                <a href="index.php?rota=admin/alunos" class="btn btn-secundario"> Cancelar</a>
            </div>
        </form>
    </div>
</div>
