/**
 * JAVASCRIPT DO SISTEMA SGP ESCOLAR
 *
 * Funções simples e bem comentadas para melhorar a
 * experiência do utilizador. Sem frameworks externos —
 * JavaScript puro (vanilla JS).
 */

document.addEventListener('DOMContentLoaded', function () {

    // =================================================================
    // 1. CONFIRMAÇÃO ANTES DE REMOVER
    //    Impede remoção acidental ao exigir confirmação do utilizador.
    // =================================================================
    const botoesRemover = document.querySelectorAll('.btn-remover');

    botoesRemover.forEach(function (botao) {
        botao.addEventListener('click', function (evento) {
            const nome = botao.getAttribute('data-nome') || 'este registo';

            if (!confirm('Tem a certeza que deseja remover "' + nome + '"?\nEsta acção não pode ser desfeita.')) {
                evento.preventDefault(); // Cancela o clique se o utilizador escolher "Não"
            }
        });
    });


    // =================================================================
    // 2. FECHAR ALERTAS AUTOMATICAMENTE
    //    Mensagens de sucesso e erro desaparecem ao fim de 5 segundos.
    // =================================================================
    const alertas = document.querySelectorAll('.alerta');

    alertas.forEach(function (alerta) {
        setTimeout(function () {
            alerta.style.transition = 'opacity 0.6s ease';
            alerta.style.opacity    = '0';

            setTimeout(function () { alerta.remove(); }, 600);
        }, 5000);
    });


    // =================================================================
    // 3. CÁLCULO AUTOMÁTICO DA MÉDIA — 3 TRIMESTRES com MAC/PP/PT
    //    Quando o professor digita os componentes, a média total é
    //    calculada em tempo real.
    // =================================================================
    const camposNota = document.querySelectorAll('.campo-nota');

    camposNota.forEach(function (campo) {
        campo.addEventListener('input', function () {
            const alunoId = this.getAttribute('data-aluno');
            const linha   = document.querySelector('[data-linha-aluno="' + alunoId + '"]');

            if (!linha) return;

            const mac1 = parseFloat(linha.querySelector('[data-campo="mac1"]')?.value) || 0;
            const pp1  = parseFloat(linha.querySelector('[data-campo="pp1"]')?.value) || 0;
            const pt1  = parseFloat(linha.querySelector('[data-campo="pt1"]')?.value) || 0;
            const mac2 = parseFloat(linha.querySelector('[data-campo="mac2"]')?.value) || 0;
            const pp2  = parseFloat(linha.querySelector('[data-campo="pp2"]')?.value) || 0;
            const pt2  = parseFloat(linha.querySelector('[data-campo="pt2"]')?.value) || 0;
            const mac3 = parseFloat(linha.querySelector('[data-campo="mac3"]')?.value) || 0;
            const pp3  = parseFloat(linha.querySelector('[data-campo="pp3"]')?.value) || 0;
            const pt3  = parseFloat(linha.querySelector('[data-campo="pt3"]')?.value) || 0;

            const t1 = ((mac1 + pp1 + pt1) / 3) || 0;
            const t2 = ((mac2 + pp2 + pt2) / 3) || 0;
            const t3 = ((mac3 + pp3 + pt3) / 3) || 0;
            const media = ((t1 + t2 + t3) / 3).toFixed(1);

            const campoMedia = linha.querySelector('.campo-media');
            if (campoMedia) {
                campoMedia.textContent = media;

                const aprovado = parseFloat(media) >= 10;
                campoMedia.className = 'campo-media negrito ' + (aprovado ? 'nota-aprovado' : 'nota-reprovado');
            }
        });
    });


    // =================================================================
    // 4. BOTÕES "TODOS PRESENTES" / "TODOS FALTARAM"
    //    Na folha de frequência, marca ou desmarca todos os alunos.
    // =================================================================
    const btnTodosPresentes = document.getElementById('btn-todos-presentes');
    const btnTodosFaltas    = document.getElementById('btn-todos-faltas');

    if (btnTodosPresentes) {
        btnTodosPresentes.addEventListener('click', function () {
            document.querySelectorAll('.check-presenca').forEach(function (chk) {
                chk.checked = true;
            });
        });
    }

    if (btnTodosFaltas) {
        btnTodosFaltas.addEventListener('click', function () {
            document.querySelectorAll('.check-presenca').forEach(function (chk) {
                chk.checked = false;
            });
        });
    }


    // =================================================================
    // 5. PREENCHIMENTO AUTOMÁTICO DA DURAÇÃO DO CURSO
    //    Ao selecionar o tipo (Técnico/PUNIV), ajusta automaticamente
    //    os anos de duração no formulário de cursos.
    // =================================================================
    const selectTipo = document.getElementById('select-tipo');
    if (selectTipo) {
        selectTipo.addEventListener('change', function () {
            const campoDuracao = document.getElementById('campo-duracao');
            if (campoDuracao) {
                campoDuracao.value = (this.value === 'puniv') ? 3 : 2;
            }
        });
    }

});
