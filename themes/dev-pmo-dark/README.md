# dev-pmo-dark — Tema para phpMyAdmin

Tema escuro, limpo e minimalista na linguagem visual do **Tailwind CSS** —
página em gray-950 (`#030712`), superfícies em gray-900 (`#111827`), hairlines
em gray-800 (`#1f2937`), acentos em blue-500 (`#3b82f6`) — com ícones em
estilo **Lucide** (traço 2px, cantos arredondados, sem preenchimento).
Estrutura baseada no BooDark 1.2.0 (Bootstrap 5.3) e nas convenções oficiais
de temas do phpMyAdmin 5.2.

É a variante dark do tema **dev-pmo** (claro): instale os dois lado a lado e
alterne entre eles na página de aparência do phpMyAdmin.

## Instalação

1. Extraia o arquivo `dev-pmo-dark-1.0.0.zip`; ele cria a pasta `dev-pmo-dark/`.
2. Copie a pasta `dev-pmo-dark/` para o diretório `themes/` da sua instalação
   do phpMyAdmin:

   ```
   phpMyAdmin/themes/dev-pmo-dark/
   ```

3. Na página inicial do phpMyAdmin, abra **Aparência geral → Tema** e
   selecione **dev-pmo-dark**. A escolha fica salva no seu navegador.

Não remova os temas padrão (`pmahomme`): o phpMyAdmin faz fallback para
eles quando um tema não inclui algum ícone ou estilo.

## Paleta (Tailwind, dark mode)

| Uso                          | Cor       | Token Tailwind |
|------------------------------|-----------|----------------|
| Fundo da página              | `#030712` | gray-950       |
| Componentes (tabelas, cards) | `#111827` | gray-900       |
| Bordas (hairlines)           | `#1f2937` | gray-800       |
| Texto                        | `#f3f4f6` | gray-100       |
| Texto secundário / ícones    | `#9ca3af` | gray-400       |
| Acento (primário/botões)     | `#3b82f6` | blue-500       |
| Links                        | `#60a5fa` | blue-400       |
| Hover de links               | `#93c5fd` | blue-300       |
| Selecionado (sidebar/tabela) | `rgba(59,130,246,.16)` | blue-500/16 |
| Console SQL / editor         | `#0f172a` | slate-900      |
| Sucesso                      | `#22c55e` | green-500      |
| Erro                         | `#ef4444` | red-500        |
| Alerta                       | `#f59e0b` | amber-500      |

No dark mode os estados de hover clareiam (blue-500 → blue-400 → blue-300),
invertendo a direção do tema claro — é por isso que os aliases legados em
`scss/core/_colors.scss` apontam para tons mais claros.

## Ícones

Todos os ícones vetoriais seguem o estilo Lucide: grade de 24×24, traço de
2px, terminações arredondadas, sem preenchimento. No dark mode a cor neutra
dos ícones sobe para gray-400 e a máscara dos badges compostos
(`view_add`, `trigger_add`) usa `$pma-icon-badge-bg`, definido em
`_colors.scss`, para casar com a superfície dos cards.

## Personalização

O CSS é compilado a partir de `scss/`. Para ajustar cores, espaçamentos,
raio dos cantos ou sombras, edite:

- `scss/core/_colors.scss` — paleta dark (escalas Tailwind + aliases);
- `scss/core/_variables.scss` — tokens do tema (fundo, acento, raio, sombras);
- `scss/components/_icons.scss` — ícones (SVGs em data-URI);
- `scss/base/_polish.scss` — acabamento (scrollbars, seleção, foco, abas,
  alertas dark).

Recompile com:

```bash
npm install
npm run build:all
# equivale a:
# npx sass --load-path=node_modules scss/theme.scss css/theme.css --no-source-map
# npx rtlcss css/theme.css css/theme.rtl.css
```

## Compatibilidade

- phpMyAdmin **5.2.x**
- Bootstrap 5.3.8 (compilado dentro do tema)
- Suporte a idiomas da direita para a esquerda via `css/theme.rtl.css`

## Licença

Distribuído sob a licença MIT, seguindo o modelo do BooDark
(https://github.com/adorade/boodark) de Adorade.
