# Cadastro de Alunos - PHP

Projeto acadêmico em **HTML**, **CSS**, **JavaScript** e **PHP** para cadastro e listagem de alunos com requisições assíncronas via `XMLHttpRequest`, sem recarregar a página.

Desenvolvido por [Luís Otávio](https://github.com/LuisSilvaDEV01) — atividade de PROGRAMAÇÃO II.

## Sobre o projeto

A proposta deste trabalho foi criar uma pequena aplicação web de cadastro de alunos, compreendendo o fluxo entre formulário HTML, JavaScript, requisição assíncrona e processamento PHP. Os dados são validados no servidor, gravados em arquivo texto e listados em tabela HTML, tudo sem atualização completa da página.

## Funcionalidades

- Formulário com nome, matrícula, e-mail, curso e período
- Envio assíncrono com `XMLHttpRequest` (método `POST`)
- Impedimento do envio tradicional com `event.preventDefault()`
- Validação em PHP (nome, matrícula, e-mail e período)
- Gravação dos alunos em `alunos.txt` com `file_put_contents()`
- Listagem assíncrona com `XMLHttpRequest` (método `GET`)
- Tabela HTML com matrícula, nome, e-mail, curso e período
- Mensagem “Processando...” durante a requisição
- Limpeza do formulário após cadastro com sucesso
- Impedimento de matrícula duplicada

## Como usar

1. Coloque a pasta do projeto no diretório do servidor local (`www` do Laragon, `htdocs` do XAMPP, etc.)
2. Inicie o Apache/Nginx com suporte a PHP
3. Acesse no navegador, por exemplo:
   - `http://localhost/Atividade5/index.html`

Ou, com o servidor embutido do PHP:

```bash
php -S localhost:8080
```

Depois abra: `http://localhost:8080/index.html`

> Os arquivos `.php` precisam ser abertos pelo servidor local. Abrir direto com `file://` não processa o PHP.

## Estrutura do projeto

```
├── index.html                 # Formulário e áreas de resultado
├── style.css                  # Apresentação da interface
├── script.js                  # Requisições XMLHttpRequest
├── cadastrar.php              # Validação e gravação dos dados
├── listar.php                 # Leitura e listagem dos alunos
├── alunos.txt                 # Persistência dos registros
├── respostas_conceituais.txt  # Respostas das questões conceituais
└── README.md
```

## Tecnologias

- HTML5
- CSS3
- JavaScript (Vanilla)
- PHP
- XMLHttpRequest
- Git e GitHub

## Observações

- Projeto com fins acadêmicos
- A comunicação entre navegador e servidor ocorre obrigatoriamente por `XMLHttpRequest`
- Os alunos são armazenados em arquivo texto no formato: `matricula|nome|email|curso|periodo`

## Autor

**Luís Otávio**  
GitHub: [LuisSilvaDEV01](https://github.com/LuisSilvaDEV01)

Curso de Sistemas de Informação - Universidade Estadual de Montes Claros
