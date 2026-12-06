document.addEventListener("DOMContentLoaded", () => {
    const busca = document.getElementById("buscar-aluno");
    const lista = document.getElementById("alunos-lista");
    const semResultado = document.getElementById("alunos-sem-resultado");

    if (!busca || !lista) return;

    // Ignora acentos e maiúsculas: "joao" encontra "João"
    const normalizar = (texto) =>
        (texto || "")
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLocaleLowerCase("pt-BR")
            .trim();

    const alunos = [...lista.querySelectorAll(".aluno-item")];

    // Mostra alunos de todas as escolas (um responsável pode ter filhos em escolas diferentes).
    // A busca vale para o nome do aluno e o nome da escola.
    const atualizarAlunos = () => {
        const termo = normalizar(busca.value);
        let encontrados = 0;

        alunos.forEach((aluno) => {
            const texto = normalizar(`${aluno.dataset.nome} ${aluno.dataset.escola || ""}`);
            const corresponde = termo === "" || texto.includes(termo);

            aluno.hidden = !corresponde;
            if (corresponde) encontrados++;
        });

        if (semResultado) {
            semResultado.hidden = encontrados > 0 || alunos.length === 0;
        }
    };

    busca.addEventListener("input", atualizarAlunos);
    busca.addEventListener("keydown", (evento) => {
        if (evento.key === "Enter") evento.preventDefault();
    });
    atualizarAlunos();
});
