{{-- Footer — dark navy, 4-col grid --}}
<footer class="footer">
  <div class="container">
    <div class="footer-grid">

      {{-- Brand column --}}
      <div>
        <img class="footer-logo" src="{{ asset('images/logo-fab-full-light-480.webp') }}" alt="Fab Sourcing" width="480" height="120" loading="lazy" />
        <p class="footer-tag">
          {{ $lang === 'fr'
            ? 'Outsourcing industriel en Bulgarie. Métallerie, structures acier, fabrication sur mesure.'
            : 'Industrial outsourcing in Bulgaria. Metalwork, steel structures, custom fabrication.' }}
        </p>
      </div>

      {{-- Sitemap --}}
      <div class="footer-col">
        <p class="footer-heading">{{ $lang === 'fr' ? 'Plan du site' : 'Site map' }}</p>
        <ul>
          <li><a href="{{ route('home',     $lang) }}">{{ $lang === 'fr' ? 'Accueil'        : 'Home' }}</a></li>
          <li><a href="{{ route('services', $lang) }}">{{ $lang === 'fr' ? 'Services'       : 'Services' }}</a></li>
          <li><a href="{{ route($lang === 'en' ? 'products.en' : 'products', $lang) }}">{{ $lang === 'fr' ? 'Produits'       : 'Products' }}</a></li>
          <li><a href="{{ route($lang === 'en' ? 'why.en' : 'why', $lang) }}">{{ $lang === 'fr' ? 'Pourquoi la Bulgarie' : 'Why Bulgaria' }}</a></li>
          <li><a href="{{ route($lang === 'en' ? 'method.en' : 'method', $lang) }}">{{ $lang === 'fr' ? 'Méthode'        : 'Our method' }}</a></li>
          <li><a href="{{ route($lang === 'en' ? 'about.en' : 'about', $lang) }}">{{ $lang === 'fr' ? 'À propos'       : 'About us' }}</a></li>
          <li><a href="{{ route('blog',     $lang) }}">Blog</a></li>
          <li><a href="{{ route('faq',      $lang) }}">FAQ</a></li>
          @if(config('documents.enabled'))
          @auth
          <li><a href="{{ route('member.documents', $lang) }}">{{ $lang === 'fr' ? 'Documents' : 'Documents' }}</a></li>
          @else
          <li><a href="{{ route('login', $lang) }}">{{ $lang === 'fr' ? 'Documents / Téléchargements' : 'Documents / Downloads' }}</a></li>
          @endauth
          @endif
          <li><a href="{{ route('contact',  $lang) }}">Contact</a></li>
        </ul>
      </div>

      {{-- Contact --}}
      <div class="footer-col">
        <p class="footer-heading">Contact</p>
        <div class="footer-person">
          <img class="footer-person-avatar"
               src="{{ asset('images/thierry-240.webp') }}"
               alt="Thierry Sudol"
               width="120" height="120"
               loading="lazy">
          <div>
            <span class="footer-person-name">Thierry Sudol</span>
            <span class="footer-person-role">{{ $lang === 'fr' ? 'Responsable commercial & marketing' : 'Sales & Marketing Manager' }}</span>
          </div>
        </div>
        <ul>
          <li><a href="tel:+33784057375">+33 (0)7 84 05 73 75</a></li>
          <li><a href="mailto:thierry.sudol@fab-sourcing.fr">thierry.sudol@fab-sourcing.fr</a></li>
        </ul>
      </div>

      {{-- Office --}}
      <div class="footer-col">
        <p class="footer-heading">{{ $lang === 'fr' ? 'Bureau' : 'Office' }}</p>
        <ul>
          <li><span>1, route Neuve</span></li>
          <li><span>24150 St-Capraise-de-Lalinde</span></li>
          <li><span>France</span></li>
        </ul>
      </div>

    </div>

    <div class="footer-bottom">
      <span>© {{ now()->year }} Fab Sourcing — {{ $lang === 'fr' ? 'Tous droits réservés' : 'All rights reserved' }}</span>
      <div class="footer-bottom-links">
        <a href="{{ route($lang === 'en' ? 'legal.mentions.en' : 'legal.mentions', $lang) }}"
           style="color:rgba(255,255,255,0.5); font-family:inherit; font-size:inherit; letter-spacing:inherit; text-decoration:none; transition:color 0.15s"
           onmouseover="this.style.color='rgba(255,255,255,0.85)'"
           onmouseout="this.style.color='rgba(255,255,255,0.5)'">
          {{ $lang === 'fr' ? 'Mentions légales' : 'Legal notice' }}
        </a>
        <a href="{{ route($lang === 'en' ? 'legal.privacy.en' : 'legal.privacy', $lang) }}"
           style="color:rgba(255,255,255,0.5); font-family:inherit; font-size:inherit; letter-spacing:inherit; text-decoration:none; transition:color 0.15s"
           onmouseover="this.style.color='rgba(255,255,255,0.85)'"
           onmouseout="this.style.color='rgba(255,255,255,0.5)'">
          {{ $lang === 'fr' ? 'Confidentialité' : 'Privacy' }}
        </a>
        @if(config('services.ga_id'))
        <a href="#" onclick="if (window.openCookieSettings) { openCookieSettings(); } return false;"
           style="color:rgba(255,255,255,0.5); font-family:inherit; font-size:inherit; letter-spacing:inherit; text-decoration:none">
          {{ $lang === 'fr' ? 'Gestion des cookies' : 'Cookie settings' }}
        </a>
        @endif
        <span>fab-sourcing.fr</span>
      </div>
    </div>
  </div>
</footer>
