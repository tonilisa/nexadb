# dev-pmo — Tema para phpMyAdmin

Tema claro, limpo e minimalista na linguagem visual do **Tailwind CSS** —
página em gray-50, superfícies brancas, hairlines em gray-200, acentos em
blue-600 (`#2563eb`) — com ícones redesenhados em estilo **Lucide**
(traço 2px, cantos arredondados, sem preenchimento). Estrutura baseada no
BooDark 1.2.0 (Bootstrap 5.3) e nas convenções oficiais de temas do
phpMyAdmin 5.2.

## Instalação

1. Extraia o arquivo `dev-pmo-1.0.0.zip`; ele cria a pasta `dev-pmo/`.
2. Copie a pasta `dev-pmo/` para o diretório `themes/` da sua instalação do
   phpMyAdmin:

   ```
   phpMyAdmin/themes/dev-pmo/
   ```

3. Na página inicial do phpMyAdmin, abra **Aparência geral → Tema** e
   selecione **dev-pmo**. A escolha fica salva no seu navegador.

Não remova os temas padrão (`pmahomme`): o phpMyAdmin faz fallback para
eles quando um tema não inclui algum ícone ou estilo.

## Paleta (Tailwind)

| Uso                         | Cor       | Token Tailwind |
|-----------------------------|-----------|----------------|
| Fundo da página             | `#f9fafb` | gray-50        |
| Componentes (tabelas, cards)| `#ffffff` | white          |
| Bordas (hairlines)          | `#e5e7eb` | gray-200       |
| Texto                       | `#111827` | gray-900       |
| Texto secundário            | `#6b7280` | gray-500       |
| Acento (primário/links)     | `#2563eb` | blue-600       |
| Hover de links              | `#1d4ed8` | blue-700       |
| Selecionado (sidebar/tabela)| `#eff6ff` | blue-50        |
| Console SQL / editor        | `#0f172a` | slate-900      |
| Sucesso                     | `#16a34a` | green-600      |
| Erro                        | `#dc2626` | red-600        |
| Alerta                      | `#d97706` | amber-600      |

## Ícones

Todos os ícones vetoriais do tema foram redesenhados no estilo Lucide:
grade de 24×24, traço de 2px, terminações arredondadas (`stroke-linecap:
round`), sem preenchimento. Cores semânticas: cinza neutro por padrão,
verde para ações de adição, vermelho para destrutivas e âmbar para avisos.

## Personalização

O CSS é compilado a partir de `scss/`. Para ajustar cores, espaçamentos,
raio dos cantos ou sombras, edite:

- `scss/core/_colors.scss` — paleta (escala Tailwind);
- `scss/core/_variables.scss` — tokens do tema (fundo, acento, raio, sombras);
- `scss/components/_icons.scss` — ícones (SVGs em data-URI);
- `scss/base/_polish.scss` — acabamento (scrollbars, seleção, foco, abas).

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
