 @extends('website.layout.header')

 @section('content')

     <!-- Carousel -->
         <div class="gp-hero">
             <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                 <div class="carousel-inner">
                     @foreach ($slider as $i => $data)
                         <div class="carousel-item @if ($i == 0) active @endif" style="--photo: url('{{ asset('storage/' . ($data->photo ?? 'default.jpg')) }}')"><img @if ($i > 0) loading="lazy" @endif
                                 src="{{ asset('storage/' . ($data->photo ?? 'default.jpg')) }}" class="d-block w-100"
                                 alt=""></div>
                     @endforeach
                 </div>
                 @if ($slider->count() > 1)
                     <div class="carousel-indicators">
                         @foreach ($slider as $i => $data)
                             <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="{{ $i }}" @if ($i == 0) class="active" aria-current="true" @endif aria-label="छायाचित्र {{ $i + 1 }}"></button>
                         @endforeach
                     </div>
                 @endif
                 <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                     <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Prev</span>
                 </button>
                 <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                     <span class="carousel-control-next-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Next</span>
                 </button>
             </div>
             <div class="gp-hero-overlay">
                 <div class="gp-hero-text">
                     <p class="gp-hero-eyebrow">{{ $navbar->address ?? '' }}</p>
                     <h1>{{ $navbar->name ?? 'Website Name' }}
                         <span>{{ $welcomenote->title ?? 'Welcome' }}</span>
                     </h1>
                     <p class="gp-hero-sub">{{ $navbar->footer_desc ?? '' }}</p>
                     <div class="gp-hero-btns">
                         <a class="gp-btn gp-btn-light" href="#dakhala"><i class="gp-i icon-file-text" aria-hidden="true"></i> दाखला अर्ज <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         <a class="gp-btn gp-btn-ghost" href="#contact"><i class="gp-i icon-message-circle" aria-hidden="true"></i> संपर्क / तक्रार</a>
                     </div>
                     <a class="gp-hero-link" href="#news"><i class="gp-i icon-megaphone" aria-hidden="true"></i> अभियान पहा</a>
                 </div>
             </div>
         </div>

         <script>
             /* slider: pictures of an unusual shape or small size are shown whole instead of filling the section */
             document.querySelectorAll('#mainCarousel .carousel-item img').forEach(function (img) {
                 function shape() {
                     var r = img.naturalWidth / img.naturalHeight;
                     img.parentNode.classList.toggle('gp-whole', r < 1.2 || r > 2.4 || img.naturalWidth < 640);
                 }
                 if (img.complete && img.naturalWidth) shape(); else img.addEventListener('load', shape);
             });
         </script>

     <!-- Counts of what is on this page (existing data) -->
     <div class="page-container gp-stats">
         <a href="#committee_members"><i class="gp-i icon-users" aria-hidden="true"></i><span><b>{{ $officerData->count() + $sadsyaAll->count() }}</b> पदाधिकारी</span></a>
         <a href="#news"><i class="gp-i icon-megaphone" aria-hidden="true"></i><span><b>{{ $AbhiyanAll->count() }}</b> अभियान</span></a>
         <a href="#schemes"><i class="gp-i icon-landmark" aria-hidden="true"></i><span><b>{{ $yojna_all->count() }}</b> शासकीय योजना</span></a>
         <a href="{{ url('gallery/photos') }}"><i class="gp-i icon-images" aria-hidden="true"></i><span><b>{{ $photoCount }}</b> छायाचित्रे</span></a>
         <a href="{{ url('gallery/videos') }}"><i class="gp-i icon-film" aria-hidden="true"></i><span><b>{{ $videoCount }}</b> व्हिडिओ</span></a>
     </div>

     <div class="page-container">
         <!-- Marquee -->
         <div class="mb-3 marquee-wrap" data-aos="fade-up">
             <div class="gp-ticker">
                 <div class="gp-ticker-label"><i class="gp-i icon-megaphone" aria-hidden="true"></i> ताजी बातमी</div>
                 <div class="flex-grow-1 overflow-hidden">
                     <div id="marqueeText" class="marquee"><span
                             class="section-title">{{ $marquee ?? 'Scrolling News' }}</span>
                     </div>
                 </div>
                 <div class="gp-ticker-btn">
                     <button id="marqueeToggle" aria-label="बातमी थांबवा / सुरू करा" class="btn btn-sm btn-primary" onclick="toggleMarquee()">⏸</button>
                 </div>
             </div>
         </div>
     </div>
     <!-- page-container -->
     <!-- Main content -->
     <main class="page-container">
         <!-- Welcome -->
         <div class="gp-team">
             <span class="gp-eyebrow">ग्रामपंचायत</span>
             <h2 class="section-title">पदाधिकारी व अधिकारी</h2>
             @if ($stateLeaders->count())
                 <section id="state-leaders" class="card-section gp-plain" data-aos="fade-up">
                     <h3 class="gp-group"><span>राज्य</span></h3>
                     <div class="gp-members">
                         @foreach ($stateLeaders as $leader)
                             <div class="gp-member">
                                 @if ($leader->photo)
                                     <img loading="lazy" src="{{ asset('storage/' . $leader->photo) }}" alt="{{ $leader->name }}">
                                 @else
                                     <span class="gp-nophoto"><i class="gp-i icon-user" aria-hidden="true"></i></span>
                                 @endif
                                 <h4>{{ $leader->name }}</h4>
                                 <span class="gp-role">{{ $leader->designation }}</span>
                             </div>
                         @endforeach
                     </div>
                 </section>
             @endif
         <section id="committee_members" class="card-section gp-plain" data-aos="fade-up">
             <h3 class="gp-group"><span>समिती सदस्य तपशील</span></h3>
             <div id="places_new">
                 <div class="gp-members gp-more-list" data-step="10">
                     @foreach ($sadsyaAll as $i => $sadsya)
                         <div class="gp-member">
                             @if ($sadsya->photo)
                                 <img loading="lazy" src="{{ asset('storage/' . $sadsya->photo) }}" alt="{{ $sadsya->name ?? 'name' }}">
                             @else
                                 <span class="gp-nophoto"><i class="gp-i icon-user" aria-hidden="true"></i></span>
                             @endif
                             <h4>{{ $sadsya->name ?? 'name' }}</h4>
                             <span class="gp-role">{{ $sadsya->designation ?? 'designation' }}</span>
                             @if (!empty($sadsya->mobile) && $sadsya->email != '0000000')
                                 <span class="gp-reach"><i class="gp-i icon-phone" aria-hidden="true"></i> {{ $sadsya->mobile }}</span>
                             @endif
                             @if (!empty($sadsya->email) && $sadsya->email != 'dummy@gmail.com')
                                 <span class="gp-reach gp-mail"><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{!! str_replace('@', '<wbr>@', e($sadsya->email)) !!}</span></span>
                             @endif
                         </div>
                     @endforeach
                 </div>
             </div>
         </section>

         <section id="officers_details" class="card-section gp-plain" data-aos="fade-up">
             <h3 class="gp-group"><span>अधिकाऱ्यांचा संपर्क तपशील</span></h3>
             <div id="officer-photos">
                 <div class="gp-members gp-more-list" data-step="10">
                     @foreach ($officerData as $i => $officer)
                         <div class="gp-member">
                             @if ($officer->photo)
                                 <img loading="lazy" src="{{ asset('storage/' . $officer->photo) }}" alt="{{ $officer->name ?? 'name' }}">
                             @else
                                 <span class="gp-nophoto"><i class="gp-i icon-user" aria-hidden="true"></i></span>
                             @endif
                             <h4>{{ $officer->name ?? 'name' }}</h4>
                             <span class="gp-role">{{ $officer->designation ?? 'designation' }}</span>
                             @if (!empty($officer->mobile) && $officer->email != '0000000')
                                 <span class="gp-reach"><i class="gp-i icon-phone" aria-hidden="true"></i> {{ $officer->mobile }}</span>
                             @endif
                             @if (!empty($officer->email) && $officer->email != 'dummy@gmail.com')
                                 <span class="gp-reach gp-mail"><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{!! str_replace('@', '<wbr>@', e($officer->email)) !!}</span></span>
                             @endif
                         </div>
                     @endforeach
                 </div>
             </div>
         </section>
         </div>

         <section id="welcome" class="card-section gp-plain" data-aos="fade-up">
             @php($gpPhoto = $famouslocations->last()->photo ?? $slider->first()->photo ?? null)
             <div class="{{ $gpPhoto ? 'gp-welcome' : '' }}">
                 <div>
                     <span class="gp-eyebrow">आमचे गाव</span>
                     <h2 class="section-title">{{ $welcomenote->title ?? 'Welcome' }}</h2>
                     <div class="gp-richtext">
                         @if (!empty($welcomenote) && !empty($welcomenote->content))
                             {!! $welcomenote->content !!}
                         @else
                             <p>No welcome note available.</p>
                         @endif
                     </div>
                     <div class="gp-btn-row">
                         <a class="gp-btn gp-btn-navy" href="#famous-places">अधिक माहिती <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         <a class="gp-btn gp-btn-line" href="#committee_members"><i class="gp-i icon-users" aria-hidden="true"></i> पदाधिकारी</a>
                     </div>
                 </div>
                 @if ($gpPhoto)
                     <div class="gp-frame"><img class="gp-welcome-img" loading="lazy" src="{{ asset('storage/' . $gpPhoto) }}" alt=""></div>
                 @endif
             </div>
         </section>

         <div class="gp-split gp-split-wide">
         <section id="news" class="card-section" data-aos="fade-up">
             <div class="gp-card-head"><i class="gp-i icon-megaphone" aria-hidden="true"></i><div class="section-title">अभियान</div></div>
             <ul class="gp-notices gp-more-list" data-step="6">
                 @foreach ($AbhiyanAll as $i => $sadsya)
                     <li>
                         <span class="gp-date"><b>{{ date('d', strtotime($sadsya->abhiyan_date ?? '1970-01-01')) }}</b>{{ date('M Y', strtotime($sadsya->abhiyan_date ?? '1970-01-01')) }}</span>
                         <span>{{ $sadsya->abhiyan_name ?? 'abhiyan_name' }}</span>
                     </li>
                 @endforeach
             </ul>
         </section>

         <section id="mopr" class="card-section" data-aos="fade-up">
             <div class="container">
                 <!-- Section Title -->
                 <div class="gp-card-head"><i class="gp-i icon-external-link" aria-hidden="true"></i><div class="section-title">महत्वाच्या लिंक</div></div>
                 <div class="accordion" id="moprAccordion">
                     <!-- शासकीय संकेतस्थळे (नेहमी दिसतात) -->
                     <div class="accordion-item">
                         <div class="accordion-body">
                             <div class="row g-4">
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">भारत सरकार</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://www.india.gov.in/" target="_blank" rel="noopener" aria-label="भारत सरकार">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">महाराष्ट्र शासन</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://www.maharashtra.gov.in/" target="_blank" rel="noopener" aria-label="महाराष्ट्र शासन">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">ग्रामीण विकास व पंचायतराज विभाग</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://rdd.maharashtra.gov.in/" target="_blank" rel="noopener" aria-label="ग्रामीण विकास व पंचायतराज विभाग">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">जिल्हाधिकारी कार्यालय</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://nashik.gov.in/" target="_blank" rel="noopener" aria-label="जिल्हाधिकारी कार्यालय">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">विधायन आयुक्त कार्यालय</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://www.legislative.maharashtra.gov.in/" target="_blank" rel="noopener" aria-label="विधायन आयुक्त कार्यालय">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">नाशिक पोलीस</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://nashikcitypolice.gov.in/" target="_blank" rel="noopener" aria-label="नाशिक पोलीस">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">आपले सरकार सेवा</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://aaplesarkar.mahaonline.gov.in/en" target="_blank" rel="noopener" aria-label="आपले सरकार सेवा">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                                 <div class="col-12 place-card">
                                     <div class="overlay">
                                         <h2 class="one_rem">महा DBT</h2>
                                         <a class="one_rem info btn btn-primary btn-sm mt-2" href="https://mahadbt.maharashtra.gov.in/login/login" target="_blank" rel="noopener" aria-label="महा DBT">इथे क्लिक करा</a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- एम ओपी आर -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr1">
                             <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr1" aria-expanded="false" aria-controls="collapseMopr1">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> एम ओपी आर
                             </button>
                         </h2>
                         <div id="collapseMopr1" class="accordion-collapse collapse show" aria-labelledby="headingMopr1"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <!-- GPDP -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">जीपीडीपी</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://gpdp.nic.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- पंचायत निर्णय पोर्टलसभा -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">पंचायत निर्णय पोर्टलसभा</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://meetingonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- India@75 -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">India@75</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://indiaat75.nic.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- LGD -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">एल जी डी</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://lgdirectory.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- ऑडिट ऑनलाइन -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">ऑनलाइन लेखा परीक्षा</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://auditonline.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- नागरिक चार्टर -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">नागरिक चार्टर</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://panchayatcharter.nic.in/#/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- ग्राम ऊर्जा स्वराज -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">ग्राम ऊर्जा स्वराज</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://egramswaraj.gov.in/urjaDashboard.do"
                                                     target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- सर्विस प्लस -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">सर्विस प्लस</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://serviceonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- प्रशिक्षण प्रबंधन -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">प्रशिक्षण प्रबंधन</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://trainingonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- आरजीएसए -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">आरजीएसए</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://rgsa.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- पंचायत पुरस्कार -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">पंचायत पुरस्कार</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="http://panchayataward.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr2">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr2" aria-expanded="false" aria-controls="collapseMopr2">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान
                             </button>
                         </h2>
                         <div id="collapseMopr2" class="accordion-collapse collapse" aria-labelledby="headingMopr2"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://www.umed.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- स्वच्छ भारत अभियान -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr3">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr3" aria-expanded="false" aria-controls="collapseMopr3">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> स्वच्छ भारत अभियान
                             </button>
                         </h2>
                         <div id="collapseMopr3" class="accordion-collapse collapse" aria-labelledby="headingMopr3"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">स्वच्छ भारत अभियान</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://swachhbharatmission.ddws.gov.in/" target="_blank">इथे
                                                     क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr4">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr4" aria-expanded="false" aria-controls="collapseMopr4">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना
                             </button>
                         </h2>
                         <div id="collapseMopr4" class="accordion-collapse collapse" aria-labelledby="headingMopr4"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://nregastrep.nic.in/netnrega/homestciti.aspx?state_code=18&state_name=MAHARASHTRA&lflag=eng&labels=labels"
                                                     target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- प्रधान मंत्री आवास योजना-ग्रामीण -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr5">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr5" aria-expanded="false" aria-controls="collapseMopr5">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> प्रधान मंत्री आवास योजना-ग्रामीण
                             </button>
                         </h2>
                         <div id="collapseMopr5" class="accordion-collapse collapse" aria-labelledby="headingMopr5"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">प्रधान मंत्री आवास योजना-ग्रामीण</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://pmayg.dord.gov.in/netiayHome/Home.aspx" target="_blank">इथे
                                                     क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section>

         </div>
         <div class="gp-split">
         <section id="photo-gallery" class="card-section" data-aos="fade-up">
             <div class="row align-start">
                 <div class="col-lg-12">
                     <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                         <div class="gp-card-head gp-tile"><i class="gp-i icon-image" aria-hidden="true"></i><div class="section-title">छायाचित्र प्रदर्शनी</div></div>
                         @if ($photoCount > $gallay_photos->count())
                             <a href="{{ url('gallery/photos') }}" class="gp-all">सर्व छायाचित्रे पहा ({{ $photoCount }}) <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         @endif
                     </div>
                     <div class="row">
                         @foreach ($gallay_photos as $i => $gallay_photo)
                             <div class="col-lg-3 col-md-4 col-6 mb-4 gp-media-card">
                                 <h6 class="mt-2">{{ $gallay_photo->name ?? 'शीर्षक उपलब्ध नाही' }}</h6>
                                 <div class="photo-wrapper">
                                     <img loading="lazy" src="{{ asset('storage/' . ($gallay_photo->attachment ?? 'default.jpg')) }}"
                                         class="galarysetting img-fluid rounded shadow-sm cursor-pointer"
                                         alt="{{ $gallay_photo->name ?? 'name of image' }}" data-bs-toggle="modal"
                                         data-bs-target="#photoModal"
                                         data-bs-image="{{ asset('storage/' . ($gallay_photo->attachment ?? 'default.jpg')) }}">
                                 </div>
                             </div>
                         @endforeach
                     </div>
                 </div>
             </div>
         </section>

         <section id="video-gallery" class="card-section" data-aos="fade-up">
             <div class="row align-start">
                 <div class="col-lg-12">
                     <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                         <div class="gp-card-head gp-tile"><i class="gp-i icon-play" aria-hidden="true"></i><div class="section-title">चलतचित्र प्रदर्शनी</div></div>
                         @if ($videoCount > $gallay_videos->count())
                             <a href="{{ url('gallery/videos') }}" class="gp-all">सर्व व्हिडिओ पहा ({{ $videoCount }}) <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         @endif
                     </div>
                     <div class="row">
                         @foreach ($gallay_videos as $i => $gallay_video)
                             <div class="col-lg-4 col-sm-6 mb-4 gp-media-card">
                                 <h6 class="mt-2">{{ $gallay_video->name ?? 'शीर्षक उपलब्ध नाही' }}</h6>
                                 <div class="video-wrapper text-center">
                                     <video controls preload="metadata" class="w-100 rounded shadow-sm mb-2">
                                         <source
                                             src="{{ asset('storage/' . ($gallay_video->attachment ?? 'default.mp4')) }}"
                                             type="video/mp4">
                                         Your browser does not support the video tag.
                                     </video>

                                 </div>
                             </div>
                         @endforeach
                     </div>
                 </div>
             </div>
         </section>

         </div>

         <!-- Modal -->
         <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
             <div class="modal-dialog modal-dialog-centered modal-lg">
                 <div class="modal-content bg-transparent border-0 shadow-none">
                     <div class="modal-header border-0">
                         <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="modal-body text-center p-0">
                         <img loading="lazy" id="modalImage" src="" class="img-fluid rounded shadow" alt="preview">
                     </div>
                 </div>
             </div>
         </div>

        <!-- Dakhala Form Section -->
        <section id="dakhala" class="card-section" >
            <div class="section-title gp-center">विवीध दाखल्यासांठी अर्ज सुविधा</div>

            @if (session('dakhala_success'))
                <div class="alert alert-success">{{ session('dakhala_success') }}</div>
            @endif

            @if (session('dakhala_error'))
                <div class="alert alert-danger">{{ session('dakhala_error') }}</div>
            @endif

            @if ($errors->dakhala->any())
                 <div class="alert alert-danger">
                     @foreach ($errors->dakhala->all() as $message)
                         <div>{{ $message }}</div>
                     @endforeach
                 </div>
                 <script>window.addEventListener('load', function () { document.getElementById('dakhala').scrollIntoView(); });</script>
             @endif

            <form action="{{ route('dakhala.store') }}" method="POST" class="gp-form">
                @csrf

                <div class="gp-form-group">
                <div class="gp-form-head"><span>१</span> अर्जदाराची माहिती</div>
                <div class="gp-form-grid">
                <!-- मोबाईल नंबर -->
                <div class="mb-3">
                    <label class="form-label" for="gp-d-mobile_no">अर्जदाराचा मोबाइल क्रमांक/ WhatsApp क्रमांक</label>
                    <input type="tel" 
                        name="mobile_no" id="gp-d-mobile_no" value="{{ $errors->dakhala->any() ? old('mobile_no') : '' }}" 
                        class="form-control" 
                        placeholder="आपला १० अंकी मोबाईल नंबर टाका" 
                        pattern="[6-9][0-9]{9}" 
                        maxlength="10" 
                        required>
                </div>
                <!-- अर्जदाराचे नाव -->
                <div class="mb-3">
                    <label class="form-label" for="gp-d-applicant_name">अर्जदाराचे नाव</label>
                    <input type="text" name="applicant_name" id="gp-d-applicant_name" value="{{ old('applicant_name') }}" maxlength="255" class="form-control" placeholder="अर्जदाराचे पूर्ण नाव" required>
                </div>

                <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-applicant_email">अर्जदाराचा मेल आयडी</label>
                    <input type="email" name="applicant_email" id="gp-d-applicant_email" value="{{ old('applicant_email') }}" maxlength="255" class="form-control" placeholder="अर्जदाराचा मेल आयडी" required>
                </div>

                </div>
                </div>
                <div class="gp-form-group">
                <div class="gp-form-head"><span>२</span> दाखल्याची माहिती</div>
                <div class="gp-form-grid">
                <!-- अर्जावर छापायचे नाव -->
                <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-print_name">अर्जावर छापायचे नाव</label>
                    <input type="text" name="print_name" id="gp-d-print_name" value="{{ old('print_name') }}" maxlength="255" class="form-control" placeholder="अर्जावर छापायचे नाव" required>
                </div>

                <!-- पत्ता -->
                <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-address">पूर्ण पत्ता/ अर्ज संदर्भातील माहिती</label>
                    <textarea name="address" id="gp-d-address" maxlength="255" class="form-control" rows="4" placeholder="आपला पूर्ण पत्ता/ अर्ज संदर्भातील माहिती येथे लिहा" required>{{ old('address') }}</textarea>
                </div>

                <!-- दाखल्याचा प्रकार -->
                <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-certificate_type">दाखल्याचा प्रकार निवडा</label>
                    <select name="certificate_type" id="gp-d-certificate_type" class="form-select" required>
                        <option value="">-- निवडा --</option>
                        <option value="Birth_Certificate" @selected(old('certificate_type') === 'Birth_Certificate')>जन्म दाखला</option>
                        <option value="Death_Certificate" @selected(old('certificate_type') === 'Death_Certificate')>मृत्यू दाखला</option>
                        <option value="Marriage_Certificate" @selected(old('certificate_type') === 'Marriage_Certificate')>विवाह दाखला</option>
                        <option value="Daridrya_Resha_Certificate" @selected(old('certificate_type') === 'Daridrya_Resha_Certificate')>दारिद्र्य रेषा दाखला</option>
                        <option value="Niradhar_Certificate" @selected(old('certificate_type') === 'Niradhar_Certificate')>निराधार  दाखला</option>
                        <option value="Namuna_No_8_Certificate" @selected(old('certificate_type') === 'Namuna_No_8_Certificate')>न.न. 8 उतारा</option>
                        <option value="Namuna_No_9_Certificate" @selected(old('certificate_type') === 'Namuna_No_9_Certificate')>न.न. 9 उतारा</option>
                        <option value="Gram_Panchayat_Yene_Baki_Nahi_Certificate" @selected(old('certificate_type') === 'Gram_Panchayat_Yene_Baki_Nahi_Certificate')>ग्रामपंचायत येणे बाकी नसल्याबाबत दाखला</option>
                        <option value="Rahiwasi_Certificate" @selected(old('certificate_type') === 'Rahiwasi_Certificate')>रहिवासी दाखला</option>
                        <option value="Other_Certificate" @selected(old('certificate_type') === 'Other_Certificate')>इतर हमीपत्र नमुने</option>
                    </select>
                </div>

                </div>
                </div>
                <!-- सबमिट बटण -->
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">सबमिट करा</button>
                </div>
            </form>
        </section>

        <!-- Mahitii -->
         <section id="mahiti" class="card-section gp-plain" >
             <div class="section-title gp-center">वीवीध विभागांची  माहिती PDF/imeges स्वरूपातील</div>
             @if (count($pdf_all))
                 <div class="gp-services gp-more-list" data-step="9">
                     @foreach ($pdf_all as $i => $pdfview)
                         <div class="gp-service">
                             <div class="gp-service-head"><i class="gp-i icon-file-text" aria-hidden="true"></i><h4>{{ $pdfview->name ?? 'Yojna name' }}</h4></div>
                             @if($pdfview->type_attachment == 'pdf')
                                 <a href="{{ asset('storage/' . $pdfview->attachment) }}" target="_blank" class="gp-service-btn">PDF उघडा / डाउनलोड करा <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                             @endif
                         </div>
                     @endforeach
                 </div>
            @else
            माहिती मिळाली नाही

             @endif
         </section>

         <!-- Schemes -->
         <section id="schemes" class="card-section gp-plain" data-aos="fade-up">
             <div class="section-title gp-center">शासकीय योजना</div>
             <div class="gp-services gp-more-list" data-step="9">
                 @foreach ($yojna_all as $i => $yojna)
                     <div class="gp-service">
                         <div class="gp-service-head"><i class="gp-i icon-landmark" aria-hidden="true"></i><h4>{{ $yojna->name ?? 'Yojna name' }}</h4></div>
                         @if ($yojna->type_attachment == 'Image')
                             <img loading="lazy" src="{{ asset('storage/' . ($yojna->attachment ?? 'default.jpg')) }}" alt="{{ $yojna->name ?? 'image name' }}">
                         @elseif($yojna->type_attachment == 'Link')
                             <a class="gp-service-btn" href="{{ $yojna->attachment_link ?? 'image name' }}" target="_blank">इथे क्लिक करा <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         @elseif($yojna->type_attachment == 'PDF')
                             <a href="{{ asset('storage/' . $yojna->attachment) }}" target="_blank" class="gp-service-btn">PDF उघडा / डाउनलोड करा <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         @endif
                     </div>
                 @endforeach
             </div>
         </section>

         <!-- Places -->
         <section id="famous-places" class="card-section" data-aos="fade-up">
             <div class="container">
                 <div class="section-title gp-center">प्रसिद्ध स्थळे</div>
                 <div class="row g-4 places">
                     @foreach ($famouslocations as $i => $locations)
                         <div
                             class="col-12 col-sm-6 col-lg-4 d-flex flex-column align-items-center text-center place-card">
                             <img loading="lazy" src="{{ asset('storage/' . ($locations->photo ?? 'default.jpg')) }}"
                                 alt="{{ $locations->name ?? 'image name' }}"
                                 class="img-fluid rounded mb2"><strong>{{ $locations->name ?? 'Short Description' }}</strong>
                             <p>{{ $locations->desc ?? 'Description' }}
                             </p>
                         </div>
                     @endforeach

                 </div>
             </div>
         </section>

         <!-- Contact form -->
         <section id="contact" class="card-section" data-aos="fade-up">
             <div class="section-title">संपर्क/तक्रारी </div>

             @if (session('success'))
                 <div class="alert alert-success">{{ session('success') }}</div>
             @endif

             @if ($errors->contact->any())
                 <div class="alert alert-danger">
                     @foreach ($errors->contact->all() as $message)
                         <div>{{ $message }}</div>
                     @endforeach
                 </div>
                 <script>window.addEventListener('load', function () { document.getElementById('contact').scrollIntoView(); });</script>
             @endif

             <div class="gp-contact">
             <form action="{{ route('frontwebsitecontact.store') }}" method="POST">
                 @csrf
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-name">नाव</label>
                     <input type="text" name="name" id="gp-c-name" value="{{ old('name') }}" maxlength="255" class="form-control" placeholder="नाव" required>
                 </div>
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-email">ईमेल</label>
                     <input type="email" name="email" id="gp-c-email" value="{{ old('email') }}" maxlength="255" class="form-control" placeholder="ईमेल" required>
                 </div>
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-message">संदेश</label>
                     <textarea name="message" id="gp-c-message" maxlength="1000" class="form-control" rows="3" placeholder="संदेश" required>{{ old('message') }}</textarea>
                 </div>
                 <div class="mb-3">
                         <label class="form-label" for="gp-c-mobile_no">मोबाईल नंबर</label>
                         <input type="tel" 
                        name="mobile_no" id="gp-c-mobile_no" value="{{ $errors->contact->any() ? old('mobile_no') : '' }}" 
                        class="form-control" 
                        placeholder="आपला १० अंकी मोबाईल नंबर टाका" 
                        pattern="[0-9]{10}" 
                        maxlength="10" 
                        required>
                 </div>
                 <button type="submit" class="btn btn-primary">पाठवा</button>
             </form>
                 <div class="gp-address">
                     <h3>{{ $navbar->name ?? 'पंचायत समिती' }}</h3>
                     <p><i class="gp-i icon-map-pin" aria-hidden="true"></i> <span>{{ $navbar->address ?? '' }}</span></p>
                     @if (!empty($navbar->email_id) && $navbar->email_id != 'dummy@gmail.com')
                         <p><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{{ $navbar->email_id }}</span></p>
                     @endif
                     @if (!empty($navbar->contact_number) && $navbar->contact_number != '0000000')
                         <p><i class="gp-i icon-phone" aria-hidden="true"></i> <span>{{ $navbar->contact_number }}</span></p>
                     @endif
                 </div>
             </div>
         </section>

         <!-- Map Section -->
         <section id="map" class="card-section" data-aos="fade-up">
             <div class="section-title gp-center">स्थानिक नकाशा</div>
             <div id="leafletMap"
                 style="width:100%;height:300px;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
             </div>
         </section>
     @endsection
