# 🐘 Estudos de PHP — Da Faculdade ao Portfólio

Projeto com códigos e exercícios desenvolvidos durante o curso de PHP da faculdade,
organizados e comentados para consulta e demonstração de conhecimento em:

- Lógica de programação (loops, arrays)
- Funções e parâmetros
- Manipulação de dados via `$_GET` e formulários
- Reuso de código com `include` / `require`
- Sessões (`$_SESSION`) e Cookies (`$_COOKIE`)

## 📁 Estrutura

```
portfolio-php/
├── 01-intro-html-php/       → Primeiros passos com PHP + HTML
├── 02-arrays-e-loops/       → Loops (while, do-while, for, foreach) e Arrays
├── 03-funcoes-get-include/  → Funções, Query String ($_GET), Formulários, include/require
├── 04-sessoes-cookies/      → $_SESSION e $_COOKIE
└── desafios/                → Exercícios práticos resolvidos (mini-sistemas)
```

## 🚀 Como rodar

Requer PHP instalado (ou XAMPP). Para rodar localmente com o servidor embutido do PHP:

```bash
php -S localhost:8000
```

Depois é só acessar `http://localhost:8000/pasta/arquivo.php` no navegador.

## 🧠 Desafios resolvidos

Pasta `desafios/` contém mini-sistemas completos que unem os conceitos das aulas:

| Arquivo | Descrição |
|---|---|
| `calculadora-imc.php` | Calcula IMC com faixa etária e alertas de saúde |
| `login-salario-bonus.php` | Autenticação simples + cálculo de salário com bônus |
| `carrinho-compras.php` | Simulador de carrinho com cálculo de frete |
| `gerenciamento-estoque.php` | Sistema de estoque com médias e categorias |
| `numeros-pares-impares-primos.php` | Organização de números com cálculo de fatorial |
| `cadastro-funcionarios.php` | Classificação de funcionários por faixa salarial (`match`) |
| `ranking-alunos.php` | Ranking de alunos ordenado por média (`usort`) |

## 📚 Conteúdo por aula

- **Aula 1** — Introdução ao PHP e HTML
- **Aula 3** — Arrays e Loop
- **Aula 4** — Funções, GET, Include e Require
- **Aula 6** — Sessões e Cookies

---
Feito com 🐘 PHP — material de estudo pessoal.
