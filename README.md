# Minimalista Blocks (`pkg_minimalistablocks`)

Construtor visual inline Bootstrap 5.3, blocos de conteúdo em **Joomla Layouts**, **gerenciador de layouts reutilizáveis no administrador** e **30 presets nativos em Bootstrap 5.3 puro** para **qualquer extensão do Joomla 6+** que suporte plugins de conteúdo (`com_content`, `mod_custom`, categorias, contatos e componentes de terceiros), com **54 blocos** (37 blocos completos + 17 blocos Bootstrap 5.3 puros), **1 biblioteca compartilhada**, **1 componente** e **6 plugins**, sem *page builders* pesados, sem módulos extras e sem *child theme* obrigatório. Totalmente compatível com [uzielweb/minimalista](https://github.com/uzielweb/minimalista), **Cassiopeia** e qualquer template **Bootstrap 5.3**.

---

## English Summary

**Minimalista Blocks** (`pkg_minimalistablocks`) is a universal, open-source (GPL-3.0) visual Bootstrap 5.3 editor, content block builder, reusable layout manager, and preset suite for **Joomla 6+** (`PHP 8.3+`). It works across **any extension supporting Joomla content plugins** (`onContentPrepare`, `onContentPrepareForm`, `editors-xtd`), delivering **54 overridable Joomla Layouts** (37 full-featured blocks + 17 pure Bootstrap 5.3 blocks), **30 pure Bootstrap 5.3 HTML presets** inserted directly in any editor, and an admin **Layouts Manager** inside `com_minimalistablocks`.

---

## Requisitos / Requirements

- **Joomla:** 6.0+ (100% nativo, zero dependência de *Behaviour - Backward Compatibility 6*)
- **PHP:** 8.3+ (testado em 8.3 / 8.4 / 8.5)
- **Banco de Dados:** MySQL 8.0+ / MariaDB 10.6+ (`utf8mb4` InnoDB)
- **Extensões PHP recomendadas:** `gd` (suporte WebP/AVIF), `curl`, `sodium`, `mbstring`, `dom`, `exif`, `zip`
- **Template:** Qualquer template Bootstrap 5.3 (ex.: `minimalista` ou `cassiopeia`)

---

## Arquitetura do Pacote (`pkg_minimalistablocks`)

### 1. Biblioteca Compartilhada (`lib_minimalistablocks`)
- **`BlockRegistry`**: Catálogo declarativo dos **53 blocos de conteúdo** e dos **30 presets HTML Bootstrap 5.3 puros**.
- **`BlockRenderer`**: Renderizador semântico unificado com modo **`pure_bootstrap`** (omite wrapper `.mblock-section` para saída Bootstrap 5.3 pura e carrega sob demanda componentes JS nativos do Bootstrap 5.3 via `HTMLHelper::_('bootstrap.*')`) ou wrapper completo (`section`/`aside`/`div`), ID, classes, largura (`container` vs `full-width`), largura máxima (`30/45/60/75rem`), visibilidade responsiva, espaçamentos Bootstrap (`0`–`5`), esquema de cor (`inherit`/`light`/`dark`), fundo (cor, gradiente, imagem com ponto focal + overlay + validação de contraste WCAG 2.2 AA), animações e parallax, delegando cada bloco a um **Joomla Layout sobrescrevível** em `layouts/minimalista_blocks/blocks/<tipo>.php`.
- **Utilitários:** `ContrastHelper` (WCAG 2.2 AA), `ImageHelper` (WebP/AVIF + strip EXIF), `ConsentHelper` (LGPD/GDPR), `DividerSvgHelper` (7 formas vetoriais entre faixas), `ChartSvgHelper` (gráficos SVG server-side sem JS + tabela acessível) e `CryptoHelper` (`sodium_crypto_secretbox`).

### 2. Componente Único (`com_minimalistablocks`)
- **Dashboard & Diagnóstico:** Estatísticas de conteúdos/layouts, catálogo dos 53 blocos, diagnóstico de extensões PHP, status do cache do Joomla e limpeza rápida.
- **Gerenciador de Layouts (`Layouts` / `Layout`):** CRUD completo no administrador (`#__mblocks_layouts`) para criar layouts reutilizáveis em modo **Construtor de Blocos** ou **HTML Bootstrap 5.3 Puro**, disponíveis no botão do editor (inserção de cópia ou shortcode dinâmico `{mblock_layout id="X"}`) e no seletor de importação rápida do construtor.
- **Opções Globais:** Contextos habilitados (com opção universal para qualquer formulário com editor), dados do negócio, modo claro/escuro, banner LGPD/GDPR e otimização de imagens.
- **Endpoints Seguros (Site):** Processamento de formulários (`submitForm` com CSRF, honeypot, tempo mínimo, rate-limit e `powcaptcha` sem salvar dados pessoais) e assinatura Mailchimp (`subscribe` com chave criptografada).

### 3. Plugins (`6`)
- **`plg_content_minimalistablocks`**: Universal para **qualquer contexto de conteúdo** (`com_content`, `mod_custom`, categorias, contatos e extensões de terceiros). Adiciona a aba visual **"Minimalista Blocks"** nos formulários suportados, persiste os blocos por `(context, item_id)` em `#__mblocks_content_blocks`, carrega assets sob demanda e processa `{mblocks}`, `{mblock type="..."}` e `{mblock_layout id="..."}` em qualquer conteúdo.
- **`plg_editors-xtd_minimalistablocks`**: Botão em **qualquer editor do Joomla** (TinyMCE/JCE) com 3 abas e busca em tempo real: **Bootstrap 5.3 Nativo** (30 presets HTML puros sem dependência de runtime), **Meus Layouts** (layouts salvos no componente) e **Shortcodes Minimalista** (`{mblocks}` / `{mblock}`).
- **`plg_system_minimalistablocks`**: Registra `joomla.asset.json` no Web Asset Manager, gerencia `data-bs-theme` (Light/Dark/Auto) e renderiza o banner de consentimento LGPD/GDPR.
- **`plg_content_minimalistawebp`**: Converte imagens enviadas para WebP/AVIF e remove metadados EXIF.
- **`plg_task_minimalistablocks`**: Tarefa nativa do Joomla Task Scheduler para expiração de cache e limpeza de mídias temporárias.
- **`plg_privacy_minimalistablocks`**: Declaração de capacidades de privacidade no painel nativo do Joomla.

### 4. Os 54 Blocos de Conteúdo em Joomla Layouts

| Categoria | Blocos Disponíveis |
| :--- | :--- |
| **Bootstrap 5.3 Nativo (16)** | `bs_grid`, `bs_alert`, `bs_cards`, `bs_accordion`, `bs_tabs`, `bs_carousel`, `bs_collapse`, `bs_listgroup`, `bs_modal`, `bs_offcanvas`, `bs_toast`, `bs_table`, `bs_progress`, `bs_breadcrumb`, `bs_figure`, `bs_raw` |
| **Hero & Mídia (9)** | `slideshow`, `video` *(LGPD)*, `image` *(WebP/Lightbox)*, `gallery`, `carousel`, `logos`, `marquee`, `flickr` *(cache local)*, `facebook` *(LGPD)* |
| **Estrutura & Texto (12)** | `heading`, `text`, `button`, `divider` *(linha + 7 formas SVG)*, `cta`, `features`, `cards`, `steps`, `tabs`, `accordion`, `modal`, `offcanvas` |
| **Prova Social & Dados (8)** | `counters`, `progress`, `testimonials`, `team`, `articles` *(dinâmico)*, `events`, `charts` *(SVG server-side)*, `table` |
| **Ofertas & Contato (8)** | `pricing`, `countdown`, `form`, `newsletter`, `contactdetails`, `hours` *(Aberto/Fechado)*, `map` *(OSM/Google LGPD)*, `social` |

---

## Instalação / Installation

1. Baixe `pkg_minimalistablocks-0.0.16.zip` na página de [Releases](https://github.com/uzielweb/minimalista-blocks/releases).
2. No painel administrativo do Joomla 6, acesse **Sistema > Instalar > Extensões**.
3. Envie o arquivo `.zip` para instalar biblioteca, componente, plugins e layouts em um único passo.
4. Acesse **Componentes > Minimalista Blocks** para criar seus Layouts reutilizáveis ou use o botão e a aba **Minimalista Blocks** em qualquer artigo/módulo/conteúdo.

## Build & Validação Local

```bash
php build/build.php
```

## Licença / License

GNU General Public License v3.0 or later ([LICENSE](LICENSE)).
