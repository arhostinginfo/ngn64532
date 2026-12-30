 <!-- Leaflet CSS -->
 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
 <!-- Leaflet JS -->
 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

 <script>
     document.addEventListener('DOMContentLoaded', function() {
         const photoModal = document.getElementById('photoModal');
         if (!photoModal) return; // pages without the photo preview
         photoModal.addEventListener('show.bs.modal', function(event) {
             let trigger = event.relatedTarget;
             let imageSrc = trigger.getAttribute('data-bs-image');
             let modalImage = photoModal.querySelector('#modalImage');
             modalImage.src = imageSrc;
         });
     });


     // Coordinates for Panchayat Samiti Nandgaon
     const nandgaonLatLng = ['{{ $navbar->lat ?? '00.000' }}', '{{ $navbar->lon ?? '00.000' }}'];

     // Initialize the map (only on the home page, which has the map)
     if (document.getElementById('leafletMap')) {
     const map = L.map('leafletMap').setView(nandgaonLatLng, 15);

     // Add OpenStreetMap tiles
     L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
         attribution: '© OpenStreetMap contributors',
         maxZoom: 10,
     }).addTo(map);

     // Add marker
     const marker = L.marker(nandgaonLatLng).addTo(map);
     marker.bindPopup("<b>{{ $navbar->name ?? 'Name ' }} {{ $navbar->address ?? 'Address' }}").openPopup();
     }
 </script>
 </main>
 <!-- Footer Updated-->
 <footer>
     <div class="container">
         <div class="gp-foot">
             <img class="gp-foot-emblem" loading="lazy" src="{{ asset('asset/images/gov-emblem.svg') }}" alt="भारताचे राजचिन्ह, सत्यमेव जयते">
             <h5>{{ $navbar->name ?? 'पंचायत समिती' }}</h5>
             <p class="gp-foot-addr">{{ $navbar->address ?? 'पंचायत समिती' }}</p>
             <div class="gp-foot-pills">
                 @if (!empty($navbar->email_id) && $navbar->email_id != 'dummy@gmail.com')
                     <span><i class="gp-i icon-mail" aria-hidden="true"></i> {{ $navbar->email_id }}</span>
                 @endif
                 @if (!empty($navbar->contact_number) && $navbar->contact_number != '0000000')
                     <span><i class="gp-i icon-phone" aria-hidden="true"></i> {{ $navbar->contact_number }}</span>
                 @endif
             </div>
             <p class="gp-foot-desc">{{ $navbar->footer_desc ?? 'पंचायत समिती' }}</p>
             <nav class="gp-foot-nav" aria-label="झटपट दुवे">
                 <a href="{{ url('/') }}#welcome"><i class="gp-i icon-house" aria-hidden="true"></i> स्वागत</a>
                 <a href="{{ url('/') }}#news"><i class="gp-i icon-megaphone" aria-hidden="true"></i> अभियान</a>
                 <a href="{{ url('/') }}#dakhala"><i class="gp-i icon-file-text" aria-hidden="true"></i> दाखला</a>
                 <a href="{{ url('/') }}#mahiti"><i class="gp-i icon-info" aria-hidden="true"></i> माहिती</a>
                 <a href="{{ url('/') }}#schemes"><i class="gp-i icon-landmark" aria-hidden="true"></i> शासकीय योजना</a>
                 <a href="{{ url('/') }}#famous-places"><i class="gp-i icon-map-pin" aria-hidden="true"></i> प्रसिद्ध स्थळे</a>
                 <a href="{{ url('/') }}#contact"><i class="gp-i icon-phone" aria-hidden="true"></i> संपर्क</a>
             </nav>
         </div>
         <div class="text-center gp-copy">
             © {{ $navbar->name ?? 'पंचायत समिती' }} • <span id="year"></span>
         </div>
     </div>
     <div class="gp-foot-art" aria-hidden="true"></div>
 </footer>
 <script>
     document.getElementById("year").textContent = new Date().getFullYear();
 </script>
 <!-- Back to top -->
 <button id="backToTop" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>
 <!-- Scripts -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
 <script>
     // animate each section once; none for visitors who ask for reduced motion
     AOS.init({ once: true, duration: 600, offset: 40, disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches });
     const root = document.documentElement;
     const minFont = 12,
         maxFont = 24,
         defaultFont = 16;
     let currentFont = parseInt(getComputedStyle(document.documentElement).fontSize) || defaultFont;

     function applyRootFont(size) {
         if (size < minFont) size = minFont;
         if (size > maxFont) size = maxFont;
         root.style.fontSize = size + "px";
         currentFont = size;
     }
     document.getElementById('increaseFont').addEventListener('click', () => applyRootFont(currentFont + 1));
     document.getElementById('decreaseFont').addEventListener('click', () => applyRootFont(currentFont - 1));
     document.getElementById('resetFont').addEventListener('click', () => applyRootFont(defaultFont));

     function toggleDark() {
         document.body.classList.toggle('dark');
     }
     window.toggleDark = toggleDark;

     function applyColor(color) {
         root.style.setProperty('--primary', color);

         // Update all buttons
         document.querySelectorAll('.btn-primary').forEach(el => {
             el.style.backgroundColor = color;
             el.style.borderColor = color;
         });

         // Update navbar to solid color (no gradient)
         document.querySelectorAll('.navbar').forEach(n => {
             n.style.background = color;
         });

         // Update footer to solid color
         const footer = document.querySelector('footer');
         if (footer) footer.style.background = color;

         // Update back to top button
         const back = document.getElementById('backToTop');
         if (back) back.style.backgroundColor = color;
     }

     function toggleColorPicker() {
         const el = document.getElementById('colorPicker');
         el.style.display = (el.style.display === 'block') ? 'none' : 'block';
     }
     window.toggleColorPicker = toggleColorPicker;
     let marqueeRunning = true;

     function toggleMarquee() {
         const m = document.getElementById('marqueeText');
         const btn = document.getElementById('marqueeToggle');
         if (!m) return;
         if (marqueeRunning) {
             m.style.animationPlayState = 'paused';
             if (btn) btn.textContent = '▶️';
         } else {
             m.style.animationPlayState = 'running';
             if (btn) btn.textContent = '⏸';
         }
         marqueeRunning = !marqueeRunning;
     }
     window.toggleMarquee = toggleMarquee;
     // const back = document.getElementById('backToTop'); window.addEventListener('scroll', () => { if (window.scrollY > 300) back.style.display = 'block'; else back.style.display = 'none'; }); back.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

     /* Back to top */
     let backToTop = document.getElementById("backToTop");
     window.onscroll = function() {
         if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
             backToTop.style.display = "block";
         } else {
             backToTop.style.display = "none";
         }
     };
     backToTop.onclick = function() {
         window.scrollTo({
             top: 0,
             behavior: 'smooth'
         });
     };

     document.addEventListener('DOMContentLoaded', () => {
         applyColor(document.getElementById('colorPicker')?.value || getComputedStyle(root).getPropertyValue(
             '--primary').trim());
         applyRootFont(currentFont);
     });
 </script>
 <script>
     $(document).ready(function() {

         applyColor('{{ $navbar->color ?? 'red' }}');
         $('.dataTables_wrapper .dataTables_paginate .paginate_button').addClass('btn btn-sm');

         /* DataTables init */
         $('.newsTable').DataTable({

             paging: true,
             searching: false,
             lengthChange: false,
             pageLength: 10,
             responsive: true,
             responsive: true,
             language: {
                 url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/mr.json"
             },
             ordering: false
         });

     });
 </script>
 <script>
     // display only: long lists show the first few entries, then more on each click
     document.querySelectorAll('.gp-more-list').forEach(function (list) {
         const items = [...list.children], step = Number(list.dataset.step);
         if (items.length <= step) return;
         let shown = step;
         const btn = document.createElement('button');
         btn.type = 'button';
         btn.className = 'gp-btn gp-btn-line gp-load';
         const draw = function () {
             items.forEach((el, n) => el.hidden = n >= shown);
             btn.textContent = 'आणखी पहा (' + (items.length - shown) + ')';
             if (shown >= items.length) btn.remove();
         };
         btn.addEventListener('click', function () { const first = shown; shown += step; draw(); items[first].tabIndex = -1; items[first].focus({ preventScroll: true }); });
         list.after(btn);
         draw();
     });
 </script>
 <script>
     // display only: mark the menu item of the section on screen, and fold long place descriptions
     (function () {
         const links = [...document.querySelectorAll('.gp-nav .nav-link[href*="#"]')].filter(a => a.hash.length > 1 && document.querySelector(a.hash));
         if ('IntersectionObserver' in window && links.length) {
             const io = new IntersectionObserver(function (list) {
                 list.forEach(function (e) {
                     if (!e.isIntersecting) return;
                     links.forEach(a => a.classList.toggle('gp-active', a.hash === '#' + e.target.id));
                 });
             }, { rootMargin: '-30% 0px -65% 0px' });
             links.forEach(a => io.observe(document.querySelector(a.hash)));
         }
         document.querySelectorAll('#famous-places .place-card p').forEach(function (p) {
             p.classList.add('gp-clamp');
             if (p.scrollHeight <= p.clientHeight + 4) { p.classList.remove('gp-clamp'); return; }
             const b = document.createElement('button');
             b.type = 'button'; b.className = 'gp-more'; b.textContent = 'अधिक वाचा'; b.setAttribute('aria-expanded', 'false');
             b.addEventListener('click', function () {
                 const open = !p.classList.toggle('gp-clamp');
                 b.textContent = open ? 'कमी दाखवा' : 'अधिक वाचा'; b.setAttribute('aria-expanded', open);
             });
             p.after(b);
         });
     })();
 </script>
 </body>

 </html>
