(function () {
  'use strict';

  const STRINGS = {
    pt: {
      nav_features: 'Recursos',
      nav_catalog: 'Catálogo (84)',
      nav_install: 'Instalação',
      nav_download: 'Baixar v0.0.12',
      hero_title: 'Construa páginas Bootstrap 5.3 direto no editor do Joomla, sem peso extra.',
      hero_subtitle: 'Edição visual inline de linhas, colunas e componentes Bootstrap 5.3 no TinyMCE, gerenciador de layouts reutilizáveis, 30 presets HTML puros e 54 blocos em Joomla Layouts sobrescrevíveis — zero page builders proprietários.',
      hero_cta_download: 'Baixar Pacote (.zip)',
      hero_cta_github: 'Ver no GitHub',
      demo_hint: 'Experimente redimensionar as colunas como no editor:',
      demo_slider: 'Proporção cooperativa (1 a 11)',
      feat_heading: 'Tudo o que você precisa para criar no Joomla nativo',
      feat_lead: 'Compatível com Minimalista, Cassiopeia e qualquer template Bootstrap 5.3.',
      feat1_title: 'Grid Visual Inline no TinyMCE',
      feat1_desc: 'Alças ultraminimalistas nos cantos e meios ao passar o mouse: crie linhas, divida colunas, reordene com arrastar e soltar e redimensione de 1 a 12 colunas em tempo real com Ctrl+Z nativo.',
      feat2_title: 'Inspetor Universal de Classes Bootstrap',
      feat2_desc: 'Edite classes CSS em linhas, colunas, seções e qualquer elemento interno com 6 abas por ícone, autocompletar instantâneo e substituição inteligente de classes conflitantes.',
      feat3_title: 'Estúdio de Componentes Bootstrap 5.3',
      feat3_desc: 'Configure ao vivo no editor Carrosséis (slides, legenda, autoplay), Abas/Pills, Acordeões, List Groups, Cards, Botões, Alertas, Tabelas, Barras de Progresso, Modais, Offcanvas, Imagens, Ratio e Menus.',
      feat4_title: '54 Joomla Layouts + Modal Guiada',
      feat4_desc: 'Modal com miniaturas SVG e descrições claras para leigos, reunindo 30 presets Bootstrap 5.3 puros, layouts reutilizáveis e 54 blocos em Joomla Layouts 100% sobrescrevíveis no seu template.',
      cat_heading: 'Catálogo Completo (30 Presets + 54 Joomla Layouts)',
      cat_lead: 'Filtre por tipo ou pesquise para explorar cada recurso incluído no pacote.',
      cat_all: 'Todos (84)',
      cat_presets: 'Bootstrap Puro (30)',
      cat_layouts: 'Joomla Layouts (54)',
      search_ph: 'Buscar preset ou bloco...',
      inst_title: 'Instalação Rápida no Joomla 5 / 6',
      inst_step1: 'Baixe o arquivo pkg_minimalistablocks-0.0.12.zip na página oficial de Releases no GitHub.',
      inst_step2: 'No painel do Joomla, acesse Sistema -> Instalar -> Extensões e envie o pacote .zip.',
      inst_step3: 'Abra qualquer artigo no TinyMCE e use a barra Grade Bootstrap / + Bootstrap ou o botão Minimalista Blocks.',
      inst_step4: 'Atualizações futuras aparecem automaticamente pelo servidor nativo via update.xml.',
      tech_title: 'Arquitetura Limpa & Override',
      tech_override: 'Sobrescreva qualquer um dos 54 Joomla Layouts diretamente no seu template sem perder alterações em atualizações:',
      tech_update: 'URL do servidor de atualização (update.xml):',
      type_preset: 'Bootstrap 5.3 Puro',
      type_layout: 'Joomla Layout'
    },
    en: {
      nav_features: 'Features',
      nav_catalog: 'Catalog (84)',
      nav_install: 'Install',
      nav_download: 'Download v0.0.12',
      hero_title: 'Build Bootstrap 5.3 pages straight inside the Joomla editor, with zero bloat.',
      hero_subtitle: 'Inline visual row, column, and Bootstrap 5.3 component editing in TinyMCE, reusable layouts manager, 30 pure HTML presets, and 54 overridable Joomla Layout blocks — without proprietary page builders.',
      hero_cta_download: 'Download Package (.zip)',
      hero_cta_github: 'View on GitHub',
      demo_hint: 'Try resizing columns interactively just like in the editor:',
      demo_slider: 'Cooperative grid split (1 to 11)',
      feat_heading: 'Everything you need inside native Joomla',
      feat_lead: 'Works seamlessly with Minimalista, Cassiopeia, and any Bootstrap 5.3 template.',
      feat1_title: 'Inline Visual TinyMCE Grid',
      feat1_desc: 'Ultra-minimal hover handles on corners and edges: add rows, split columns, drag-and-drop reorder, and drag-resize across 1–12 columns in real time with native Ctrl+Z undo.',
      feat2_title: 'Universal Bootstrap Class Inspector',
      feat2_desc: 'Edit CSS classes on rows, columns, sections, and any inner element with 6 icon tabs, live autocomplete, and automatic replacement of mutually exclusive utility classes.',
      feat3_title: 'Live Bootstrap 5.3 Component Studio',
      feat3_desc: 'Configure Carousels, Tabs/Pills, Accordions, List Groups, Cards, Buttons, Alerts, Tables, Progress Bars, Modals, Offcanvas, Images, Ratio, Dropdowns, Breadcrumbs, and Pagination right inside TinyMCE.',
      feat4_title: '54 Joomla Layouts + Guided Modal',
      feat4_desc: 'Theme-adaptive SVG wireframe thumbnails and jargon-free descriptions covering 30 pure Bootstrap 5.3 HTML presets, saved reusable layouts, and 54 overridable Joomla Layout blocks.',
      cat_heading: 'Full Catalog (30 Presets + 54 Joomla Layouts)',
      cat_lead: 'Filter by type or search to inspect every block and preset included in the package.',
      cat_all: 'All (84)',
      cat_presets: 'Pure Bootstrap (30)',
      cat_layouts: 'Joomla Layouts (54)',
      search_ph: 'Search preset or block...',
      inst_title: 'Quick Install on Joomla 5 / 6',
      inst_step1: 'Download pkg_minimalistablocks-0.0.12.zip from the official GitHub Releases page.',
      inst_step2: 'In Joomla Admin, go to System -> Install -> Extensions and upload the .zip package.',
      inst_step3: 'Open any article in TinyMCE and use the Bootstrap Grid / + Bootstrap bar or the Minimalista Blocks modal button.',
      inst_step4: 'Future releases appear automatically inside Joomla Updater via update.xml.',
      tech_title: 'Clean Architecture & Overrides',
      tech_override: 'Override any of the 54 Joomla Layouts safely inside your active template:',
      tech_update: 'Update server URL (update.xml):',
      type_preset: 'Pure Bootstrap 5.3',
      type_layout: 'Joomla Layout'
    }
  };

  const PRESETS = [
    ['Grid 2 Colunas (6+6)', 'Equal 2-Column Grid (6+6)', 'Divide em 2 metades iguais.', 'Two equal halves side by side.'],
    ['Grid 3 Colunas (4+4+4)', 'Equal 3-Column Grid (4+4+4)', 'Divide em 3 colunas iguais.', 'Three equal columns.'],
    ['Grid 4 Colunas', 'Responsive 4-Column Grid', '4 colunas adaptáveis no celular.', 'Four responsive columns.'],
    ['Grid Assimétrico (8+4)', 'Asymmetric Grid (8+4)', 'Área principal larga + barra lateral.', 'Main area plus sidebar.'],
    ['Stacks (vstack / hstack)', 'Stacks (vstack / hstack)', 'Empilha caixas na vertical ou horizontal.', 'Vertical or horizontal stacks.'],
    ['Ratio 16:9 Responsivo', 'Responsive 16:9 Ratio', 'Vídeos e mapas widescreen sem cortes.', 'Widescreen media container.'],
    ['Hero / Jumbotron', 'Bootstrap Hero', 'Chamada de boas-vindas em destaque.', 'Bold hero introduction box.'],
    ['Acordeão Bootstrap 5', 'Bootstrap 5 Accordion', 'Perguntas que expandem ao clicar.', 'Expandable FAQ panels.'],
    ['Alerta Dismissible', 'Dismissible Alert', 'Caixa de aviso com botão fechar.', 'Notice box with close button.'],
    ['Badges e Pílulas', 'Badges & Pills', 'Etiquetas coloridas de status e contagem.', 'Coloured status and count pills.'],
    ['Navegação Breadcrumb', 'Breadcrumb Navigation', 'Trilha de navegação da página atual.', 'Hierarchical page trail.'],
    ['Grupo de Botões', 'Button Group', 'Vários botões unidos em barra.', 'Grouped action buttons.'],
    ['Grade de Cards (3)', 'Cards Grid (3 Cols)', 'Três cartões da mesma altura.', 'Three equal-height cards.'],
    ['Card Horizontal', 'Horizontal Card', 'Imagem à esquerda e conteúdo à direita.', 'Image left, content right.'],
    ['Card Escuro', 'Dark Highlight Card', 'Cartão escuro de alto contraste.', 'High-contrast dark card.'],
    ['Carrossel Nativo', 'Native Carousel', 'Slides rotativos com setas e indicadores.', 'Interactive image/text slider.'],
    ['Collapse Interativo', 'Interactive Collapse', 'Botão que revela texto oculto.', 'Button toggling hidden box.'],
    ['Menu Dropdown', 'Dropdown Menu', 'Lista suspensa de links e ações.', 'Toggleable action menu.'],
    ['List Group com Badges', 'List Group with Badges', 'Lista organizada com contadores.', 'Structured list with counters.'],
    ['Modal Bootstrap 5', 'Bootstrap 5 Modal', 'Janela pop-up centralizada.', 'Centred overlay dialog.'],
    ['Navbar Responsiva', 'Responsive Navbar', 'Menu superior que vira hambúrguer.', 'Responsive header navigation.'],
    ['Abas (Nav Tabs)', 'Nav Tabs', 'Guias estilo pasta para conteúdo.', 'Folder-style content tabs.'],
    ['Abas em Pílulas (Pills)', 'Nav Pills', 'Botões arredondados que trocam painéis.', 'Rounded pill switchers.'],
    ['Painel Offcanvas', 'Offcanvas Panel', 'Gaveta lateral deslizante.', 'Slide-over side drawer.'],
    ['Paginação', 'Pagination', 'Botões numerados entre páginas.', 'Numbered page switcher.'],
    ['Placeholders Skeleton', 'Skeleton Placeholders', 'Cartão indicador de carregamento.', 'Loading state skeleton card.'],
    ['Tooltip e Popover', 'Tooltip & Popover', 'Dicas contextuais ao passar/clicar.', 'Hover and click info tips.'],
    ['Barras de Progresso', 'Stacked Progress Bars', 'Percentuais visuais lado a lado.', 'Segmented progress meter.'],
    ['Spinner e Toast', 'Spinner & Toast', 'Indicador de carga + notificação.', 'Loading spinner plus toast.'],
    ['Tabela & Citação', 'Responsive Table & Quote', 'Tabela zebrada + citação com autor.', 'Striped table plus blockquote.']
  ];

  const LAYOUTS = [
    ['slideshow', 'Slideshow Hero', 'Banner grande rotativo no topo.'],
    ['video', 'Vídeo (LGPD)', 'YouTube/Vimeo com consentimento de privacidade.'],
    ['image', 'Imagem Otimizada', 'WebP responsivo com legenda opcional.'],
    ['gallery', 'Galeria de Imagens', 'Grade de fotos com lightbox.'],
    ['carousel', 'Carrossel de Itens', 'Faixa deslizante de conteúdos.'],
    ['logos', 'Logotipos de Parceiros', 'Vitrine de clientes e certificações.'],
    ['marquee', 'Faixa Contínua', 'Letreiro horizontal animado.'],
    ['flickr', 'Galeria Flickr', 'Fotos externas com cache local.'],
    ['facebook', 'Página Facebook (LGPD)', 'Feed do Facebook com proteção de privacidade.'],
    ['heading', 'Título Semântico', 'Título estruturado com linha decorativa.'],
    ['text', 'Texto Rico', 'Parágrafos formatados de leitura.'],
    ['button', 'Botões', 'Botões de ação customizáveis.'],
    ['divider', 'Divisor / Forma SVG', 'Ondas e divisores vetoriais.'],
    ['cta', 'Chamada para Ação', 'Faixa persuasiva com botão claro.'],
    ['features', 'Recursos / Diferenciais', 'Grade com ícones e resumos.'],
    ['cards', 'Cards', 'Cartões visuais versáteis.'],
    ['steps', 'Etapas / Linha do Tempo', 'Passo a passo numerado.'],
    ['tabs', 'Abas de Conteúdo', 'Painéis alternáveis por guia.'],
    ['accordion', 'Acordeão / FAQ', 'Perguntas frequentes expansíveis.'],
    ['modal', 'Janela Modal', 'Conteúdo detalhado em diálogo.'],
    ['offcanvas', 'Painel Lateral', 'Gaveta lateral sob demanda.'],
    ['testimonials', 'Depoimentos', 'Avaliações de clientes com foto.'],
    ['team', 'Equipe', 'Perfis com cargo e redes sociais.'],
    ['pricing', 'Tabela de Preços', 'Comparativo de planos com destaque.'],
    ['counters', 'Contadores', 'Números e conquistas animados.'],
    ['countdown', 'Contagem Regressiva', 'Timer até data de lançamento.'],
    ['progress', 'Barras de Progresso', 'Metas e habilidades em barra.'],
    ['charts', 'Gráfico SVG Acessível', 'Barras, linha, pizza e donut sem JS pesado.'],
    ['table', 'Tabela Responsiva', 'CSV convertido em tabela responsiva.'],
    ['contactdetails', 'Dados de Contato', 'Endereço, telefone e e-mail.'],
    ['hours', 'Horário de Funcionamento', 'Indica se está aberto ou fechado agora.'],
    ['map', 'Mapa Interativo (LGPD)', 'Mapa protegido por consentimento.'],
    ['form', 'Formulário de Contato', 'Envio por e-mail anti-spam sem guardar dados.'],
    ['newsletter', 'Newsletter (Mailchimp)', 'Cadastro criptografado com Sodium.'],
    ['events', 'Lista de Eventos', 'Agenda de datas e horários.'],
    ['articles', 'Artigos Dinâmicos', 'Lista automática de artigos do Joomla.'],
    ['social', 'Links Sociais', 'Botões das redes sociais.'],
    ['bs_grid', 'Bootstrap 5: Grid', 'Grid nativo puro via Joomla Layout.'],
    ['bs_row', 'Bootstrap 5: Linha e Colunas', 'Linha e colunas visuais via Joomla Layout.'],
    ['bs_alert', 'Bootstrap 5: Alerta', 'Alerta nativo puro.'],
    ['bs_cards', 'Bootstrap 5: Cards', 'Grade de cards pura.'],
    ['bs_accordion', 'Bootstrap 5: Acordeão', 'Acordeão nativo puro.'],
    ['bs_tabs', 'Bootstrap 5: Abas', 'Abas/Pills nativas puras.'],
    ['bs_carousel', 'Bootstrap 5: Carrossel', 'Carrossel nativo puro.'],
    ['bs_collapse', 'Bootstrap 5: Collapse', 'Collapse nativo puro.'],
    ['bs_listgroup', 'Bootstrap 5: List Group', 'Lista nativa pura.'],
    ['bs_modal', 'Bootstrap 5: Modal', 'Modal nativa pura.'],
    ['bs_offcanvas', 'Bootstrap 5: Offcanvas', 'Offcanvas nativo puro.'],
    ['bs_toast', 'Bootstrap 5: Toast', 'Toast nativo puro.'],
    ['bs_table', 'Bootstrap 5: Tabela', 'Tabela nativa pura.'],
    ['bs_progress', 'Bootstrap 5: Progresso', 'Barra de progresso pura.'],
    ['bs_breadcrumb', 'Bootstrap 5: Breadcrumb', 'Breadcrumb nativo puro.'],
    ['bs_figure', 'Bootstrap 5: Figura', 'Figura com legenda e citação.'],
    ['bs_raw', 'Bootstrap 5: HTML Livre', 'HTML Bootstrap 5.3 livre.']
  ];

  let currentLang = 'pt';
  let currentFilter = 'all';

  const gridEl = document.getElementById('mbCatalogGrid');
  const searchEl = document.getElementById('mbCatalogSearch');
  const rangeEl = document.getElementById('mbHeroRange');
  const colA = document.getElementById('mbHeroColA');
  const colB = document.getElementById('mbHeroColB');
  const spanEl = document.getElementById('mbHeroSpan');
  const lblA = document.getElementById('mbHeroLabelA');
  const lblB = document.getElementById('mbHeroLabelB');

  function renderCatalog() {
    if (!gridEl) {
      return;
    }
    const dict = STRINGS[currentLang];
    const query = searchEl ? searchEl.value.trim().toLowerCase() : '';
    const items = [];

    if (currentFilter === 'all' || currentFilter === 'preset') {
      PRESETS.forEach(function (p) {
        const title = currentLang === 'pt' ? p[0] : p[1];
        const desc = currentLang === 'pt' ? p[2] : p[3];
        items.push({ kind: 'preset', title: title, desc: desc, code: 'HTML Bootstrap 5.3' });
      });
    }
    if (currentFilter === 'all' || currentFilter === 'layout') {
      LAYOUTS.forEach(function (l) {
        items.push({ kind: 'layout', title: l[1], desc: l[2], code: 'type="' + l[0] + '"' });
      });
    }

    while (gridEl.firstChild) {
      gridEl.removeChild(gridEl.firstChild);
    }

    items.forEach(function (item) {
      const hay = (item.title + ' ' + item.desc + ' ' + item.code).toLowerCase();
      if (query && hay.indexOf(query) === -1) {
        return;
      }

      const col = document.createElement('div');
      col.className = 'col';
      const card = document.createElement('div');
      card.className = 'card h-100';
      const body = document.createElement('div');
      body.className = 'card-body d-flex flex-column';

      const top = document.createElement('div');
      top.className = 'd-flex justify-content-between align-items-center mb-2';
      const badge = document.createElement('span');
      badge.className = 'badge rounded-pill mb-cat-badge ' + (item.kind === 'preset' ? 'text-bg-primary' : 'text-bg-secondary');
      badge.textContent = item.kind === 'preset' ? dict.type_preset : dict.type_layout;
      const code = document.createElement('span');
      code.className = 'small font-monospace text-body-secondary';
      code.textContent = item.code;
      top.appendChild(badge);
      top.appendChild(code);

      const h3 = document.createElement('h3');
      h3.className = 'h6 fw-bold mb-1';
      h3.textContent = item.title;

      const p = document.createElement('p');
      p.className = 'small text-body-secondary mb-0';
      p.textContent = item.desc;

      body.appendChild(top);
      body.appendChild(h3);
      body.appendChild(p);
      card.appendChild(body);
      col.appendChild(card);
      gridEl.appendChild(col);
    });
  }

  function applyLanguage(lang) {
    currentLang = lang === 'en' ? 'en' : 'pt';
    const dict = STRINGS[currentLang];
    document.documentElement.setAttribute('lang', currentLang === 'pt' ? 'pt-BR' : 'en-GB');
    document.querySelectorAll('[data-i18n]').forEach(function (el) {
      const key = el.getAttribute('data-i18n');
      if (dict[key]) {
        el.textContent = dict[key];
      }
    });
    if (searchEl) {
      searchEl.placeholder = dict.search_ph;
    }
    document.querySelectorAll('[data-lang-btn]').forEach(function (b) {
      b.classList.toggle('active', b.getAttribute('data-lang-btn') === currentLang);
    });
    renderCatalog();
  }

  document.querySelectorAll('[data-lang-btn]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      applyLanguage(btn.getAttribute('data-lang-btn'));
    });
  });

  document.querySelectorAll('[data-cat-filter]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      currentFilter = btn.getAttribute('data-cat-filter') || 'all';
      document.querySelectorAll('[data-cat-filter]').forEach(function (b) {
        b.classList.toggle('active', b === btn);
      });
      renderCatalog();
    });
  });

  if (searchEl) {
    searchEl.addEventListener('input', renderCatalog);
  }

  const themeBtn = document.getElementById('mbThemeToggle');
  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      const cur = document.documentElement.getAttribute('data-bs-theme') || 'dark';
      document.documentElement.setAttribute('data-bs-theme', cur === 'dark' ? 'light' : 'dark');
    });
  }

  if (rangeEl && colA && colB && spanEl && lblA && lblB) {
    rangeEl.addEventListener('input', function () {
      const a = parseInt(rangeEl.value, 10) || 7;
      const b = 12 - a;
      colA.className = 'col-' + a;
      colB.className = 'col-' + b;
      spanEl.textContent = String(a);
      lblA.textContent = 'col-md-' + a;
      lblB.textContent = 'col-md-' + b;
    });
  }

  applyLanguage('pt');
}());
