<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

\defined('_JEXEC') or die;

/**
 * Provides and idempotently installs 20 starter Bootstrap 5.3 layouts
 * (10 modular sections + 10 complete page templates).
 */
final class StarterLayoutsHelper
{
    private const LEGACY_FORM_MARKERS = [
        'mailto:contato@empresa.com.br',
        'href="#newsletter"',
        'Você pode substituir este bloco pelo shortcode',
    ];

    /**
     * Install any missing starter layouts into #__mblocks_layouts and upgrade
     * unchanged legacy fake-form starter layouts (idempotent by alias).
     */
    public static function installDefaults(DatabaseInterface $db): int
    {
        try {
            $app  = Factory::getApplication();
            $lang = $app->getLanguage();
            $lang->load('lib_minimalistablocks', JPATH_SITE);
        } catch (\Throwable) {
            // Ignore in early bootstrap if language service is unavailable.
        }

        $rows = $db->setQuery(
            $db->getQuery(true)
                ->select([
                    $db->quoteName('id'),
                    $db->quoteName('alias'),
                    $db->quoteName('html_code'),
                ])
                ->from($db->quoteName('#__mblocks_layouts'))
        )->loadObjectList() ?: [];

        $existingByAlias = [];
        foreach ($rows as $row) {
            $existingByAlias[(string) $row->alias] = $row;
        }

        $catId    = self::resolveDefaultCategoryId($db);
        $now      = Factory::getDate()->toSql();
        $affected = 0;

        foreach (self::getDefinitions() as $def) {
            $alias = $def['alias'];
            $html  = $def['html'];

            if (isset($existingByAlias[$alias])) {
                $existingRow  = $existingByAlias[$alias];
                $existingHtml = (string) ($existingRow->html_code ?? '');
                if (self::containsLegacyFormMarkup($existingHtml) && $existingHtml !== $html) {
                    $rowId = (int) $existingRow->id;
                    $upd   = $db->getQuery(true)
                        ->update($db->quoteName('#__mblocks_layouts'))
                        ->set($db->quoteName('html_code') . ' = :html')
                        ->set($db->quoteName('modified') . ' = :modified')
                        ->where($db->quoteName('id') . ' = :id')
                        ->bind(':html', $html, ParameterType::STRING)
                        ->bind(':modified', $now, ParameterType::STRING)
                        ->bind(':id', $rowId, ParameterType::INTEGER);
                    $db->setQuery($upd)->execute();
                    $affected++;
                }

                continue;
            }

            $title = Text::_($def['titleKey']);
            if ($title === $def['titleKey']) {
                $title = $def['fallbackTitle'];
            }

            $desc = Text::_($def['descKey']);
            if ($desc === $def['descKey']) {
                $desc = $def['fallbackDesc'];
            }

            $category = $def['category'];
            $mode     = 'bootstrap';
            $emptyArr = '[]';
            $thumb    = '';
            $pub      = 1;

            $query = $db->getQuery(true)
                ->insert($db->quoteName('#__mblocks_layouts'))
                ->columns([
                    $db->quoteName('title'),
                    $db->quoteName('alias'),
                    $db->quoteName('description'),
                    $db->quoteName('thumbnail'),
                    $db->quoteName('catid'),
                    $db->quoteName('category'),
                    $db->quoteName('mode'),
                    $db->quoteName('blocks_json'),
                    $db->quoteName('html_code'),
                    $db->quoteName('published'),
                    $db->quoteName('created'),
                    $db->quoteName('modified'),
                ])
                ->values(':title, :alias, :desc, :thumb, :catid, :cat, :mode, :bjson, :html, :pub, :created, :modified')
                ->bind(':title', $title, ParameterType::STRING)
                ->bind(':alias', $alias, ParameterType::STRING)
                ->bind(':desc', $desc, ParameterType::STRING)
                ->bind(':thumb', $thumb, ParameterType::STRING)
                ->bind(':catid', $catId, ParameterType::INTEGER)
                ->bind(':cat', $category, ParameterType::STRING)
                ->bind(':mode', $mode, ParameterType::STRING)
                ->bind(':bjson', $emptyArr, ParameterType::STRING)
                ->bind(':html', $html, ParameterType::STRING)
                ->bind(':pub', $pub, ParameterType::INTEGER)
                ->bind(':created', $now, ParameterType::STRING)
                ->bind(':modified', $now, ParameterType::STRING);

            $db->setQuery($query)->execute();
            $affected++;
        }

        return $affected;
    }

    private static function containsLegacyFormMarkup(string $html): bool
    {
        foreach (self::LEGACY_FORM_MARKERS as $marker) {
            if (str_contains($html, $marker)) {
                return true;
            }
        }

        return false;
    }

    public static function resolveDefaultCategoryId(DatabaseInterface $db): int
    {
        try {
            $ext = 'com_minimalistablocks';
            $id  = $db->setQuery(
                $db->getQuery(true)
                    ->select($db->quoteName('id'))
                    ->from($db->quoteName('#__categories'))
                    ->where($db->quoteName('extension') . ' = :ext')
                    ->where($db->quoteName('published') . ' = 1')
                    ->bind(':ext', $ext, ParameterType::STRING)
                    ->order($db->quoteName('id') . ' ASC')
                    ->setLimit(1)
            )->loadResult();

            return (int) ($id ?: 0);
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * @return array<int, array{alias:string, category:string, titleKey:string, fallbackTitle:string, descKey:string, fallbackDesc:string, html:string}>
     */
    public static function getDefinitions(): array
    {
        return [
            // === 10 MODULAR SECTION LAYOUTS ===
            [
                'alias'         => 'starter-sec-hero-split',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_HERO_TITLE',
                'fallbackTitle' => 'Section: Hero Split with Image & CTAs',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_HERO_DESC',
                'fallbackDesc'  => 'Modular opening section with headline, summary text, dual action buttons, and visual media space.',
                'html'          => self::secHeroSplit(),
            ],
            [
                'alias'         => 'starter-sec-features-3col',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_FEATURES_TITLE',
                'fallbackTitle' => 'Section: 3-Column Feature Grid',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_FEATURES_DESC',
                'fallbackDesc'  => 'Three equal Bootstrap cards highlighting core benefits with clean icons and short copy.',
                'html'          => self::secFeatures3Col(),
            ],
            [
                'alias'         => 'starter-sec-pricing-3tier',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_PRICING_TITLE',
                'fallbackTitle' => 'Section: 3-Tier Pricing Table',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_PRICING_DESC',
                'fallbackDesc'  => 'Compare Starter, Pro (highlighted), and Enterprise plans with clear price cards and buttons.',
                'html'          => self::secPricing3Tier(),
            ],
            [
                'alias'         => 'starter-sec-testimonials',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_TESTIMONIALS_TITLE',
                'fallbackTitle' => 'Section: Client Testimonials',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_TESTIMONIALS_DESC',
                'fallbackDesc'  => 'Three social-proof quote cards with star ratings, customer names, and roles.',
                'html'          => self::secTestimonials(),
            ],
            [
                'alias'         => 'starter-sec-faq-accordion',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_FAQ_TITLE',
                'fallbackTitle' => 'Section: FAQ Accordion',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_FAQ_DESC',
                'fallbackDesc'  => 'Expandable Bootstrap 5.3 accordion ready for common customer questions and answers.',
                'html'          => self::secFaqAccordion(),
            ],
            [
                'alias'         => 'starter-sec-stats-kpi',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_STATS_TITLE',
                'fallbackTitle' => 'Section: KPI & Numbers Strip',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_STATS_DESC',
                'fallbackDesc'  => 'Four bold metric cards showing clients, uptime, satisfaction, and experience.',
                'html'          => self::secStatsKpi(),
            ],
            [
                'alias'         => 'starter-sec-team-4col',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_TEAM_TITLE',
                'fallbackTitle' => 'Section: Team & Leadership (4 Cols)',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_TEAM_DESC',
                'fallbackDesc'  => 'Four-column team profile cards with avatar placeholders, roles, and brief bios.',
                'html'          => self::secTeam4Col(),
            ],
            [
                'alias'         => 'starter-sec-cta-banner',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_CTA_TITLE',
                'fallbackTitle' => 'Section: Call-to-Action Banner',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_CTA_DESC',
                'fallbackDesc'  => 'High-contrast conversion banner inviting visitors to start a project or request a quote.',
                'html'          => self::secCtaBanner(),
            ],
            [
                'alias'         => 'starter-sec-timeline-steps',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_STEPS_TITLE',
                'fallbackTitle' => 'Section: 4-Step Process',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_STEPS_DESC',
                'fallbackDesc'  => 'Numbered workflow cards showing how your service goes from discovery to launch.',
                'html'          => self::secTimelineSteps(),
            ],
            [
                'alias'         => 'starter-sec-contact-split',
                'category'      => 'sections',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_SEC_CONTACT_TITLE',
                'fallbackTitle' => 'Section: Contact Details & Inquiry Box',
                'descKey'       => 'LIB_MBLOCKS_STARTER_SEC_CONTACT_DESC',
                'fallbackDesc'  => 'Split contact section combining address, phone, email, and an actionable inquiry card.',
                'html'          => self::secContactSplit(),
            ],

            // === 10 FULL-PAGE TEMPLATES ===
            [
                'alias'         => 'starter-page-corporate',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_CORPORATE_TITLE',
                'fallbackTitle' => 'Full Page: Corporate & Business',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_CORPORATE_DESC',
                'fallbackDesc'  => 'Complete corporate homepage with hero, services overview, company numbers, testimonials, and contact CTA.',
                'html'          => self::pageCorporate(),
            ],
            [
                'alias'         => 'starter-page-saas-landing',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_SAAS_TITLE',
                'fallbackTitle' => 'Full Page: Product & SaaS Landing',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_SAAS_DESC',
                'fallbackDesc'  => 'Conversion-focused product landing page with hero, 3-step workflow, pricing plans, and FAQ accordion.',
                'html'          => self::pageSaasLanding(),
            ],
            [
                'alias'         => 'starter-page-institutional',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_INSTITUTIONAL_TITLE',
                'fallbackTitle' => 'Full Page: Institutional & About Us',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_INSTITUTIONAL_DESC',
                'fallbackDesc'  => 'Complete company profile page featuring history, mission/vision/values, leadership team, and contact info.',
                'html'          => self::pageInstitutional(),
            ],
            [
                'alias'         => 'starter-page-agency-portfolio',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_AGENCY_TITLE',
                'fallbackTitle' => 'Full Page: Creative Agency & Portfolio',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_AGENCY_DESC',
                'fallbackDesc'  => 'Studio showcase with headline, featured case studies grid, capabilities, client quotes, and inquiry banner.',
                'html'          => self::pageAgencyPortfolio(),
            ],
            [
                'alias'         => 'starter-page-event-conference',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_EVENT_TITLE',
                'fallbackTitle' => 'Full Page: Event & Conference',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_EVENT_DESC',
                'fallbackDesc'  => 'Conference landing page with date/venue hero, tabbed schedule, keynote speakers, and ticket passes.',
                'html'          => self::pageEventConference(),
            ],
            [
                'alias'         => 'starter-page-restaurant',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_RESTAURANT_TITLE',
                'fallbackTitle' => 'Full Page: Restaurant & Menu',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_RESTAURANT_DESC',
                'fallbackDesc'  => 'Dining website with chef introduction, interactive tabbed menu categories, opening hours, and reservation CTA.',
                'html'          => self::pageRestaurant(),
            ],
            [
                'alias'         => 'starter-page-clinic-health',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_CLINIC_TITLE',
                'fallbackTitle' => 'Full Page: Medical Clinic & Health',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_CLINIC_DESC',
                'fallbackDesc'  => 'Healthcare template with trustworthy welcome banner, medical specialties, doctors grid, and appointment CTA.',
                'html'          => self::pageClinicHealth(),
            ],
            [
                'alias'         => 'starter-page-course-education',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_COURSE_TITLE',
                'fallbackTitle' => 'Full Page: Online Course & Education',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_COURSE_DESC',
                'fallbackDesc'  => 'Academy sales page with course value proposition, curriculum accordion modules, instructor bio, and enrollment cards.',
                'html'          => self::pageCourseEducation(),
            ],
            [
                'alias'         => 'starter-page-real-estate',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_REALESTATE_TITLE',
                'fallbackTitle' => 'Full Page: Real Estate & Property',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_REALESTATE_DESC',
                'fallbackDesc'  => 'Property showcase page with featured listings grid, amenities highlights, key specs, and broker contact section.',
                'html'          => self::pageRealEstate(),
            ],
            [
                'alias'         => 'starter-page-blog-portal',
                'category'      => 'pages',
                'titleKey'      => 'LIB_MBLOCKS_STARTER_PAGE_EDITORIAL_TITLE',
                'fallbackTitle' => 'Full Page: Editorial Hub & Portal',
                'descKey'       => 'LIB_MBLOCKS_STARTER_PAGE_EDITORIAL_DESC',
                'fallbackDesc'  => 'Magazine-style layout combining featured editorial story, asymmetric sidebar categories, and newsletter signup box.',
                'html'          => self::pageBlogPortal(),
            ],
        ];
    }

    private static function secHeroSplit(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="badge text-bg-primary mb-3">Bootstrap 5.3</span>
        <h1 class="display-5 fw-bold mb-3">Título principal claro e objetivo para sua oferta</h1>
        <p class="lead text-body-secondary mb-4">Explique em poucas linhas o valor do seu produto ou serviço e guie o visitante para a próxima ação.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="#contato" class="btn btn-primary btn-lg">Começar agora</a>
          <a href="#detalhes" class="btn btn-outline-secondary btn-lg">Saiba mais</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 rounded-3 border bg-body-tertiary d-flex align-items-center justify-content-center">
          <div class="d-flex flex-column align-items-center justify-content-center text-body-secondary p-4 text-center">
            <i class="fa-regular fa-image fa-3x mb-2" aria-hidden="true"></i>
            <span class="small">Substitua esta área pela sua imagem principal</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secFeatures3Col(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Nossos Principais Diferenciais</h2>
      <p class="text-body-secondary mb-0">Três pilares que tornam seu projeto mais rápido, seguro e fácil de gerenciar.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4">
            <div class="text-primary fs-3 mb-3"><i class="fa-solid fa-bolt" aria-hidden="true"></i></div>
            <h3 class="h5 fw-bold">Alta Performance</h3>
            <p class="text-body-secondary mb-0">Código HTML semântico e leve usando apenas classes nativas do Bootstrap 5.3.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4">
            <div class="text-primary fs-3 mb-3"><i class="fa-solid fa-universal-access" aria-hidden="true"></i></div>
            <h3 class="h5 fw-bold">Acessibilidade Real</h3>
            <p class="text-body-secondary mb-0">Estrutura preparada para leitores de tela, teclado e contraste claro em qualquer tema.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4">
            <div class="text-primary fs-3 mb-3"><i class="fa-solid fa-cubes" aria-hidden="true"></i></div>
            <h3 class="h5 fw-bold">100% Editável</h3>
            <p class="text-body-secondary mb-0">Ajuste colunas, cores, textos e botões direto no editor visual sem depender de terceiros.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secPricing3Tier(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Planos Transparentes</h2>
      <p class="text-body-secondary mb-0">Escolha o pacote ideal para o momento do seu negócio.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4 align-items-stretch">
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4 d-flex flex-column">
            <h3 class="h5 fw-bold">Essencial</h3>
            <div class="display-6 fw-bold my-3">R$ 99<span class="fs-6 fw-normal text-body-secondary">/mês</span></div>
            <ul class="list-unstyled text-body-secondary mb-4 d-grid gap-2">
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>1 site Joomla completo</li>
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>Atualizações mensais</li>
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>Suporte por e-mail</li>
            </ul>
            <a href="#contratar" class="btn btn-outline-primary mt-auto">Selecionar plano</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border-primary border-2 shadow-sm">
          <div class="card-body p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h3 class="h5 fw-bold mb-0">Profissional</h3>
              <span class="badge text-bg-primary">Mais escolhido</span>
            </div>
            <div class="display-6 fw-bold my-3">R$ 249<span class="fs-6 fw-normal text-body-secondary">/mês</span></div>
            <ul class="list-unstyled text-body-secondary mb-4 d-grid gap-2">
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>Até 5 sites Joomla</li>
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>Layouts compartilháveis em JSON</li>
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>Suporte prioritário</li>
            </ul>
            <a href="#contratar" class="btn btn-primary mt-auto">Começar agora</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4 d-flex flex-column">
            <h3 class="h5 fw-bold">Corporativo</h3>
            <div class="display-6 fw-bold my-3">Sob consulta</div>
            <ul class="list-unstyled text-body-secondary mb-4 d-grid gap-2">
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>Projetos ilimitados</li>
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>Consultoria dedicada</li>
              <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i>SLA personalizado</li>
            </ul>
            <a href="#contato" class="btn btn-outline-secondary mt-auto">Falar com consultor</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secTestimonials(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">O que dizem nossos clientes</h2>
      <p class="text-body-secondary mb-0">Experiências reais de quem já utiliza nossa solução no dia a dia.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4 d-flex flex-column">
            <div class="text-warning mb-2"><i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i></div>
            <p class="text-body-secondary flex-grow-1">"Conseguimos montar novas páginas em minutos mantendo o site extremamente rápido."</p>
            <div class="pt-3 border-top">
              <div class="fw-bold">Mariana Costa</div>
              <div class="small text-body-secondary">Diretora de Marketing</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4 d-flex flex-column">
            <div class="text-warning mb-2"><i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i></div>
            <p class="text-body-secondary flex-grow-1">"A possibilidade de exportar layouts prontos entre projetos reduziu nosso prazo pela metade."</p>
            <div class="pt-3 border-top">
              <div class="fw-bold">Rafael Mendes</div>
              <div class="small text-body-secondary">Tech Lead Web</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4 d-flex flex-column">
            <div class="text-warning mb-2"><i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i> <i class="fa-solid fa-star" aria-hidden="true"></i></div>
            <p class="text-body-secondary flex-grow-1">"Interface limpa dentro do próprio Joomla, até nossa equipe editorial edita sem medo."</p>
            <div class="pt-3 border-top">
              <div class="fw-bold">Carla Almeida</div>
              <div class="small text-body-secondary">Coordenadora Editorial</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secFaqAccordion(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <h2 class="fw-bold text-center mb-4">Perguntas Frequentes</h2>
        <div class="accordion" id="mbStarterFaq">
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#mbFaq1" aria-expanded="true" aria-controls="mbFaq1">
                Como funciona a edição das seções?
              </button>
            </h3>
            <div id="mbFaq1" class="accordion-collapse collapse show" data-bs-parent="#mbStarterFaq">
              <div class="accordion-body">Você edita todos os textos, botões, links e imagens diretamente no editor visual do Joomla usando Bootstrap 5.3 nativo.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mbFaq2" aria-expanded="false" aria-controls="mbFaq2">
                Posso reutilizar este layout em outras páginas ou sites?
              </button>
            </h3>
            <div id="mbFaq2" class="accordion-collapse collapse" data-bs-parent="#mbStarterFaq">
              <div class="accordion-body">Sim! Você pode inserir via shortcode dinâmico, copiar o HTML para o artigo ou exportar o arquivo JSON com miniatura.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mbFaq3" aria-expanded="false" aria-controls="mbFaq3">
                Funciona nos temas Cassiopeia e Minimalista?
              </button>
            </h3>
            <div id="mbFaq3" class="accordion-collapse collapse" data-bs-parent="#mbStarterFaq">
              <div class="accordion-body">Funciona perfeitamente em qualquer template compatível com Bootstrap 5.3 sem conflitos de CSS ou JavaScript.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secStatsKpi(): string
    {
        return <<<'HTML'
<section class="py-5 bg-body-tertiary rounded-3">
  <div class="container">
    <div class="row row-cols-2 row-cols-md-4 g-4 text-center">
      <div class="col">
        <div class="display-5 fw-bold text-primary">+250</div>
        <div class="small text-body-secondary">Projetos entregues</div>
      </div>
      <div class="col">
        <div class="display-5 fw-bold text-primary">99,9%</div>
        <div class="small text-body-secondary">Disponibilidade média</div>
      </div>
      <div class="col">
        <div class="display-5 fw-bold text-primary">12 anos</div>
        <div class="small text-body-secondary">Experiência em mercado</div>
      </div>
      <div class="col">
        <div class="display-5 fw-bold text-primary">4,9/5</div>
        <div class="small text-body-secondary">Avaliação dos clientes</div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secTeam4Col(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Nossa Equipe</h2>
      <p class="text-body-secondary mb-0">Especialistas dedicados a entregar resultados consistentes.</p>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
      <div class="col">
        <div class="card h-100 text-center border">
          <div class="card-body p-4">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3 p-4"><i class="fa-solid fa-user-tie fa-2x" aria-hidden="true"></i></div>
            <h3 class="h6 fw-bold mb-1">Ana Paula Silva</h3>
            <div class="small text-primary mb-2">Diretora Executiva</div>
            <p class="small text-body-secondary mb-0">Estratégia de negócios e relacionamento com clientes.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 text-center border">
          <div class="card-body p-4">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3 p-4"><i class="fa-solid fa-code fa-2x" aria-hidden="true"></i></div>
            <h3 class="h6 fw-bold mb-1">Lucas Ferreira</h3>
            <div class="small text-primary mb-2">Arquitetura Web</div>
            <p class="small text-body-secondary mb-0">Engenharia de software, segurança e desempenho.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 text-center border">
          <div class="card-body p-4">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3 p-4"><i class="fa-solid fa-pen-nib fa-2x" aria-hidden="true"></i></div>
            <h3 class="h6 fw-bold mb-1">Beatriz Santos</h3>
            <div class="small text-primary mb-2">Design &amp; UX</div>
            <p class="small text-body-secondary mb-0">Interfaces acessíveis e sistemas visuais claros.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 text-center border">
          <div class="card-body p-4">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3 p-4"><i class="fa-solid fa-headset fa-2x" aria-hidden="true"></i></div>
            <h3 class="h6 fw-bold mb-1">Diego Oliveira</h3>
            <div class="small text-primary mb-2">Sucesso do Cliente</div>
            <p class="small text-body-secondary mb-0">Implantação assistida e suporte técnico contínuo.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secCtaBanner(): string
    {
        return <<<'HTML'
<section class="py-4">
  <div class="container">
    <div class="p-5 rounded-3 bg-primary text-white text-center">
      <h2 class="fw-bold mb-3">Pronto para tirar o seu projeto do papel?</h2>
      <p class="lead mb-4 opacity-75">Solicite uma proposta personalizada ou agende uma demonstração gratuita com nossa equipe.</p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="#contato" class="btn btn-light btn-lg fw-semibold">Falar com um especialista</a>
        <a href="#planos" class="btn btn-outline-light btn-lg">Ver planos</a>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secTimelineSteps(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Como Trabalhamos em 4 Etapas</h2>
      <p class="text-body-secondary mb-0">Um fluxo simples do diagnóstico à publicação final.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-4 g-4">
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body">
            <span class="badge text-bg-primary rounded-pill mb-2">Etapa 1</span>
            <h3 class="h6 fw-bold">Diagnóstico</h3>
            <p class="small text-body-secondary mb-0">Entendemos seus objetivos, público-alvo e requisitos essenciais.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body">
            <span class="badge text-bg-primary rounded-pill mb-2">Etapa 2</span>
            <h3 class="h6 fw-bold">Estruturação</h3>
            <p class="small text-body-secondary mb-0">Organizamos seções, arquitetura de informação e protótipo.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body">
            <span class="badge text-bg-primary rounded-pill mb-2">Etapa 3</span>
            <h3 class="h6 fw-bold">Implementação</h3>
            <p class="small text-body-secondary mb-0">Desenvolvimento limpo em Joomla com validação de acessibilidade.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body">
            <span class="badge text-bg-success rounded-pill mb-2">Etapa 4</span>
            <h3 class="h6 fw-bold">Publicação</h3>
            <p class="small text-body-secondary mb-0">Testes finais, treinamento rápido e acompanhamento pós-lançamento.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function secContactSplit(
        string $sectionId = 'contato',
        string $formHeading = 'Envie sua mensagem',
        string $preset = 'contact',
        string $subject = 'Contato pelo site',
        string $submitText = 'Enviar mensagem'
    ): string {
        $safeId      = htmlspecialchars($sectionId, \ENT_QUOTES, 'UTF-8');
        $safeHeading = htmlspecialchars($formHeading, \ENT_QUOTES, 'UTF-8');
        $safePreset  = htmlspecialchars($preset, \ENT_QUOTES, 'UTF-8');
        $safeSubject = htmlspecialchars($subject, \ENT_QUOTES, 'UTF-8');
        $safeSubmit  = htmlspecialchars($submitText, \ENT_QUOTES, 'UTF-8');

        return <<<HTML
<section class="py-5" id="{$safeId}">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="card h-100 border bg-body-tertiary">
          <div class="card-body p-4 d-flex flex-column gap-3">
            <h2 class="h4 fw-bold mb-1">Canais de Atendimento</h2>
            <p class="text-body-secondary mb-2">Fale com nossa equipe pelo canal de sua preferência.</p>
            <div><i class="fa-solid fa-location-dot text-primary me-2" aria-hidden="true"></i>Av. Paulista, 1000 — São Paulo, SP</div>
            <div><i class="fa-solid fa-phone text-primary me-2" aria-hidden="true"></i>+55 (11) 4000-0000</div>
            <div><i class="fa-solid fa-envelope text-primary me-2" aria-hidden="true"></i>contato@empresa.com.br</div>
            <div><i class="fa-regular fa-clock text-primary me-2" aria-hidden="true"></i>Segunda a sexta, das 9h às 18h</div>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="card h-100 border">
          <div class="card-body p-4">
            <h3 class="h5 fw-bold mb-3">{$safeHeading}</h3>
            {mblock type="form" bare="1" preset="{$safePreset}" subject="{$safeSubject}" submit_text="{$safeSubmit}"}{/mblock}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    // === 10 FULL-PAGE LAYOUTS ===

    private static function pageCorporate(): string
    {
        return self::secHeroSplit()
            . "\n" . self::secStatsKpi()
            . "\n" . self::secFeatures3Col()
            . "\n" . self::secTestimonials()
            . "\n" . self::secCtaBanner();
    }

    private static function pageSaasLanding(): string
    {
        return self::secHeroSplit()
            . "\n" . self::secTimelineSteps()
            . "\n" . self::secPricing3Tier()
            . "\n" . self::secFaqAccordion()
            . "\n" . self::secCtaBanner();
    }

    private static function pageInstitutional(): string
    {
        $mission = <<<'HTML'
<section class="py-5 border-top border-bottom">
  <div class="container">
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold text-primary">Missão</h2>
            <p class="text-body-secondary mb-0">Entregar soluções digitais confiáveis que simplifiquem o trabalho dos nossos clientes.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold text-primary">Visão</h2>
            <p class="text-body-secondary mb-0">Ser referência nacional em qualidade técnica, acessibilidade e transparência.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold text-primary">Valores</h2>
            <p class="text-body-secondary mb-0">Ética, respeito aos dados dos usuários, inovação contínua e foco em resultado.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
        return self::secHeroSplit()
            . "\n" . $mission
            . "\n" . self::secStatsKpi()
            . "\n" . self::secTeam4Col()
            . "\n" . self::secContactSplit('contato', 'Envie sua mensagem', 'contact', 'Contato Institucional', 'Enviar mensagem');
    }

    private static function pageAgencyPortfolio(): string
    {
        $cases = <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">Projetos em Destaque</h2>
        <p class="text-body-secondary mb-0">Seleção recente de entregas para web, branding e produtos digitais.</p>
      </div>
      <a href="#contato" class="btn btn-outline-primary btn-sm">Ver todos os cases</a>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <div class="card h-100 border">
          <div class="ratio ratio-16x9 bg-body-tertiary border-bottom d-flex align-items-center justify-content-center"><i class="fa-solid fa-laptop-code fa-2x text-primary" aria-hidden="true"></i></div>
          <div class="card-body">
            <span class="badge text-bg-secondary mb-2">Portal Corporativo</span>
            <h3 class="h5 fw-bold">Grupo Horizonte</h3>
            <p class="small text-body-secondary mb-0">Redesign completo com foco em velocidade e geração de leads B2B.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="ratio ratio-16x9 bg-body-tertiary border-bottom d-flex align-items-center justify-content-center"><i class="fa-solid fa-mobile-screen fa-2x text-primary" aria-hidden="true"></i></div>
          <div class="card-body">
            <span class="badge text-bg-secondary mb-2">Produto Digital</span>
            <h3 class="h5 fw-bold">Plataforma Veloce</h3>
            <p class="small text-body-secondary mb-0">Landing page modular com aumento de 42% nas conversões orgânicas.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card h-100 border">
          <div class="ratio ratio-16x9 bg-body-tertiary border-bottom d-flex align-items-center justify-content-center"><i class="fa-solid fa-store fa-2x text-primary" aria-hidden="true"></i></div>
          <div class="card-body">
            <span class="badge text-bg-secondary mb-2">Institucional</span>
            <h3 class="h5 fw-bold">Rede Vital</h3>
            <p class="small text-body-secondary mb-0">Experiência acessível WCAG 2.2 AA para atendimento multirregional.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML;
        return self::secHeroSplit()
            . "\n" . $cases
            . "\n" . self::secTimelineSteps()
            . "\n" . self::secTestimonials()
            . "\n" . self::secCtaBanner();
    }

    private static function pageEventConference(): string
    {
        $eventHero = <<<'HTML'
<section class="py-5 bg-body-tertiary border-bottom">
  <div class="container text-center">
    <span class="badge text-bg-primary mb-3"><i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>14 a 16 de Outubro &middot; Presencial &amp; Online</span>
    <h1 class="display-4 fw-bold mb-3">Summit Digital &amp; Tecnologia 2026</h1>
    <p class="lead text-body-secondary mx-auto mb-4 col-lg-8">Três dias de palestras práticas, painéis ao vivo e networking com especialistas da área.</p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a href="#ingressos" class="btn btn-primary btn-lg">Garantir ingresso</a>
      <a href="#programacao" class="btn btn-outline-secondary btn-lg">Ver programação</a>
    </div>
  </div>
</section>
<section class="py-5" id="programacao">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Destaques da Programação</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <div class="card h-100 border"><div class="card-body"><span class="badge text-bg-secondary mb-2">Dia 1 &middot; 09:30</span><h3 class="h5 fw-bold">Abertura e Tendências Web</h3><p class="small text-body-secondary mb-0">Visão estratégica sobre performance, padrões abertos e arquitetura sustentável.</p></div></div>
      </div>
      <div class="col">
        <div class="card h-100 border"><div class="card-body"><span class="badge text-bg-secondary mb-2">Dia 2 &middot; 14:00</span><h3 class="h5 fw-bold">Workshops Práticos</h3><p class="small text-body-secondary mb-0">Sessões hands-on de acessibilidade digital e sistemas de design.</p></div></div>
      </div>
      <div class="col">
        <div class="card h-100 border"><div class="card-body"><span class="badge text-bg-secondary mb-2">Dia 3 &middot; 17:00</span><h3 class="h5 fw-bold">Painel de Encerramento</h3><p class="small text-body-secondary mb-0">Casos reais, perguntas abertas do público e confraternização.</p></div></div>
      </div>
    </div>
  </div>
</section>
HTML;
        return $eventHero
            . "\n" . self::secTeam4Col()
            . "\n" . self::secPricing3Tier()
            . "\n" . self::secFaqAccordion();
    }

    private static function pageRestaurant(): string
    {
        return <<<'HTML'
<section class="py-5 border-bottom">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="badge text-bg-warning mb-3"><i class="fa-solid fa-utensils me-1" aria-hidden="true"></i>Cozinha Artesanal</span>
        <h1 class="display-5 fw-bold mb-3">Sabores frescos preparados diariamente na brasa</h1>
        <p class="lead text-body-secondary mb-4">Ingredientes selecionados de produtores locais, carta de vinhos autorais e ambiente acolhedor.</p>
        <a href="#reserva" class="btn btn-primary btn-lg">Reservar mesa</a>
      </div>
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 rounded-3 border bg-body-tertiary d-flex align-items-center justify-content-center"><i class="fa-solid fa-champagne-glasses fa-3x text-body-secondary" aria-hidden="true"></i></div>
      </div>
    </div>
  </div>
</section>
<section class="py-5">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Sugestões do Cardápio</h2>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card h-100 border">
          <div class="card-header fw-bold">Entradas &amp; Massas</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between"><span>Bruschetta Clássica de Tomate Confit</span><strong>R$ 38</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Burrata Artesanal com Pesto de Manjericão</span><strong>R$ 56</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Tagliatelle ao Ragu de Cordeiro</span><strong>R$ 78</strong></li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card h-100 border">
          <div class="card-header fw-bold">Pratos Principais &amp; Sobremesas</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between"><span>Ancho na Brasa com Batatas Rústicas</span><strong>R$ 94</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Salmão Grelhado com Purê de Mandioquinha</span><strong>R$ 89</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Tiramisù da Casa</span><strong>R$ 34</strong></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
HTML
            . "\n" . self::secContactSplit('reserva', 'Solicitar reserva de mesa', 'reservation', 'Solicitação de reserva de mesa', 'Solicitar reserva');
    }

    private static function pageClinicHealth(): string
    {
        return <<<'HTML'
<section class="py-5 bg-body-tertiary border-bottom">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge text-bg-success mb-3"><i class="fa-solid fa-heart-pulse me-1" aria-hidden="true"></i>Atendimento Humanizado</span>
        <h1 class="display-5 fw-bold mb-3">Cuidado completo para a saúde da sua família</h1>
        <p class="lead text-body-secondary mb-4">Consultas multidisciplinares, exames diagnósticos no mesmo local e agendamento ágil sem burocracia.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="#contato" class="btn btn-primary btn-lg">Agendar consulta</a>
          <a href="#especialidades" class="btn btn-outline-secondary btn-lg">Especialidades</a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card border shadow-sm">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Horários de Atendimento</h2>
            <ul class="list-unstyled d-grid gap-2 mb-0 small text-body-secondary">
              <li><i class="fa-regular fa-clock text-primary me-2" aria-hidden="true"></i>Segunda a Sexta: 07h30 às 20h00</li>
              <li><i class="fa-regular fa-clock text-primary me-2" aria-hidden="true"></i>Sábados: 08h00 às 13h00</li>
              <li><i class="fa-solid fa-phone text-primary me-2" aria-hidden="true"></i>Central: (11) 3000-0000</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="py-5" id="especialidades">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Especialidades Médicas</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col"><div class="card h-100 border"><div class="card-body"><i class="fa-solid fa-stethoscope text-primary fs-3 mb-2" aria-hidden="true"></i><h3 class="h5 fw-bold">Clínica Geral</h3><p class="small text-body-secondary mb-0">Check-ups preventivos e acompanhamento contínuo.</p></div></div></div>
      <div class="col"><div class="card h-100 border"><div class="card-body"><i class="fa-solid fa-heart text-danger fs-3 mb-2" aria-hidden="true"></i><h3 class="h5 fw-bold">Cardiologia</h3><p class="small text-body-secondary mb-0">Avaliação cardiovascular completa com exames integrados.</p></div></div></div>
      <div class="col"><div class="card h-100 border"><div class="card-body"><i class="fa-solid fa-child-reaching text-success fs-3 mb-2" aria-hidden="true"></i><h3 class="h5 fw-bold">Pediatria</h3><p class="small text-body-secondary mb-0">Acompanhamento do desenvolvimento infantil em ambiente acolhedor.</p></div></div></div>
    </div>
  </div>
</section>
HTML
            . "\n" . self::secTeam4Col()
            . "\n" . self::secContactSplit('contato', 'Agendar consulta', 'appointment', 'Solicitação de agendamento de consulta', 'Solicitar agendamento');
    }

    private static function pageCourseEducation(): string
    {
        return self::secHeroSplit()
            . "\n" . <<<'HTML'
<section class="py-5 bg-body-tertiary border-top border-bottom">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <h2 class="fw-bold text-center mb-4">Conteúdo Programático do Curso</h2>
        <div class="accordion" id="mbStarterCourseModules">
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#mbMod1" aria-expanded="true" aria-controls="mbMod1">Módulo 1 — Fundamentos e Ambiente</button></h3>
            <div id="mbMod1" class="accordion-collapse collapse show" data-bs-parent="#mbStarterCourseModules"><div class="accordion-body">Configuração inicial, boas práticas e primeiros exercícios práticos passo a passo.</div></div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mbMod2" aria-expanded="false" aria-controls="mbMod2">Módulo 2 — Projetos Reais na Prática</button></h3>
            <div id="mbMod2" class="accordion-collapse collapse" data-bs-parent="#mbStarterCourseModules"><div class="accordion-body">Construção guiada de aplicações completas do zero com revisão detalhada.</div></div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mbMod3" aria-expanded="false" aria-controls="mbMod3">Módulo 3 — Publicação e Certificação</button></h3>
            <div id="mbMod3" class="accordion-collapse collapse" data-bs-parent="#mbStarterCourseModules"><div class="accordion-body">Otimização, checklist profissional de qualidade e emissão do certificado final.</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
HTML
            . "\n" . self::secPricing3Tier()
            . "\n" . self::secTestimonials()
            . "\n" . self::secCtaBanner();
    }

    private static function pageRealEstate(): string
    {
        return <<<'HTML'
<section class="py-5 border-bottom">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="badge text-bg-primary mb-3">Lançamento Exclusivo</span>
        <h1 class="display-5 fw-bold mb-3">Residencial Parque das Artes — Alto Padrão</h1>
        <p class="lead text-body-secondary mb-4">Apartamentos de 2 e 3 suítes com varanda gourmet, lazer completo no rooftop e localização privilegiada.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="#contato" class="btn btn-primary btn-lg">Agendar visita ao decorado</a>
          <a href="#unidades" class="btn btn-outline-secondary btn-lg">Ver plantas</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 rounded-3 border bg-body-tertiary d-flex align-items-center justify-content-center"><i class="fa-solid fa-building fa-3x text-body-secondary" aria-hidden="true"></i></div>
      </div>
    </div>
  </div>
</section>
<section class="py-5" id="unidades">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Tipologias Disponíveis</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col"><div class="card h-100 border"><div class="card-body"><span class="badge text-bg-secondary mb-2">78 m&sup2;</span><h3 class="h5 fw-bold">2 Suítes + Varanda</h3><p class="small text-body-secondary mb-0">2 vagas determinadas, cozinha integrada e infraestrutura para ar-condicionado.</p></div></div></div>
      <div class="col"><div class="card h-100 border"><div class="card-body"><span class="badge text-bg-primary mb-2">112 m&sup2;</span><h3 class="h5 fw-bold">3 Suítes + Lavabo</h3><p class="small text-body-secondary mb-0">Living ampliado, área técnica separada e vista panorâmica permanente.</p></div></div></div>
      <div class="col"><div class="card h-100 border"><div class="card-body"><span class="badge text-bg-secondary mb-2">185 m&sup2;</span><h3 class="h5 fw-bold">Cobertura Duplex</h3><p class="small text-body-secondary mb-0">Terraço privativo com espaço gourmet, 3 vagas e depósito privativo.</p></div></div></div>
    </div>
  </div>
</section>
HTML
            . "\n" . self::secStatsKpi()
            . "\n" . self::secContactSplit('contato', 'Agendar visita ao decorado', 'property', 'Agendamento de visita ao decorado', 'Agendar visita');
    }

    private static function pageBlogPortal(): string
    {
        return <<<'HTML'
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <article class="card border mb-4">
          <div class="ratio ratio-21x9 bg-body-tertiary border-bottom d-flex align-items-center justify-content-center"><i class="fa-regular fa-newspaper fa-3x text-body-secondary" aria-hidden="true"></i></div>
          <div class="card-body p-4">
            <span class="badge text-bg-primary mb-2">Reportagem Especial</span>
            <h1 class="h2 fw-bold mb-2">Guia completo para estruturar portais editoriais rápidos no Joomla</h1>
            <p class="text-body-secondary mb-3">Descubra como organizar editorias, destaques visuais e blocos reutilizáveis sem perder o controle do código.</p>
            <a href="#leia" class="btn btn-primary btn-sm">Ler matéria completa</a>
          </div>
        </article>
        <div class="row row-cols-1 row-cols-md-2 g-4">
          <div class="col"><div class="card h-100 border"><div class="card-body"><span class="small text-primary fw-semibold">Análise</span><h2 class="h5 fw-bold mt-1">Boas práticas de acessibilidade web</h2><p class="small text-body-secondary mb-0">Como garantir leitura confortável em modo claro e escuro para todos os leitores.</p></div></div></div>
          <div class="col"><div class="card h-100 border"><div class="card-body"><span class="small text-primary fw-semibold">Tutorial</span><h2 class="h5 fw-bold mt-1">Organizando séries de conteúdo</h2><p class="small text-body-secondary mb-0">Padrões visuais consistentes para colunas, resumos e chamadas de leitura.</p></div></div></div>
        </div>
      </div>
      <aside class="col-lg-4">
        <div class="card border mb-4">
          <div class="card-header fw-bold">Editorias</div>
          <div class="list-group list-group-flush">
            <a href="#cat1" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Tecnologia <span class="badge text-bg-secondary rounded-pill">14</span></a>
            <a href="#cat2" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Design &amp; UX <span class="badge text-bg-secondary rounded-pill">9</span></a>
            <a href="#cat3" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Mercado <span class="badge text-bg-secondary rounded-pill">7</span></a>
          </div>
        </div>
        <div class="card border bg-body-tertiary">
          <div class="card-body">
            <h3 class="h6 fw-bold mb-2">Resumo Semanal por E-mail</h3>
            <p class="small text-body-secondary mb-3">Receba nossas principais reportagens toda sexta-feira pela manhã.</p>
            {mblock type="form" bare="1" preset="newsletter" subject="Inscrição na Newsletter" submit_text="Inscrever-se gratuitamente"}{/mblock}
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>
HTML;
    }
}
