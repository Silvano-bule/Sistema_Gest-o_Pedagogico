<?php
$tituloPagina = 'Declarações e Certificados';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtro -->
<div class="cartao mb-4 nao-imprimir">
    <div class="cartao-cabecalho">
        <h5>&#128196; Gerar Declaração / Certificado</h5>
    </div>
    <div class="cartao-corpo">
        <form method="GET" action="index.php" style="display:flex; flex-wrap:wrap; gap:14px; align-items:flex-end;">
            <input type="hidden" name="rota" value="admin/relatorios/declaracao">

            <div class="form-grupo" style="min-width:240px; margin:0;">
                <label class="form-rotulo">Aluno</label>
                <select class="form-controle" name="aluno_id">
                    <option value="">— Selecione o aluno —</option>
                    <?php foreach ($alunos as $a): ?>
                        <option value="<?= $a['id'] ?>"
                            <?= ($alunoSel == $a['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nome']) ?>
                            (<?= htmlspecialchars($a['matricula']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grupo" style="min-width:180px; margin:0;">
                <label class="form-rotulo">Tipo de Documento</label>
                <select class="form-controle" name="tipo">
                    <option value="matricula"   <?= ($tipo === 'matricula')   ? 'selected' : '' ?>>Declaração de Matrícula</option>
                    <option value="frequencia"  <?= ($tipo === 'frequencia')  ? 'selected' : '' ?>>Declaração de Frequência</option>
                    <option value="conclusao"   <?= ($tipo === 'conclusao')   ? 'selected' : '' ?>>Declaração de Conclusão</option>
                    <option value="notas"       <?= ($tipo === 'notas')       ? 'selected' : '' ?>>Declaração de Notas</option>
                </select>
            </div>

            <div class="form-grupo" style="margin:0;">
                <label class="form-rotulo">Ano Lectivo</label>
                <input type="number" class="form-controle" name="ano"
                       value="<?= $anoLetivo ?>" min="2000" max="2099" style="width:110px;">
            </div>

            <button type="submit" class="btn btn-primario btn-pequeno">&#9998; Gerar</button>
            <?php if ($alunoSel): ?>
                <button type="button" onclick="window.print()" class="btn btn-secundario btn-pequeno">&#128438; Imprimir</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if ($alunoSel && $alunoDados): ?>
<!-- ================================================================
     DOCUMENTO FORMAL — VISÍVEL APENAS AQUI E NA IMPRESSÃO
     ================================================================ -->
<div class="declaracao-documento" id="documento">

    <!-- Cabeçalho institucional -->
    <div class="decl-cabecalho">
        <p class="decl-escola-nome"><?= htmlspecialchars($nomeEscola) ?></p>
        <?php if (!empty($config['morada_escola'])): ?>
            <p class="decl-escola-sub"><?= htmlspecialchars($config['morada_escola']) ?></p>
        <?php endif; ?>
        <?php if (!empty($config['telefone_escola'])): ?>
            <p class="decl-escola-sub">Tel: <?= htmlspecialchars($config['telefone_escola']) ?></p>
        <?php endif; ?>
    </div>

    <hr class="decl-linha">

    <!-- Título do documento -->
    <h2 class="decl-titulo">
        <?php
        $titulos = [
            'matricula'  => 'DECLARAÇÃO DE MATRÍCULA',
            'frequencia' => 'DECLARAÇÃO DE FREQUÊNCIA',
            'conclusao'  => 'DECLARAÇÃO DE CONCLUSÃO DO ANO LECTIVO',
            'notas'      => 'DECLARAÇÃO DE APROVEITAMENTO ESCOLAR',
        ];
        echo $titulos[$tipo] ?? 'DECLARAÇÃO ESCOLAR';
        ?>
    </h2>

    <div class="decl-corpo">

        <?php if ($tipo === 'matricula'): ?>
            <p>O(A) Director(a) da <strong><?= htmlspecialchars($nomeEscola) ?></strong> certifica que
                <strong><?= htmlspecialchars($alunoDados['nome']) ?></strong>,
                portador(a) do Bilhete de Identidade / Documento n.º <strong>___________________</strong>,
                se encontra regularmente matriculado(a) nesta instituição de ensino,
                na turma <strong><?= htmlspecialchars($alunoDados['turma_nome'] ?? '—') ?></strong>,
                do curso <strong><?= htmlspecialchars($alunoDados['curso_nome'] ?? '—') ?></strong>,
                com o número de matrícula <strong><?= htmlspecialchars($alunoDados['matricula']) ?></strong>,
                referente ao ano lectivo <strong><?= $anoLetivo ?></strong>.
            </p>
            <p>A presente declaração é emitida a pedido do(a) interessado(a) para os devidos efeitos legais.</p>

        <?php elseif ($tipo === 'frequencia'): ?>
            <p>O(A) Director(a) da <strong><?= htmlspecialchars($nomeEscola) ?></strong> certifica que
                <strong><?= htmlspecialchars($alunoDados['nome']) ?></strong>,
                matrícula n.º <strong><?= htmlspecialchars($alunoDados['matricula']) ?></strong>,
                frequentou esta instituição durante o ano lectivo de <strong><?= $anoLetivo ?></strong>,
                na turma <strong><?= htmlspecialchars($alunoDados['turma_nome'] ?? '—') ?></strong>,
                curso <strong><?= htmlspecialchars($alunoDados['curso_nome'] ?? '—') ?></strong>,
                com aproveitamento e assiduidade regulares.
            </p>
            <p>A presente declaração é emitida a pedido do(a) interessado(a) para os devidos efeitos legais.</p>

        <?php elseif ($tipo === 'conclusao'): ?>
            <p>O(A) Director(a) da <strong><?= htmlspecialchars($nomeEscola) ?></strong> certifica que
                <strong><?= htmlspecialchars($alunoDados['nome']) ?></strong>,
                matrícula n.º <strong><?= htmlspecialchars($alunoDados['matricula']) ?></strong>,
                concluiu com aproveitamento o ano lectivo de <strong><?= $anoLetivo ?></strong>,
                na turma <strong><?= htmlspecialchars($alunoDados['turma_nome'] ?? '—') ?></strong>,
                do curso <strong><?= htmlspecialchars($alunoDados['curso_nome'] ?? '—') ?></strong>.
            </p>
            <p>A presente declaração é emitida a pedido do(a) interessado(a) para os devidos efeitos legais.</p>

        <?php elseif ($tipo === 'notas'): ?>
            <p>O(A) Director(a) da <strong><?= htmlspecialchars($nomeEscola) ?></strong> certifica que
                <strong><?= htmlspecialchars($alunoDados['nome']) ?></strong>,
                matrícula n.º <strong><?= htmlspecialchars($alunoDados['matricula']) ?></strong>,
                obteve as seguintes classificações no ano lectivo de <strong><?= $anoLetivo ?></strong>:
            </p>

            <?php if (!empty($notas)): ?>
            <table class="decl-tabela-notas">
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>I Trim.</th>
                        <th>II Trim.</th>
                        <th>III Trim.</th>
                        <th>Média</th>
                        <th>Resultado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notas as $nota): ?>
                        <tr>
                            <td><?= htmlspecialchars($nota['disciplina_nome']) ?></td>
                            <td class="centralizado"><?= number_format($nota['trimestre1'], 1) ?></td>
                            <td class="centralizado"><?= number_format($nota['trimestre2'], 1) ?></td>
                            <td class="centralizado"><?= number_format($nota['trimestre3'], 1) ?></td>
                            <td class="centralizado negrito"><?= number_format($nota['media'], 1) ?></td>
                            <td class="centralizado"><?= $nota['media'] >= 10 ? 'Aprovado' : 'Reprovado' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        <?php endif; ?>

    </div>

    <!-- Data e local -->
    <p class="decl-data">
        <?= htmlspecialchars($config['morada_escola'] ?? '') ?>,
        aos <?= date('d') ?> de <?= strftime('%B', mktime(0,0,0,(int)date('m'),1)) ?> de <?= date('Y') ?>.
    </p>

    <!-- Assinaturas -->
    <div class="decl-assinaturas">
        <div class="decl-assin-bloco">
            <div class="decl-assin-linha"></div>
            <p><?= htmlspecialchars($config['diretor_escola'] ?? 'O(A) Director(a)') ?></p>
            <p style="font-size:0.8rem; color:#888;">Director(a) da Escola</p>
        </div>
        <div class="decl-assin-bloco">
            <div class="decl-assin-linha" style="width:50px;"></div>
            <p style="margin-top:8px; color:#888; font-size:0.85rem;">(Carimbo)</p>
        </div>
    </div>

</div><!-- .declaracao-documento -->

<?php endif; ?>
