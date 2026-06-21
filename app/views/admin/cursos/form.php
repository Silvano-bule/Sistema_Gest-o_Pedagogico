<?php
/*
 * VIEW: Formulário de Curso
 *
 * Permite criar ou editar um curso.
 * Tipos disponíveis: Técnico (2 anos) ou PUNIV (3 anos).
 * A duração é preenchida automaticamente pelo JS ao seleccionar o tipo.
 */
$tituloPagina = $curso ? 'Editar Curso' : 'Novo Curso';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 520px;">
    <div class="cartao-cabecalho">
        <h5> <?= $curso ? 'Editar Curso' : 'Cadastrar Novo Curso' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/cursos/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $curso['id'] ?? 0 ?>">

            <div class="form-grupo">
                <label class="form-rotulo">Nome do Curso *</label>
                <input type="text" class="form-controle" name="nome"
                       value="<?= htmlspecialchars($curso['nome'] ?? '') ?>"
                       placeholder="Ex: Técnico em Informática" required>
            </div>

            <!--
                Tipo de Curso:
                - Técnico: 2 anos de duração
                - PUNIV (Pré-Universitário): 3 anos de duração
                Ao seleccionar, o JavaScript ajusta automaticamente o campo de duração.
            -->
            <div class="form-grupo">
                <label class="form-rotulo">Tipo de Curso *</label>
                <select class="form-controle" name="tipo" id="select-tipo" required>
                    <?php $tipoAtual = $curso['tipo'] ?? 'tecnico'; ?>
                    <option value="tecnico" <?= $tipoAtual === 'tecnico' ? 'selected' : '' ?>>
                        Técnico (2 anos)
                    </option>
                    <option value="puniv" <?= $tipoAtual === 'puniv' ? 'selected' : '' ?>>
                        PUNIV — Pré-Universitário (3 anos)
                    </option>
                </select>
                <span class="form-dica">
                    Técnico: <strong>2 anos</strong> PUNIV: <strong>3 anos</strong>
                </span>
            </div>

            <!-- Duração ajustada automaticamente pelo JS, mas editável manualmente -->
            <div class="form-grupo">
                <label class="form-rotulo">Duração (anos) *</label>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <input type="number" class="form-controle" name="duracao_anos" id="campo-duracao"
                           value="<?= $curso['duracao_anos'] ?? 2 ?>"
                           min="1" max="6" required style="max-width: 100px;">
                    <span class="texto-fraco">ano(s)</span>
                </div>
                <span class="form-dica">Preenchido automaticamente. Pode ajustar se necessário.</span>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Descrição</label>
                <textarea class="form-controle" name="descricao" rows="3"
                          placeholder="Breve descrição do objectivo do curso..."><?= htmlspecialchars($curso['descricao'] ?? '') ?></textarea>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario">Salvar</button>
                <a href="index.php?rota=admin/cursos" class="btn btn-secundario"> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
