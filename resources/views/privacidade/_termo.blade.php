{{-- Termo de Consentimento. $perfil: 'responsavel', 'equipe' ou null (mostra os dois) --}}
<div id="termo">
    @if($perfil === null || $perfil === 'responsavel')
        <div class="priv-termo">
            <h3>Termo de Consentimento: responsáveis legais</h3>
            <p>
                Declaro que sou pai, mãe ou responsável legal da(s) criança(s) vinculada(s) à minha conta e, nessa condição,
                <strong>autorizo a escola a tratar, por meio do LumiKids, os dados dessa(s) criança(s)</strong> descritos na
                Política de Privacidade (identificação, frequência, rotina diária, incluindo alimentação, sono e trocas de fralda,
                pareceres descritivos e comunicados), para as finalidades ali informadas.
                Estou ciente de que posso <strong>revogar esta autorização a qualquer momento</strong>, mediante pedido à escola.
            </p>
        </div>
    @endif

    @if($perfil === null || $perfil === 'equipe')
        <div class="priv-termo">
            <h3>Termo de Consentimento: professores e administradores</h3>
            <p>
                Declaro que li a Política de Privacidade e me comprometo a usar os dados de crianças e famílias
                <strong>apenas para as finalidades escolares</strong>, mantendo sigilo e sem compartilhar essas informações
                fora do sistema ou com pessoas não autorizadas.
            </p>
        </div>
    @endif
</div>
