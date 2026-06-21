<?php
$tituloPagina = 'Configurações do Sistema';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 640px;">
    <div class="cartao-cabecalho">
        <h5>&#9881; Configurações do Sistema</h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/configuracoes/salvar" method="POST">

            <h6 style="margin-bottom: 14px; color: var(--cor-primaria); border-bottom: 1px solid var(--cor-borda); padding-bottom: 8px;">
                Dados da Escola
            </h6>

            <div class="form-grupo">
                <label class="form-rotulo">Nome da Escola *</label>
                <input type="text" class="form-controle" name="nome_escola"
                       value="<?= htmlspecialchars($config['nome_escola'] ?? '') ?>"
                       placeholder="Ex: Escola Secundária ..." required>
            </div>

            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Director da Escola</label>
                    <input type="text" class="form-controle" name="diretor_escola"
                           value="<?= htmlspecialchars($config['diretor_escola'] ?? '') ?>"
                           placeholder="Nome do director">
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Telefone</label>
                    <input type="text" class="form-controle" name="telefone_escola"
                           value="<?= htmlspecialchars($config['telefone_escola'] ?? '') ?>"
                           placeholder="+244 ...">
                </div>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Morada</label>
                <input type="text" class="form-controle" name="morada_escola"
                       value="<?= htmlspecialchars($config['morada_escola'] ?? '') ?>"
                       placeholder="Rua, bairro, município">
            </div>

            <h6 style="margin: 20px 0 14px; color: var(--cor-primaria); border-bottom: 1px solid var(--cor-borda); padding-bottom: 8px;">
                Ano Lectivo
            </h6>

            <div class="form-grupo">
                <label class="form-rotulo">Ano Lectivo Activo *</label>
                <input type="number" class="form-controle" name="ano_letivo_ativo"
                       value="<?= htmlspecialchars($config['ano_letivo_ativo'] ?? date('Y')) ?>"
                       min="2000" max="2099" required style="max-width: 140px;">
                <span class="form-dica">
                    Este é o ano lectivo que o sistema usa como padrão em todos os relatórios e lançamentos.
                </span>
            </div>

            <h6 style="margin: 20px 0 14px; color: var(--cor-primaria); border-bottom: 1px solid var(--cor-borda); padding-bottom: 8px;">
                Regras de Avaliação
            </h6>

            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Nota Mínima de Aprovação</label>
                    <input type="number" class="form-controle" name="nota_aprovacao"
                           value="<?= htmlspecialchars($config['nota_aprovacao'] ?? '10') ?>"
                           min="0" max="20" step="0.5" style="max-width: 120px;">
                    <span class="form-dica">Valores de 0 a 20</span>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">% Mínima de Frequência</label>
                    <input type="number" class="form-controle" name="percentual_frequencia"
                           value="<?= htmlspecialchars($config['percentual_frequencia'] ?? '75') ?>"
                           min="0" max="100" style="max-width: 120px;">
                    <span class="form-dica">Abaixo deste % → Reprovado por faltas</span>
                </div>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario">&#10003; Guardar Configurações</button>
            </div>
        </form>
    </div>
</div>
