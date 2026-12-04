<script>
    function atualizarDuracao(inicio, fim, destino) {
        const inicioMinutos = converterMinutos(inicio.value);
        const fimMinutos = converterMinutos(fim.value);
        const elemento = document.getElementById(destino);

        if (inicioMinutos === null || fimMinutos === null || fimMinutos <= inicioMinutos) {
            elemento.textContent = '--';
            return;
        }

        const duracao = fimMinutos - inicioMinutos;
        elemento.textContent = `${Math.floor(duracao / 60)}h ${duracao % 60}min`;
    }

    function converterMinutos(valor) {
        if (!valor) return null;
        const [horas, minutos] = valor.split(':').map(Number);
        return (horas * 60) + minutos;
    }

    document.querySelectorAll('.radio input, .sono-btn input').forEach((input) => {
        input.addEventListener('change', () => {
            document.querySelectorAll(`input[name="${input.name}"]`).forEach((item) => {
                item.parentElement.classList.toggle('selected', item.checked);
            });
        });
    });

    const periodos = [
        ['sono_inicio_1', 'sono_fim_1', 'duracao-1'],
        ['sono_inicio_2', 'sono_fim_2', 'duracao-2']
    ];

    const camposSono = periodos.flatMap(([inicioNome, fimNome]) => [
        document.querySelector(`[name="${inicioNome}"]`),
        document.querySelector(`[name="${fimNome}"]`)
    ]);

    function atualizarCamposSono() {
        const escolhaSono = document.querySelector('[name="dormiu"]:checked')?.value;
        const naoDormiu = escolhaSono === 'nao';
        const dormiu = escolhaSono === 'sim';

        camposSono.forEach((campo) => {
            campo.disabled = naoDormiu;
            campo.required = false;
        });

        if (dormiu) {
            const inicio1 = document.querySelector('[name="sono_inicio_1"]');
            const fim1 = document.querySelector('[name="sono_fim_1"]');
            const inicio2 = document.querySelector('[name="sono_inicio_2"]');
            const fim2 = document.querySelector('[name="sono_fim_2"]');
            const periodo1Preenchido = inicio1.value || fim1.value;
            const periodo2Preenchido = inicio2.value || fim2.value;

            inicio1.required = Boolean(fim1.value) || (!periodo1Preenchido && !periodo2Preenchido);
            fim1.required = Boolean(inicio1.value);
            inicio2.required = Boolean(fim2.value);
            fim2.required = Boolean(inicio2.value);
        }

        if (naoDormiu) {
            periodos.forEach(([, , destino]) => {
                document.getElementById(destino).textContent = '--';
            });
        } else {
            periodos.forEach(([inicioNome, fimNome, destino]) => {
                atualizarDuracao(
                    document.querySelector(`[name="${inicioNome}"]`),
                    document.querySelector(`[name="${fimNome}"]`),
                    destino
                );
            });
        }
    }

    document.querySelectorAll('[name="dormiu"]').forEach((input) => {
        input.addEventListener('change', atualizarCamposSono);
    });

    periodos.forEach(([inicioNome, fimNome, destino]) => {
        const inicio = document.querySelector(`[name="${inicioNome}"]`);
        const fim = document.querySelector(`[name="${fimNome}"]`);
        const atualizar = () => {
            atualizarDuracao(inicio, fim, destino);
            atualizarCamposSono();
        };
        inicio.addEventListener('input', atualizar);
        fim.addEventListener('input', atualizar);
        atualizar();
    });

    atualizarCamposSono();

    const fraldasList = document.getElementById('fraldas-list');
    const fraldaTemplate = document.getElementById('fralda-template');
    const indicesExistentes = Array.from(fraldasList.querySelectorAll('[name^="fraldas["]'))
        .map((campo) => Number(campo.name.match(/^fraldas\[(\d+)\]/)?.[1]))
        .filter(Number.isFinite);
    let proximoIndiceFralda = indicesExistentes.length ? Math.max(...indicesExistentes) + 1 : 0;

    document.getElementById('adicionar-fralda').addEventListener('click', () => {
        const html = fraldaTemplate.innerHTML.replace(/__INDEX__/g, String(proximoIndiceFralda++));
        fraldasList.insertAdjacentHTML('beforeend', html);
    });

    fraldasList.addEventListener('click', (event) => {
        const botaoRemover = event.target.closest('[data-remove-fralda]');
        if (botaoRemover) {
            botaoRemover.closest('[data-fralda-item]').remove();
        }
    });
</script>