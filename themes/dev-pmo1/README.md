# Slate — Tema para phpMyAdmin

Tema escuro, moderno e minimalista com acentos índigo, inspirado na estrutura
do BooDark 1.2.0 (Bootstrap 5.3) e nas convenções oficiais de temas do
phpMyAdmin 5.2.

## Instalação

1. Extraia o arquivo `slate-1.0.0.zip`; ele cria a pasta `slate/`.
2. Copie a pasta `slate/` para o diretório `themes/` da sua instalação do
   phpMyAdmin:

   ```
   phpMyAdmin/themes/slate/
   ```

3. Na página inicial do phpMyAdmin, abra **Aparência geral → Tema** e
   selecione **Slate**. A escolha fica salva no seu navegador.

Não remova os temas padrão (`pmahomme`): o phpMyAdmin faz fallback para
eles quando um tema não inclui algum ícone ou estilo.

## Paleta

| Uso                    | Cor       |
|------------------------|-----------|
| Fundo da página        | `#0d1117` |
| Componentes (tabelas, cards) | `#161b22` |
| Superfícies elevadas   | `#21262d` |
| Bordas                 | `#30363d` |
| Texto                  | `#e6edf3` |
| Texto secundário       | `#8b949e` |
| Acento (primário/índigo) | `#6366f1` |
| Índigo claro (links)   | `#818cf8` |
| Sucesso                | `#3fb950` |
| Erro                   | `#f85149` |
| Alerta                 | `#d29922` |

## Personalização

O CSS é compilado a partir de `scss/`. Para ajustar cores, espaçamentos,
raio dos cantos ou sombras, edite:

- `scss/core/_colors.scss` — paleta de cores;
- `scss/core/_variables.scss` — tokens do tema (fundo, acento, raio, sombras);
- `scss/base/_slate.scss` — polimento (scrollbars, seleção, foco, abas).

Recompile com:

```bash
npm install bootstrap@5.3.8 sass rtlcss
npx sass --load-path=node_modules scss/theme.scss css/theme.css --no-source-map
npx rtlcss css/theme.css css/theme.rtl.css
```

## Compatibilidade

- phpMyAdmin **5.2.x**
- Bootstrap 5.3.8 (compilado dentro do tema)
- Suporte a idiomas da direita para a esquerda via `css/theme.rtl.css`

## Licença

Distribuído sob a licença MIT, seguindo o modelo do BooDark
(https://github.com/adorade/boodark) de Adorade.
