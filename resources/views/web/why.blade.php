@extends('layouts.web')

@php
  $fr = $lang === 'fr';

  $pageTitle = $fr
    ? 'Sous-traitance métallique en Bulgarie : nos usines'
    : 'Metal subcontracting in Bulgaria: our factories';
  $pageDesc = $fr
    ? 'Coût horaire 4 fois inférieur à la France, zone euro, normes UE, ateliers EN 1090 audités : pourquoi et comment faire fabriquer vos pièces métalliques en Bulgarie.'
    : 'Labour costs four times lower than France, euro zone, EU standards, audited EN 1090 workshops: why and how to have your metal parts made in Bulgaria.';

  $insee    = 'https://www.insee.fr/fr/statistiques/9036065';
  $euronews1 = 'https://fr.euronews.com/2026/02/03/salaires-minimums-en-2026-quels-pays-paient-le-plus-en-europe';
  $euronews2 = 'https://fr.euronews.com/2026/02/05/salaires-minimums-en-2026-quels-sont-les-pays-deurope-ou-les-salaires-sont-les-plus-eleves';

  $tcoUrl = route('blog.show', [
    'lang' => $lang,
    'slug' => $fr ? 'cout-cache-sous-traitance-prix-unitaire-tco' : 'hidden-cost-subcontracting-unit-price-tco',
  ]);

  // ── 5 key figures ─────────────────────────────────────────────────────────
  $figures = $fr ? [
    ['Coût horaire du travail dans l’industrie (2025)', '10,9 €, contre 47,7 € en France', 'Insee / Eurostat', $insee],
    ['Salaire minimum mensuel brut (2026)', '620,20 €', 'Euronews', $euronews1],
    ['Monnaie', 'Euro depuis le 1er janvier 2026', 'Euronews', $euronews2],
    ['Membre de l’Union européenne', 'Depuis 2007', '–', null],
    ['Transport vers la France', '3 à 4 jours en camion complet, 7 à 10 jours en groupage', 'Fab Sourcing', null],
  ] : [
    ['Hourly labour cost in industry (2025)', '€10.9, versus €47.7 in France', 'Insee / Eurostat', $insee],
    ['Gross monthly minimum wage (2026)', '€620.20', 'Euronews', $euronews1],
    ['Currency', 'Euro since 1 January 2026', 'Euronews', $euronews2],
    ['EU member', 'Since 2007', '–', null],
    ['Transport to France', '3–4 days by full truckload, 7–10 days groupage', 'Fab Sourcing', null],
  ];

  // ── Hourly cost comparison ────────────────────────────────────────────────
  $costs = $fr ? [
    ['Allemagne', '49,8'], ['France', '47,7'], ['Moyenne UE', '35,2'], ['Pologne', '18,2'],
    ['Portugal', '16,8'], ['Roumanie', '12,6'], ['Bulgarie', '10,9'],
  ] : [
    ['Germany', '49.8'], ['France', '47.7'], ['EU average', '35.2'], ['Poland', '18.2'],
    ['Portugal', '16.8'], ['Romania', '12.6'], ['Bulgaria', '10.9'],
  ];

  // ── Bulgaria / Asia / Turkey ──────────────────────────────────────────────
  $cmpHead = $fr
    ? ['Critère', 'Bulgarie', 'Asie', 'Turquie']
    : ['Criterion', 'Bulgaria', 'Asia', 'Turkey'];
  $cmp = $fr ? [
    ['Transport vers la France', '3–4 jours (complet), 7–10 jours (groupage)', '4 à 6 semaines par mer, hors dédouanement', '1 à 2 semaines'],
    ['Douane', 'Aucune (marché unique)', 'Oui, droits et formalités', 'Formalités douanières'],
    ['Monnaie', 'Euro', 'Dollar / yuan', 'Livre turque'],
    ['Normes CE / EN 1090', 'Identiques à la France', 'Difficiles à vérifier', 'Variables'],
    ['Ajustement carbone aux frontières de l’UE', 'Non concernée', 'Concernée', 'Concernée'],
    ['Visite de l’atelier', 'Facile, un aller-retour', 'Long et coûteux', 'Possible'],
  ] : [
    ['Transport to France', '3–4 days (full truck), 7–10 days (groupage)', '4–6 weeks by sea, plus customs clearance', '1–2 weeks'],
    ['Customs', 'None (single market)', 'Yes, duties and formalities', 'Customs formalities'],
    ['Currency', 'Euro', 'Dollar / yuan', 'Turkish lira'],
    ['CE marking / EN 1090', 'Same as in France', 'Hard to verify', 'Variable'],
    ['EU Carbon Border Adjustment Mechanism', 'Not applicable', 'Applicable', 'Applicable'],
    ['Workshop visit', 'Easy, one return flight', 'Long and costly', 'Possible'],
  ];

  // ── Network ───────────────────────────────────────────────────────────────
  $processes = $fr ? [
    'découpe laser, découpe plasma, découpe gaz',
    'pliage CN, cintrage, roulage',
    'soudure MIG/MAG et TIG',
    'usinage CN',
    'galvanisation à chaud, galvanisation électrozinguée',
    'traitements thermiques',
    'thermolaquage',
    'grenaillage, peinture industrielle',
    'autres opérations selon votre demande',
  ] : [
    'laser cutting, plasma cutting, gas cutting',
    'CNC bending, press-braking, rolling',
    'MIG/MAG and TIG welding',
    'CNC machining',
    'hot-dip galvanising, electro-galvanising',
    'heat treatment',
    'powder coating',
    'shot blasting, industrial painting',
    'other operations on request',
  ];

  $selection = $fr ? [
    ['Audit sur place', ' : machines, organisation, propreté, sécurité, capacité réelle.'],
    ['Vérification des certificats', ' : EN 1090 (classe d’exécution, adresse du site), qualification des soudeurs et des modes opératoires.'],
    ['Un service qualité', ' : l’atelier dispose d’un service chargé du suivi de la qualité et des rapports d’avancement.'],
    ['Série test', ' : fabrication d’une première série contrôlée avant toute commande en volume.'],
    ['Taux de conformité', ' : suivi par nos contrôleurs.'],
    ['Respect des délais', ' : mesuré à chaque commande.'],
  ] : [
    ['On-site audit', ': machines, organisation, housekeeping, safety, real capacity.'],
    ['Certificate check', ': EN 1090 (execution class, site address), welder and welding procedure qualifications.'],
    ['A quality department', ': the workshop has a team in charge of quality monitoring and progress reports.'],
    ['Trial batch', ': a first batch is made and inspected before any volume order.'],
    ['Conformity rate', ': monitored by our inspectors.'],
    ['On-time delivery', ': measured on every order.'],
  ];

  $forYou = $fr ? [
    ['Un seul interlocuteur francophone', ', issu de la métallerie et des fermetures industrielles.'],
    ['L’analyse de vos plans', ' et la rédaction du cahier des charges de fabrication.'],
    ['Le contrôle qualité avant expédition', ' : dimensions, soudures, finition, documents.'],
    ['Le dossier de conformité remis en français', ' : déclaration des performances, certificats matière, rapports de contrôle.'],
    ['Le transport', ' organisé jusqu’à votre atelier ou votre chantier.'],
  ] : [
    ['A single point of contact', ' from the metalwork and industrial doors industry, speaking English and French.'],
    ['Analysis of your drawings', ' and drafting of the manufacturing specification.'],
    ['Quality control before shipment', ': dimensions, welds, finish, documents.'],
    ['The compliance file', ' delivered with the parts: declaration of performance, material certificates, inspection reports.'],
    ['Transport', ' organised to your workshop or site.'],
  ];

  // ── FAQ ───────────────────────────────────────────────────────────────────
  $faq = $fr ? [
    ['Quelle qualité attendre d’un atelier bulgare ?', 'La même qu’en France, à condition de choisir l’atelier et de définir les contrôles. C’est précisément notre rôle : nous ne travaillons qu’avec des ateliers audités et nous contrôlons avant chaque expédition.'],
    ['Faut-il parler bulgare ou anglais ?', 'Non. Vous échangez en français avec nous ; nous gérons la relation avec l’atelier.'],
    ['Quelles quantités minimales ?', 'À partir d’une pièce unique pour une structure ou une pièce usinée de grande dimension, et pour des produits répétitifs en mécanosoudure.'],
    ['Comment se passe le paiement ?', 'En euros. Conditions habituelles après validation par la Coface : acompte de 30 à 40 % à la commande et solde à 30 jours.'],
    ['Qui est responsable en cas de défaut ?', 'Cela dépend de qui émet la facture : le fabricant, ou Fab Sourcing si vous le souhaitez.'],
  ] : [
    ['What quality can I expect from a Bulgarian workshop?', 'The same as in France, provided the workshop is chosen carefully and the inspections are defined. That is exactly our job: we only work with audited workshops and we inspect before every shipment.'],
    ['Do I need to speak Bulgarian?', 'No. You deal with us in English or French; we manage the relationship with the workshop.'],
    ['What are the minimum quantities?', 'From a single part for a structure or a large machined part, and for repeat welded-assembly products.'],
    ['How does payment work?', 'In euros. Usual terms after approval by Coface: a deposit of 30 to 40% with the order and the balance at 30 days.'],
    ['Who is responsible in case of a defect?', 'It depends on who issues the invoice: the manufacturer, or Fab Sourcing if you prefer.'],
  ];
@endphp

@section('title', $pageTitle)
@section('description', $pageDesc)

@push('seo')
<x-seo
  :title="$pageTitle"
  :description="$pageDesc"
  :canonical="request()->url()"
  :lang="$lang"
  :hreflang-fr="$langSwitcherUrls['fr']"
  :hreflang-en="$langSwitcherUrls['en'] ?? null"
  og-type="website"
  :og-image="asset('images/og-default.jpg')"
/>
@endpush

@push('head')
<x-breadcrumb-ld :items="[[$fr ? 'Accueil' : 'Home', route('home', $lang)], [$fr ? 'Pourquoi la Bulgarie' : 'Why Bulgaria', null]]" />
<x-jsonld :data="[
  '@type' => 'FAQPage',
  'mainEntity' => collect($faq)->map(fn ($f) => [
    '@type' => 'Question',
    'name' => $f[0],
    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
  ])->all(),
]" />
<style>
  .bg-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; margin: 24px 0; border: 1px solid rgba(15,30,61,0.10); border-radius: 12px; }
  .bg-table { width: 100%; border-collapse: collapse; font-size: 14px; line-height: 1.5; }
  .bg-table th, .bg-table td { padding: 12px 16px; text-align: left; border-bottom: 1px solid rgba(15,30,61,0.08); vertical-align: top; }
  .bg-table th { font-family: var(--font-mono, ui-monospace, monospace); font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase; color: #6b7280; background: #f9fafb; }
  .bg-table tbody tr:last-child td { border-bottom: none; }
  .bg-table td:first-child { color: #0f1e3d; font-weight: 500; }
  .bg-table .is-bg td { background: #eef3fd; font-weight: 600; color: #0f1e3d; }
  .bg-note { font-size: 13px; color: #6b7891; margin-top: -8px; }
  .bg-block { max-width: 860px; }
  .bg-block h3 { margin: 40px 0 12px; }
  .bg-block p, .bg-block li { line-height: 1.7; color: #4a5568; }
  .bg-block ul { padding-left: 20px; margin: 12px 0; }
  .bg-block li { margin-bottom: 8px; }
  .bg-two { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; }
  @media (max-width: 860px) { .bg-two { grid-template-columns: 1fr; } }
  .faq-list { border-top: 1px solid rgba(15,30,61,0.10); }
  .faq-item { border-bottom: 1px solid rgba(15,30,61,0.10); }
  .faq-item summary {
    cursor: pointer; list-style: none; padding: 20px 0;
    display: flex; justify-content: space-between; align-items: flex-start; gap: 20px;
    font-weight: 600; font-size: 17px; line-height: 1.4; color: #0f1e3d;
  }
  .faq-item summary::-webkit-details-marker { display: none; }
  .faq-item summary::after { content: '+'; font-size: 24px; line-height: 1; color: #2b62d9; flex: 0 0 auto; }
  .faq-item[open] summary::after { content: '\2212'; }
  .faq-item summary:hover { color: #2b62d9; }
  .faq-answer { padding: 0 0 24px; max-width: 780px; color: #4a5568; line-height: 1.7; }
</style>
@endpush

@section('content')

{{-- Page hero --}}
<div class="page-hero">
  <div class="container">
    <div class="reveal" style="max-width:860px">
      <div class="breadcrumb">
        <a href="{{ route('home', $lang) }}">{{ $fr ? 'Accueil' : 'Home' }}</a>
        <span>/</span>
        <span>{{ $fr ? 'Pourquoi la Bulgarie' : 'Why Bulgaria' }}</span>
      </div>
      <h1 class="h-1">
        @if($fr)
          Pourquoi faire fabriquer en Bulgarie, <em>et avec quelles usines</em>
        @else
          Why manufacture in Bulgaria, <em>and with which factories</em>
        @endif
      </h1>
      <p class="lede" style="margin-top:24px">
        {{ $fr
          ? 'La Bulgarie combine trois atouts rarement réunis : un coût de main-d’œuvre parmi les plus bas d’Europe, une vraie culture industrielle en métallurgie, et le cadre juridique, normatif et monétaire de l’Union européenne. Fab Sourcing vous donne accès à un réseau d’ateliers que nous avons audités sur place, avec un interlocuteur français du devis à la livraison.'
          : 'Bulgaria combines three advantages rarely found together: labour costs among the lowest in Europe, a genuine industrial culture in metalworking, and the legal, regulatory and monetary framework of the European Union. Fab Sourcing gives you access to a network of workshops that we have audited on site, with a single point of contact from quote to delivery.' }}
      </p>
      <div style="margin-top:28px; display:flex; gap:12px; flex-wrap:wrap">
        <a href="{{ route('contact', $lang) }}" class="btn btn-primary">
          {{ $fr ? 'Obtenir un devis' : 'Get a quote' }} <span class="arrow">→</span>
        </a>
        <a href="{{ route($fr ? 'products' : 'products.en', $lang) }}" class="btn btn-ghost">
          {{ $fr ? 'Voir nos fabrications' : 'See our products' }}
        </a>
      </div>
    </div>
  </div>
</div>

{{-- 5 figures --}}
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">{{ $fr ? 'Les chiffres' : 'The figures' }}</div>
        <h2 class="h-2" style="margin-top:16px">
          {{ $fr ? 'La Bulgarie en 5 chiffres' : 'Bulgaria in 5 figures' }}
        </h2>
      </div>
    </div>
    <div class="bg-table-wrap reveal">
      <table class="bg-table">
        <thead>
          <tr>
            <th>{{ $fr ? 'Indicateur' : 'Indicator' }}</th>
            <th>{{ $fr ? 'Valeur' : 'Value' }}</th>
            <th>Source</th>
          </tr>
        </thead>
        <tbody>
          @foreach($figures as [$label, $value, $source, $url])
            <tr>
              <td>{{ $label }}</td>
              <td>{{ $value }}</td>
              <td>@if($url)<a href="{{ $url }}" target="_blank" rel="noopener">{{ $source }}</a>@else{{ $source }}@endif</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</section>

{{-- Why Bulgaria --}}
<section class="section-tight" style="background:#f4f6f9">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">{{ $fr ? 'Les atouts' : 'The advantages' }}</div>
        <h2 class="h-2" style="margin-top:16px">
          {{ $fr ? 'Pourquoi la Bulgarie plutôt qu’ailleurs' : 'Why Bulgaria rather than elsewhere' }}
        </h2>
      </div>
    </div>

    <div class="bg-block reveal">
      <h3 class="h-3">{{ $fr ? 'Un coût de main-d’œuvre imbattable en Europe' : 'Unbeatable labour costs in Europe' }}</h3>
      <p>
        {{ $fr
          ? 'Dans l’industrie, une heure de travail coûte 10,9 € en Bulgarie, soit environ quatre fois moins qu’en France. Le pays reste moins cher que tous ses concurrents européens habituels :'
          : 'In industry, one hour of work costs €10.9 in Bulgaria, about four times less than in France. The country remains cheaper than all its usual European competitors:' }}
      </p>
      <div class="bg-table-wrap">
        <table class="bg-table">
          <thead>
            <tr>
              <th>{{ $fr ? 'Pays' : 'Country' }}</th>
              <th>{{ $fr ? 'Coût horaire du travail dans l’industrie, 2025 (€)' : 'Hourly labour cost in industry, 2025 (€)' }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($costs as [$country, $value])
              <tr @class(['is-bg' => $loop->last])><td>{{ $country }}</td><td>{{ $value }}</td></tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <p class="bg-note">
        {{ $fr ? 'Source : ' : 'Source: ' }}<a href="{{ $insee }}" target="_blank" rel="noopener">{{ $fr ? 'Insee, d’après Eurostat' : 'Insee, based on Eurostat' }}</a>{{ $fr
          ? ', industrie hors construction, par salarié en équivalent temps plein.'
          : ', industry excluding construction, per full-time equivalent employee.' }}
      </p>
      <p>
        {{ $fr
          ? 'Sur une pièce métallique où la soudure et l’assemblage pèsent lourd, cet écart se retrouve directement dans le prix. Les salaires bulgares augmentent vite, mais l’écart avec la France reste très important.'
          : 'On a metal part where welding and assembly account for a large share of the cost, this gap goes straight into the price. Bulgarian wages are rising fast, but the gap with France remains very large.' }}
      </p>

      <h3 class="h-3">{{ $fr ? 'Un savoir-faire industriel réel' : 'Real industrial know-how' }}</h3>
      <p>
        {{ $fr
          ? 'La Bulgarie a conservé une base industrielle solide en métallurgie, mécanique et construction métallique, avec des lycées techniques et des soudeurs formés aux normes européennes. Les ateliers modernes travaillent avec découpe laser, pliage à commande numérique, soudure MIG/MAG et TIG, et appliquent les mêmes normes qu’en France : EN 1090 pour les structures, EN ISO 9606-1 pour les soudeurs, EN ISO 1461 pour la galvanisation.'
          : 'Bulgaria has kept a solid industrial base in metallurgy, mechanical engineering and steel construction, with technical schools and welders trained to European standards. Modern workshops use laser cutting, CNC press brakes, MIG/MAG and TIG welding, and apply the same standards as in France: EN 1090 for structures, EN ISO 9606-1 for welders, EN ISO 1461 for galvanising.' }}
      </p>

      <h3 class="h-3">{{ $fr ? 'Le cadre européen, sans les mauvaises surprises' : 'The European framework, without bad surprises' }}</h3>
      <ul>
        @if($fr)
          <li><strong>Pas de douane</strong> : vos pièces circulent librement dans le marché unique.</li>
          <li><strong>L’euro depuis le 1er janvier 2026</strong> : plus de risque de change, des prix comparés directement.</li>
          <li><strong>Les mêmes normes</strong> : marquage CE, EN 1090, Eurocodes ; un certificat bulgare délivré par un organisme notifié vaut un certificat français.</li>
          <li><strong>Le droit européen</strong> : protection de vos plans et de votre propriété intellectuelle, recours possible en cas de litige.</li>
        @else
          <li><strong>No customs</strong>: your parts move freely within the single market.</li>
          <li><strong>The euro since 1 January 2026</strong>: no exchange-rate risk, directly comparable prices.</li>
          <li><strong>The same standards</strong>: CE marking, EN 1090, Eurocodes; a Bulgarian certificate issued by a notified body is as valid as a French one.</li>
          <li><strong>EU law</strong>: protection of your drawings and intellectual property, legal recourse in case of dispute.</li>
        @endif
      </ul>

      <h3 class="h-3">{{ $fr ? 'La proximité' : 'Proximity' }}</h3>
      <p>
        {{ $fr
          ? 'Un camion complet relie la Bulgarie à la France en 3 à 4 jours ; pour les petits volumes, le groupage livre en 7 à 10 jours, à un coût partagé avec d’autres clients. Vous pouvez visiter l’atelier en un aller-retour en avion depuis Paris, Lyon ou Marseille, et suivre une fabrication sans décalage horaire important (une heure de plus qu’en France).'
          : 'A full truckload reaches France from Bulgaria in 3 to 4 days; for small volumes, groupage delivers in 7 to 10 days at a cost shared with other customers. You can visit the workshop with a return flight from Paris, Lyon or Marseille, and follow production with almost no time difference (one hour ahead of France).' }}
      </p>
    </div>
  </div>
</section>

{{-- Comparison --}}
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">{{ $fr ? 'Comparatif' : 'Comparison' }}</div>
        <h2 class="h-2" style="margin-top:16px">
          {{ $fr ? 'Bulgarie, Asie, Turquie : la comparaison' : 'Bulgaria, Asia, Turkey: the comparison' }}
        </h2>
      </div>
    </div>
    <div class="bg-table-wrap reveal">
      <table class="bg-table">
        <thead>
          <tr>@foreach($cmpHead as $h)<th>{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody>
          @foreach($cmp as $row)
            <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <p class="body reveal">
      {{ $fr ? 'Pour comparer vos offres au-delà du prix unitaire, lisez notre méthode : ' : 'To compare offers beyond the unit price, read our method: ' }}<a href="{{ $tcoUrl }}">{{ $fr ? 'Le coût caché de la sous-traitance' : 'The hidden cost of subcontracting' }}</a>.
    </p>
  </div>
</section>

{{-- Network --}}
<section class="section-tight" style="background:#f4f6f9">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">{{ $fr ? 'Le réseau' : 'The network' }}</div>
        <h2 class="h-2" style="margin-top:16px">
          {{ $fr ? 'Notre réseau d’usines' : 'Our factory network' }}
        </h2>
      </div>
    </div>

    <div class="bg-block reveal">
      <p>
        {{ $fr
          ? 'Nous ne sommes pas une plateforme de mise en relation : nous travaillons avec un nombre limité d’ateliers que nous connaissons, que nous avons visités et que nous suivons à chaque commande.'
          : 'We are not a matchmaking platform: we work with a limited number of workshops that we know, that we have visited and that we follow on every order.' }}
      </p>

      <div class="bg-two">
        <div>
          <h3 class="h-3" style="margin-top:24px">{{ $fr ? 'Procédés disponibles dans le réseau' : 'Processes available in the network' }}</h3>
          <ul>@foreach($processes as $p)<li>{{ $p }}</li>@endforeach</ul>
        </div>
        <div>
          <h3 class="h-3" style="margin-top:24px">{{ $fr ? 'Matériaux' : 'Materials' }}</h3>
          <p>
            {{ $fr
              ? 'Acier S235 à S355, acier galvanisé, inox 304 et 316, aluminium.'
              : 'S235 to S355 steel, galvanised steel, 304 and 316 stainless steel, aluminium.' }}
          </p>
        </div>
      </div>

      <h3 class="h-3">{{ $fr ? 'Comment nous sélectionnons un atelier' : 'How we select a workshop' }}</h3>
      <ul>
        @foreach($selection as [$lead, $rest])
          <li><strong>{{ $lead }}</strong>{{ $rest }}</li>
        @endforeach
      </ul>

      <h3 class="h-3">{{ $fr ? 'Ce que nous faisons pour vous' : 'What we do for you' }}</h3>
      <ul>
        @foreach($forYou as [$lead, $rest])
          <li><strong>{{ $lead }}</strong>{{ $rest }}</li>
        @endforeach
      </ul>
    </div>
  </div>
</section>

{{-- Certificates of the partner workshop --}}
@include('partials.certifications')

{{-- FAQ --}}
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">FAQ</div>
        <h2 class="h-2" style="margin-top:16px">
          {{ $fr ? 'Questions fréquentes' : 'Frequently asked questions' }}
        </h2>
      </div>
    </div>
    <div class="faq-list reveal">
      @foreach($faq as [$q, $a])
        <details class="faq-item">
          <summary>{{ $q }}</summary>
          <div class="faq-answer"><p>{{ $a }}</p></div>
        </details>
      @endforeach
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="cta-section">
  <div class="container">
    <div class="cta-inner reveal">
      <div>
        <div class="eyebrow">{{ $fr ? 'Votre projet' : 'Your project' }}</div>
        <h2 class="h-2" style="margin-top:16px">
          @if($fr)
            Envoyez-nous <em>vos plans</em>
          @else
            Send us <em>your drawings</em>
          @endif
        </h2>
        <p class="lede" style="margin-top:20px">
          {{ $fr
            ? 'Plans, quantités, finition souhaitée et lieu de livraison : nous vous répondons sous 48 heures avec un chiffrage et un délai, transport compris.'
            : 'Drawings, quantities, required finish and delivery location: we reply within 48 hours with a price and a lead time, transport included.' }}
        </p>
      </div>
      <div>
        <a href="{{ route('contact', $lang) }}" class="btn btn-primary" style="font-size:16px; padding:18px 28px">
          {{ $fr ? 'Demander un devis gratuit' : 'Request a free quote' }}
          <span class="arrow">→</span>
        </a>
      </div>
    </div>
  </div>
</section>

@endsection
