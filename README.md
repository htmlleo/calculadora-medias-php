# calculadora-medias-php

## 👨‍🎓 IDENTIFICAÇÃO DO PROJETO

- Leonardo Estevão Alves — R.A: 00250458-1
- Vinicius Correia De Andrade — R.A: 251953-1

## 🎯 OBJETIVO DO SISTEMA

Desenvolver uma Calculadora de Médias em PHP com Bootstrap, com interface moderna e responsiva.

## ⚙️ FUNCIONALIDADES OBRIGATÓRIAS

1.  **Formulário principal**
    *   Criar um formulário estilizado com Bootstrap
    *   Ler 4 notas (médias) digitadas pelo usuário
2.  **Cálculo da média**
    *   Calcular a média das 4 notas usando PHP
    *   Exibir a média final formatada (2 casas decimais)
3.  **Sistema de conceitos**
    Baseado na média final:
    *   **A** → média acima de 9
    *   **B** → média acima de 7
    *   **C** → média acima de 4
    *   **D** → demais médias
4.  **Mensagens obrigatórias**
    Exibir a mensagem correspondente ao conceito:
    *   Conceito A → “Aprovado com Louvor”
    *   Conceito B → “Aluno Aprovado”
    *   Conceito C → “Recuperação, sua chance de passar”
    *   Conceito D → “Poxa vida, vamos tentar novamente ano que vem”
5.  **Sistema de recuperação (OBRIGATÓRIO)**
    Se o aluno ficar com conceito C:
    *   Exibir um segundo formulário de recuperação
    *   Ler a nota da recuperação
    *   Somar com a média bimestral
    *   **Regra de aprovação na recuperação:**
        *   Se média + recuperação ≥ 10 → aprovado
        *   Caso contrário → reprovado

## 🎨 FRONT-END (OBRIGATÓRIO)

*   Usar Bootstrap 5
*   Layout moderno e responsivo
*   Formulário centralizado
*   Cards para exibição dos resultados
*   Alertas visuais para mensagens

## 📁 ESTRUTURA DO PROJETO

*   `src/index.php` (Arquivo principal do sistema)
*   `README.md` (Documentação do projeto)
*   Estilização apenas com Bootstrap (sem necessidade de CSS externo obrigatório)

## 📌 REQUISITO EXTRA

*   Código limpo e comentado
*   Organização simples e funcional
*   Foco em clareza para avaliação acadêmica

## 🚀 ENTREGA FINAL

Ao final, o sistema deve estar pronto para:

*   Rodar em servidor local (XAMPP ou similar)
*   Ser enviado para GitHub como repositório completo
*   Funcionar sem erros
