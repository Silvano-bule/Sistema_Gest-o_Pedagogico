<?php 
 /** @var array $disciplinas */
 /** @var array $professor */
 /** @var array $turmas */

?>
<?php
$tituloPagina = $professor ? 'Editar Professor' : 'Novo Professor';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Formulário de dados do professor -->
<div class="cartao mb-4" style="max-width: 640px;">
    <div class="cartao-cabecalho">
        <h5><?= $professor ? 'Editar Professor' : 'Cadastrar Professor' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/professores/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $professor['id'] ?? 0 ?>">

            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Nome Completo *</label>
                    <input type="text" class="form-controle" name="nome"
                           value="<?= htmlspecialchars($professor['nome'] ?? '') ?>" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">E-mail *</label>
                    <input type="email" class="form-controle" name="email"
                           value="<?= htmlspecialchars($professor['email'] ?? '') ?>" required>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">
                        Senha <?= !$professor ? '*' : '(deixe em branco para manter)' ?>
                    </label>
                    <input type="password" class="form-controle" name="senha"
                           placeholder="Mínimo 6 caracteres"
                           <?= !$professor ? 'required' : '' ?>>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Especialização / Habilitação</label>
                    <input type="text" class="form-controle" name="especializacao"
                           value="<?= htmlspecialchars($professor['especializacao'] ?? '') ?>"
                           placeholder="Ex: Licenciatura em Matemática">
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Telefone</label>
                    <input type="text" class="form-controle" name="telefone"
                           value="<?= htmlspecialchars($professor['telefone'] ?? '') ?>"
                           placeholder="912 345 678">
                </div>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario">
                    <?= $professor ? 'Salvar Alterações' : 'Cadastrar Professor' ?>
                </button>
                <a href="index.php?rota=admin/professores" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<!-- Secção de associação de disciplinas (só aparece ao editar) -->
<?php if ($professor): ?>
<div class="cartao">
    <div class="cartao-cabecalho">
        <h5> Associar Disciplinas e Turmas</h5>
    </div>
    <div class="cartao-corpo">
        <!-- Formulário de associação -->
        <form action="index.php?rota=admin/professores/associar-disciplina" method="POST">
            <input type="hidden" name="professor_id" value="<?= $professor['id'] ?>">
            <div class="grade grade-3">
                <div class="form-grupo">
                    <label class="form-rotulo">Disciplina</label>
                    <select class="form-controle" name="disciplina_id" required>
                        <option value="">— Selecione —</option>
                        <?php foreach ($disciplinas as $disc): ?>
                            <option value="<?= $disc['id'] ?>">
                                <?= htmlspecialchars($disc['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Turma</label>
                    <select class="form-controle" name="turma_id" required>
                        <option value="">— Selecione —</option>
                        <?php foreach ($turmas as $turma): ?>
                            <option value="<?= $turma['id'] ?>">
                                <?= htmlspecialchars($turma['nome']) ?> (<?= $turma['ano_letivo'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grupo" style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn btn-sucesso w-100">Associar</button>
                </div>
            </div>
        </form>

        <!-- Lista de disciplinas já associadas -->
        <?php
        require_once dirname(__DIR__, 3) . '/models/Professor.php';
        $disciplinasProf = (new Professor())->listarDisciplinas($professor['id']);
        ?>
        <?php if (!empty($disciplinasProf)): ?>
            <div class="tabela-responsiva mt-3">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Disciplina</th>
                            <th>Turma</th>
                            <th>Curso</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($disciplinasProf as $d): ?>
                            <tr>
                                <td class="semi-negrito"><?= htmlspecialchars($d['disciplina_nome']) ?></td>
                                <td><?= htmlspecialchars($d['turma_nome']) ?></td>
                                <td class="texto-fraco"><?= htmlspecialchars($d['curso_nome']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="texto-fraco texto-pequeno mt-3">Nenhuma disciplina associada ainda.</p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
