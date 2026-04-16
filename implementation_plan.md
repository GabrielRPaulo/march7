# Refatoração da Navbar para Glassmorphism Flutuante

Este plano propõe uma renovação do componente de cabeçalho global do site MARCH7 para atingir uma estética mais contemporânea, implementando a técnica de "Glassmorphism" no formato de pílula (pill shape) que reage ao direcionamento da rolagem da tela (scroll).

## User Review Required

> [!IMPORTANT]
> **Cor do Vidro (Scrolled)**
> Você sugeriu `rgba(255, 255, 255, 0.8)` (vidro fosco claro) ou o **Azul da Logo** com transparência. No plano atual, definirei o vidro branco (`rgba(255,255,255,0.9)`) quando rolar a página, para que o menu continue com alto contraste e elegância em todas as páginas do site. Se preferir o Azul Escuro translúcido na rolagem, me responda dizendo "Pode usar o azul" ou "Mantenha o branco".

> [!WARNING]
> **Adaptação do Tema Escuro/Claro**
> No topo transparente das páginas com *hero image* (fundo escuro), os textos e o botão serão brancos. Ao rolar (quando o fundo ficar claro translúcido), os textos se tornarão automaticamente `var(--text-graphite)` para garantir leitura.

## Proposed Changes

### 1. `includes/header.php`
Adicionaremos o novo botão 'ORÇAMENTOS' ao lado direito da listagem de rotas e reorganizaremos as classes da `div.container` padrão do Bootstrap.
A navbar passará a responder por `max-width: 1200px` criando a silhueta em pílula.

### 2. `assets/css/style.css`
A verdadeira transformação estética ocorrerá aqui.
- Implementar: `.navbar` base como uma "pílula" (`border-radius: 50px`, `margin: 20px auto`, `max-width: 1200px`, `backdrop-filter: blur(15px)`).
- Implementar transição de `.navbar.scrolled`: remoção de margens (`margin: 0`), expansão (`max-width: 100%`, `border-radius: 0`), transição suave de 0.4s, e aumento da opacidade do vidro.
- Mudar tipografia dos links para `Cormorant Garamond` (com aumento adequado de *font-size* já que é uma fonte serifa fina).
- Adicionar estilização do botão "ORÇAMENTOS" com estilo outline e bordas arredondadas.

## Verification Plan
1. Injetar a estrutura HTML do botão.
2. Refazer o bloco `/* ===== Navbar ===== */` inteiro dentro do seu `style.css`.
3. Validar a transição suave de vidro (Glassmorphism) e expansão.
4. O botão "ORÇAMENTOS" deve teve ser levado para o whatsapp
