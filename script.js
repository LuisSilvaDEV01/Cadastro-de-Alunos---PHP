document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formAluno");
    const btnListar = document.getElementById("btnListar");
    const mensagem = document.getElementById("mensagem");
    const listaAlunos = document.getElementById("listaAlunos");

    form.addEventListener("submit", function (event) {
        /*
         * event.preventDefault() é necessário para impedir o envio tradicional
         * do formulário HTML. Sem esse comando, o navegador recarregaria a
         * página ao clicar em Cadastrar, quebrando o fluxo assíncrono com
         * XMLHttpRequest e apagando a mensagem exibida dinamicamente.
         */
        event.preventDefault();

        const nome = document.getElementById("nome").value.trim();
        const matricula = document.getElementById("matricula").value.trim();
        const email = document.getElementById("email").value.trim();
        const curso = document.getElementById("curso").value.trim();
        const periodo = document.getElementById("periodo").value.trim();

        const dados =
            "nome=" + encodeURIComponent(nome) +
            "&matricula=" + encodeURIComponent(matricula) +
            "&email=" + encodeURIComponent(email) +
            "&curso=" + encodeURIComponent(curso) +
            "&periodo=" + encodeURIComponent(periodo);

        mensagem.className = "processando";
        mensagem.textContent = "Processando...";

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "cadastrar.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    const resposta = xhr.responseText.trim();
                    const sucesso = resposta.toLowerCase().indexOf("sucesso") !== -1;

                    mensagem.className = sucesso ? "sucesso" : "erro";
                    mensagem.textContent = resposta;

                    // Desafio opcional (b): limpar o formulário após sucesso
                    if (sucesso) {
                        form.reset();
                    }
                } else {
                    mensagem.className = "erro";
                    mensagem.textContent = "Erro na comunicação com o servidor. Código: " + xhr.status;
                }
            }
        };

        xhr.send(dados);
    });

    btnListar.addEventListener("click", function () {
        mensagem.className = "processando";
        mensagem.textContent = "Processando...";

        let xhr = new XMLHttpRequest();
        xhr.open("GET", "listar.php", true);

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    mensagem.className = "";
                    mensagem.textContent = "";
                    listaAlunos.innerHTML = xhr.responseText;
                } else {
                    mensagem.className = "erro";
                    mensagem.textContent = "Erro ao listar alunos. Código: " + xhr.status;
                }
            }
        };

        xhr.send();
    });
});
