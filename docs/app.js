(function () {
  'use strict';

  const STRINGS = {
    pt: {
      nav_features: 'Recursos',
      nav_starters: 'Layouts (20)',
      nav_catalog: 'Blocos (84)',
      nav_install: 'Instalação',
      nav_download: 'Baixar v0.0.13',
      hero_title: 'Construa páginas Bootstrap 5.3 direto no editor do Joomla, sem peso extra.',
      hero_subtitle: 'Edite linhas, colunas, carrosséis, abas e botões visualmente dentro do TinyMCE, comece com 20 layouts prontos compartilháveis em JSON com miniatura e acesse 84 blocos e presets puros — sem page builders pesados.',
      hero_cta_download: 'Baixar Pacote (.zip)',
      hero_cta_github: 'Ver no GitHub',
      sim_header: 'Simulação real do editor TinyMCE',
      sim_tab_grid: 'Grid Visual',
      sim_tab_inspector: 'Inspetor CSS',
      sim_tab_components: 'Abas / Slides',
      sim_grid_hint: 'Arraste a divisória vertical entre as colunas ou clique nos atalhos acima:',
      sim_col_left: 'Área Principal',
      sim_col_left_txt: 'Conteúdo editável direto no TinyMCE.',
      sim_col_right: 'Chamada Lateral',
      sim_sample_btn: 'Saiba mais',
      sim_insp_hint: 'Clique nas classes para ver a substituição inteligente (sem classes conflitantes):',
      sim_comp_hint: 'Alterne estilos e itens de componentes Bootstrap 5.3 ao vivo dentro do editor:',
      feat_heading: 'Tudo o que você precisa no Joomla nativo',
      feat_lead: 'Compatível com Minimalista, Cassiopeia e qualquer template Bootstrap 5.3.',
      feat1_title: 'Grid Visual Inline no TinyMCE',
      feat1_desc: 'Alças discretas ao passar o mouse: crie linhas, divida colunas, reordene com arrastar e soltar e redimensione de 1 a 12 colunas em tempo real com Ctrl+Z nativo.',
      feat2_title: 'Inspetor de Classes & Estúdio de Componentes',
      feat2_desc: 'Edite classes Bootstrap sem conflitos e configure ao vivo Carrosséis, Abas/Pills, Acordeões, List Groups, Cards, Botões, Alertas, Tabelas, Modais e Offcanvas.',
      feat3_title: '20 Layouts Prontos + Exportação em JSON',
      feat3_desc: 'Inclui 10 seções modulares e 10 páginas completas prontas para personalizar, com miniatura visual personalizada e exportador/importador em JSON para compartilhar entre sites.',
      feat4_title: '84 Recursos com Miniaturas para Leigos',
      feat4_desc: 'Modal visual com miniaturas SVG e descrições claras reunindo 30 presets Bootstrap 5.3 puros e 54 blocos dinâmicos (mapas e vídeos LGPD, galerias, preços, gráficos e formulários).',
      start_heading: '20 Layouts Prontos (10 Seções + 10 Páginas Completas)',
      start_lead: 'Já instalados com o componente — personalize no editor, adicione miniatura e exporte em JSON.',
      start_all: 'Todos (20)',
      start_sec: 'Seções (10)',
      start_page: 'Páginas Completas (10)',
      type_section: 'Seção Modular',
      type_page: 'Página Completa',
      cat_heading: 'Catálogo Completo (30 Presets + 54 Blocos)',
      cat_lead: 'Filtre por tipo ou pesquise para explorar cada componente e bloco incluído no pacote.',
      cat_all: 'Todos (84)',
      cat_presets: 'Bootstrap Puro (30)',
      cat_blocks: 'Blocos de Conteúdo (54)',
      search_ph: 'Buscar preset ou bloco...',
      inst_title: 'Instalação Rápida no Joomla 5 / 6',
      inst_step1: 'Baixe o arquivo pkg_minimalistablocks-0.0.13.zip na página oficial de Releases no GitHub.',
      inst_step2: 'No painel do Joomla, acesse Sistema -> Instalar -> Extensões e envie o pacote .zip.',
      inst_step3: 'Abra qualquer artigo no TinyMCE ou acesse Componentes -> Minimalista Blocks -> Layouts Reutilizáveis.',
      inst_step4: 'Atualizações futuras aparecem automaticamente no Joomla Updater via update.xml.',
      tech_title: 'Arquitetura Limpa & Personalização',
      tech_override: 'Personalize a renderização de qualquer bloco no seu próprio template (Template Override):',
      tech_update: 'URL do servidor de atualização (update.xml):',
      type_preset: 'Bootstrap 5.3 Puro',
      type_block: 'Bloco de Conteúdo'
    },
    en: {
      nav_features: 'Features',
      nav_starters: 'Layouts (20)',
      nav_catalog: 'Blocks (84)',
      nav_install: 'Install',
      nav_download: 'Download v0.0.13',
      hero_title: 'Build Bootstrap 5.3 pages straight inside the Joomla editor, with zero bloat.',
      hero_subtitle: 'Visually edit Bootstrap 5.3 rows, columns, carousels, tabs, and buttons inside TinyMCE, start with 20 ready-to-use JSON-shareable layouts with thumbnails, and browse 84 pure presets and blocks.',
      hero_cta_download: 'Download Package (.zip)',
      hero_cta_github: 'View on GitHub',
      sim_header: 'Live TinyMCE visual editor simulation',
      sim_tab_grid: 'Visual Grid',
      sim_tab_inspector: 'Class Inspector',
      sim_tab_components: 'Tabs / Slides',
      sim_grid_hint: 'Drag the vertical divider between columns or click a preset above:',
      sim_col_left: 'Main Area',
      sim_col_left_txt: 'Directly editable inside TinyMCE.',
      sim_col_right: 'Sidebar Callout',
      sim_sample_btn: 'Learn more',
      sim_insp_hint: 'Click utility classes to preview smart replacement without conflicting classes:',
      sim_comp_hint: 'Switch Bootstrap 5.3 component items and styles live inside the editor:',
      feat_heading: 'Everything you need inside native Joomla',
      feat_lead: 'Works seamlessly with Minimalista, Cassiopeia, and any Bootstrap 5.3 template.',
      feat1_title: 'Inline Visual TinyMCE Grid',
      feat1_desc: 'Subtle hover handles: add rows, split columns, drag-and-drop reorder, and drag-resize across 1–12 columns in real time with native Ctrl+Z undo.',
      feat2_title: 'Class Inspector & Component Studio',
      feat2_desc: 'Apply conflict-free Bootstrap utility classes and configure Carousels, Tabs/Pills, Accordions, List Groups, Cards, Buttons, Alerts, Tables, Modals, and Offcanvas live.',
      feat3_title: '20 Ready Layouts + Shareable JSON Export',
      feat3_desc: 'Includes 10 modular sections and 10 complete pages out of the box, custom visual thumbnails, and single/batch JSON export & import to share designs across sites.',
      feat4_title: '84 Guided Resources with Thumbnails',
      feat4_desc: 'Clear SVG wireframe thumbnails and plain-language descriptions across 30 pure Bootstrap 5.3 HTML presets and 54 content blocks (GDPR maps/videos, galleries, pricing, forms, charts).',
      start_heading: '20 Starter Layouts (10 Sections + 10 Full Pages)',
      start_lead: 'Installed with the component — customize in the editor, attach a thumbnail, and export as JSON.',
      start_all: 'All (20)',
      start_sec: 'Sections (10)',
      start_page: 'Full Pages (10)',
      type_section: 'Modular Section',
      type_page: 'Full Page',
      cat_heading: 'Full Catalog (30 Presets + 54 Blocks)',
      cat_lead: 'Filter by kind or search to explore every Bootstrap preset and content block included.',
      cat_all: 'All (84)',
      cat_presets: 'Pure Bootstrap (30)',
      cat_blocks: 'Content Blocks (54)',
      search_ph: 'Search preset or block...',
      inst_title: 'Quick Install on Joomla 5 / 6',
      inst_step1: 'Download pkg_minimalistablocks-0.0.13.zip from the official GitHub Releases page.',
      inst_step2: 'In Joomla Admin, go to System -> Install -> Extensions and upload the .zip package.',
      inst_step3: 'Open any article in TinyMCE or go to Components -> Minimalista Blocks -> Reusable Layouts.',
      inst_step4: 'Future releases appear automatically inside Joomla Updater via update.xml.',
      tech_title: 'Clean Architecture & Overrides',
      tech_override: 'Customize any block HTML markup cleanly in your active template (Template Override):',
      tech_update: 'Update server URL (update.xml):',
      type_preset: 'Pure Bootstrap 5.3',
      type_block: 'Content Block'
    }
  };

  const STARTERS = [
    ['section', 'Hero Split com Imagem', 'Hero Split with Image', 'Abertura em 2 colunas com chamada e botões.', '2-column opening banner with CTA buttons.'],
    ['section', 'Grade de 3 Diferenciais', '3-Column Feature Grid', 'Três cards com ícones e resumos objetivos.', 'Three equal cards with icons and highlights.'],
    ['section', 'Tabela de Planos e Preços', '3-Tier Pricing Table', 'Comparativo em 3 níveis com plano destaque.', 'Three pricing plans with highlighted tier.'],
    ['section', 'Depoimentos de Clientes', 'Client Testimonials', 'Avaliações com estrelas e cargos em 3 cards.', 'Social-proof quote cards with star ratings.'],
    ['section', 'Perguntas Frequentes (FAQ)', 'FAQ Accordion', 'Acordeão expansível Bootstrap 5.3 nativo.', 'Expandable Bootstrap 5.3 question panels.'],
    ['section', 'Faixa de Indicadores (KPIs)', 'KPI & Numbers Strip', 'Números de impacto e métricas da empresa.', 'Four bold metric highlights side by side.'],
    ['section', 'Equipe e Liderança', 'Team & Leadership (4 Cols)', 'Perfis da equipe em 4 colunas responsivas.', 'Four-column team profile showcase.'],
    ['section', 'Banner de Chamada (CTA)', 'Call-to-Action Banner', 'Faixa de conversão com botões contrastantes.', 'Conversion banner with clear action buttons.'],
    ['section', 'Processo em 4 Etapas', '4-Step Process', 'Etapas numeradas do diagnóstico à entrega.', 'Numbered step-by-step workflow cards.'],
    ['section', 'Contato & Formulário', 'Contact Details Split', 'Canais de atendimento ao lado do formulário.', 'Contact details paired with inquiry card.'],
    ['page', 'Corporativa / Empresa', 'Corporate & Business', 'Hero, KPIs, serviços, depoimentos e CTA.', 'Hero, KPIs, features, quotes, and CTA.'],
    ['page', 'Landing Page Produto / SaaS', 'Product & SaaS Landing', 'Conversão completa com planos e FAQ.', 'Product pitch with workflow, pricing, FAQ.'],
    ['page', 'Institucional / Sobre Nós', 'Institutional & About', 'Missão, visão, valores, equipe e contato.', 'Mission, vision, values, team, and contact.'],
    ['page', 'Agência & Portfólio', 'Creative Agency & Portfolio', 'Cases em destaque, processo e depoimentos.', 'Featured projects, workflow, and reviews.'],
    ['page', 'Evento / Conferência', 'Event & Conference', 'Programação por dia, palestrantes e ingressos.', 'Schedule, speakers, ticket tiers, FAQ.'],
    ['page', 'Restaurante & Cardápio', 'Restaurant & Menu', 'Apresentação, cardápio em duas colunas e reserva.', 'Dining story, two-column menu, booking CTA.'],
    ['page', 'Clínica & Saúde', 'Medical Clinic & Health', 'Horários, especialidades, corpo clínico e contato.', 'Hours, medical specialties, doctors, CTA.'],
    ['page', 'Curso Online / Educação', 'Online Course & Education', 'Grade curricular em acordeão, planos e alunos.', 'Curriculum modules accordion, pricing, CTA.'],
    ['page', 'Imobiliária / Empreendimento', 'Real Estate & Property', 'Tipologias em destaque, números e corretor.', 'Unit floorplans, KPIs, and broker contact.'],
    ['page', 'Portal Editorial / Blog', 'Editorial Hub & Portal', 'Matéria principal, editorias laterais e newsletter.', 'Lead story, category sidebar, newsletter.']
  ];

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

  const BLOCKS = [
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
    ['bs_grid', 'Bootstrap 5: Grid', 'Grid responsivo configurável.'],
    ['bs_row', 'Bootstrap 5: Linha e Colunas', 'Linha e colunas visuais de 1 a 12.'],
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

  const PILL_DEMOS = {
    pt: [
      ['Carrossel Nativo Bootstrap 5.3', 'Adicione ou remova slides, edite legendas e ative transição automática direto no editor.'],
      ['Abas e Pílulas (Nav Tabs / Pills)', 'Alterne entre Nav Tabs e Nav Pills, adicione guias e edite painéis em tempo real.'],
      ['Acordeões, List Groups e Cards', 'Controle estado aberto/fechado, badges coloridos, cabeçalhos e rodapés com um clique.']
    ],
    en: [
      ['Native Bootstrap 5.3 Carousel', 'Add or remove slides, edit captions, and toggle autoplay right inside TinyMCE.'],
      ['Nav Tabs & Nav Pills', 'Switch between Tabs and Pills, manage tab panes, and rename labels live.'],
      ['Accordions, List Groups & Cards', 'Toggle open items, update badges, and configure card footers with zero HTML typing.']
    ]
  };

  let currentLang = 'pt';
  let currentFilter = 'all';
  let currentStarterFilter = 'all';

  const gridEl = document.getElementById('mbCatalogGrid');
  const starterGridEl = document.getElementById('mbStarterGrid');
  const searchEl = document.getElementById('mbCatalogSearch');

  function renderStarters() {
    if (!starterGridEl) {
      return;
    }
    const dict = STRINGS[currentLang];
    while (starterGridEl.firstChild) {
      starterGridEl.removeChild(starterGridEl.firstChild);
    }

    STARTERS.forEach(function (st) {
      const kind = st[0];
      if (currentStarterFilter !== 'all' && kind !== currentStarterFilter) {
        return;
      }
      const title = currentLang === 'pt' ? st[1] : st[2];
      const desc = currentLang === 'pt' ? st[3] : st[4];

      const col = document.createElement('div');
      col.className = 'col';
      const card = document.createElement('div');
      card.className = 'card h-100';
      const body = document.createElement('div');
      body.className = 'card-body d-flex flex-column';

      const badge = document.createElement('span');
      badge.className = 'badge rounded-pill mb-cat-badge align-self-start mb-2 ' + (kind === 'page' ? 'text-bg-primary' : 'text-bg-secondary');
      badge.textContent = kind === 'page' ? dict.type_page : dict.type_section;

      const h3 = document.createElement('h3');
      h3.className = 'h6 fw-bold mb-1';
      h3.textContent = title;

      const p = document.createElement('p');
      p.className = 'small text-body-secondary mb-0';
      p.textContent = desc;

      body.appendChild(badge);
      body.appendChild(h3);
      body.appendChild(p);
      card.appendChild(body);
      col.appendChild(card);
      starterGridEl.appendChild(col);
    });
  }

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
    if (currentFilter === 'all' || currentFilter === 'block') {
      BLOCKS.forEach(function (b) {
        items.push({ kind: 'block', title: b[1], desc: b[2], code: 'type="' + b[0] + '"' });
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
      badge.textContent = item.kind === 'preset' ? dict.type_preset : dict.type_block;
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
    renderStarters();
    renderCatalog();
    updatePillDemo(activePillIdx);
  }

  // Interactive TinyMCE Visual Grid Simulator (border drag resize)
  const simRow = document.getElementById('mbSimRow');
  const simSplitter = document.getElementById('mbSimSplitter');
  const simChipA = document.getElementById('mbSimChipA');
  const simChipB = document.getElementById('mbSimChipB');
  const simExtraC = document.getElementById('mbSimColC');

  function setSimSplit(a, b, extra) {
    if (!simRow || !simChipA || !simChipB) {
      return;
    }
    simRow.style.setProperty('--col-a', a + 'fr');
    simRow.style.setProperty('--col-b', b + 'fr');
    simChipA.textContent = 'col-md-' + a;
    simChipB.textContent = 'col-md-' + b;
    if (simExtraC) {
      simExtraC.hidden = !extra;
    }
  }

  if (simSplitter && simRow) {
    let dragging = false;
    simSplitter.addEventListener('pointerdown', function (e) {
      e.preventDefault();
      dragging = true;
      simSplitter.setPointerCapture(e.pointerId);
    });
    window.addEventListener('pointermove', function (e) {
      if (!dragging) {
        return;
      }
      const rect = simRow.getBoundingClientRect();
      if (rect.width <= 0) {
        return;
      }
      const ratio = Math.max(0.18, Math.min(0.82, (e.clientX - rect.left) / rect.width));
      const a = Math.max(2, Math.min(10, Math.round(ratio * 12)));
      setSimSplit(a, 12 - a, false);
    });
    window.addEventListener('pointerup', function () {
      dragging = false;
    });
  }

  document.querySelectorAll('[data-sim-preset]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const parts = (btn.getAttribute('data-sim-preset') || '6,6').split(',').map(Number);
      setSimSplit(parts[0] || 6, parts[1] || 6, parts.length > 2);
      switchSimTab('grid');
    });
  });

  function switchSimTab(name) {
    document.querySelectorAll('[data-sim-tab]').forEach(function (b) {
      b.classList.toggle('active', b.getAttribute('data-sim-tab') === name);
    });
    document.querySelectorAll('[data-sim-pane]').forEach(function (p) {
      p.hidden = p.getAttribute('data-sim-pane') !== name;
    });
  }

  document.querySelectorAll('[data-sim-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      switchSimTab(btn.getAttribute('data-sim-tab'));
    });
  });

  // Inspector Simulator with mutual exclusion groups
  const inspState = { variant: 'btn-primary', radius: '', size: '' };
  const inspPreview = document.getElementById('mbSimInspPreview');
  const inspOut = document.getElementById('mbSimClassOutput');
  const targetBtn = document.getElementById('mbSimTargetBtn');

  function updateInspPreview() {
    const classes = ['btn', inspState.variant, inspState.radius, inspState.size].filter(Boolean).join(' ');
    if (inspPreview) {
      inspPreview.className = classes;
    }
    if (targetBtn) {
      targetBtn.className = classes + (inspState.size ? '' : ' btn-sm');
    }
    if (inspOut) {
      inspOut.textContent = classes;
    }
    document.querySelectorAll('[data-mb-sim-chip]').forEach(function (chip) {
      const grp = chip.getAttribute('data-mb-sim-group');
      const val = chip.getAttribute('data-mb-sim-chip');
      chip.classList.toggle('active', inspState[grp] === val);
    });
  }

  document.querySelectorAll('[data-mb-sim-chip]').forEach(function (chip) {
    chip.addEventListener('click', function () {
      const grp = chip.getAttribute('data-mb-sim-group');
      const val = chip.getAttribute('data-mb-sim-chip');
      if (grp === 'variant') {
        inspState[grp] = val;
      } else {
        inspState[grp] = inspState[grp] === val ? '' : val;
      }
      updateInspPreview();
    });
  });

  // Pill/Carousel Component Simulator
  let activePillIdx = 0;
  function updatePillDemo(idx) {
    activePillIdx = idx;
    const list = PILL_DEMOS[currentLang];
    const titleEl = document.getElementById('mbSimPillTitle');
    const descEl = document.getElementById('mbSimPillDesc');
    if (titleEl && descEl && list[idx]) {
      titleEl.textContent = list[idx][0];
      descEl.textContent = list[idx][1];
    }
    document.querySelectorAll('[data-sim-pill]').forEach(function (p) {
      p.classList.toggle('active', Number(p.getAttribute('data-sim-pill')) === idx);
    });
  }

  document.querySelectorAll('[data-sim-pill]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      updatePillDemo(Number(btn.getAttribute('data-sim-pill')) || 0);
    });
  });

  document.querySelectorAll('[data-lang-btn]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      applyLanguage(btn.getAttribute('data-lang-btn'));
    });
  });

  document.querySelectorAll('[data-starter-filter]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      currentStarterFilter = btn.getAttribute('data-starter-filter') || 'all';
      document.querySelectorAll('[data-starter-filter]').forEach(function (b) {
        b.classList.toggle('active', b === btn);
      });
      renderStarters();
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

  applyLanguage('pt');
}());
