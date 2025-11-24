@extends('layouts.app')

@section('content')

    @auth
        @if (session('show_welcome'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="welcomeAlert"
                 style="position: fixed; bottom: 0; right: 0; width: 400px; z-index: 1000;">
                Welkom terug, {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('show_latestAnnouncement') && Auth::user()->role !== 'owner')
            @php
                $announcement = \App\Models\announcements::latest()->first();

                \Carbon\Carbon::setLocale('nl');

                $created = \Carbon\Carbon::parse($announcement->created_at);
                $now = \Carbon\Carbon::now();
                $difference = $created->isToday() ? 'vandaag gepost' : $created->diffForHumans();
            @endphp

            <div class="alert alert-primary alert-dismissible fade show" role="alert" id="announcement"
                 style="width: 50rem; padding: 1.25rem; border-radius: 0.5rem; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); position: fixed; bottom: 0; left: 0; z-index: 1050;">

                <div class="d-flex flex-column">
                    <h5 class="card-title text-capitalize mb-2">{{ $announcement->title }}</h5>
                    <p class="card-text mb-2">{{ $announcement->content }}</p>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>Bedrijfs leider</span>
                        <span>{{ $difference }}</span>
                    </div>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="position: absolute; top: 0.5rem; right: 0.5rem;"></button>
            </div>
        @endif
    @endauth

    <div class="banner">
        <h1>Welkom<br>bij Edele Ros!</h1>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 main">

                <img src="{{ asset('images/paardrijschool.jpg') }}" alt="Edele Ros" class="img-fluid">

                <article>
                    <header class="title">De paardrijschool Edele Ros</header>
                    <div>
                        <h3 class="heading">Ontdek, Leer en Groei met de paarden van Edele Ros!</h3>
                        <p>Bij manege Het Edele Ros geloven we dat paardrijden een verrijkende ervaring is voor
                            iedereen. Onze aanpak is gericht op het creëren van een band tussen ruiter en paard, waarbij
                            vertrouwen en wederzijds respect centraal staan.</p>
                        <p>We moedigen ruiters aan om niet alleen hun rijtechniek te verbeteren, maar ook hun
                            fundamentele kennis over paarden te vergroten. Theorie over verzorging, training en gedrag
                            is minstens zo belangrijk als de ervaring in het zadel. Grondwerk versterkt de band met je
                            paard, bouwt respect en vertrouwen op, en vormt de basis voor een duurzame samenwerking.</p>

                        <h4 class="subheading">Specialistische Begeleiding</h4>
                        <p>Onze vier ervaren instructeurs zijn gespecialiseerd in het geven van paardrijlessen aan
                            mensen met een fysieke beperking. Zij beschikken over de kennis en expertise om lessen op
                            maat aan te bieden.</p>
                        <p>We bieden lessen in verschillende disciplines, waaronder springen en dressuur. Daarnaast
                            kunnen leerlingen bij ons examen doen voor een officieel paardrijcertificaat.</p>
                        <p>Onze begeleiding is persoonlijk en aandachtig, met focus op veiligheid, zelfvertrouwen en
                            plezier in het paardrijden voor elke individuele ruiter.</p>

                        <center>
                            <hr>
                        </center>

                        <h4 class="subheading">Onze Instructeurs</h4>
                        <center>
                            <div id="instructor_carousel_controls" class="carousel slide instructor_carousels"
                                 data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <div class="instructor_carousel">
                                            <img src="{{ asset('images/instructors/eva.jpg') }}" class="d-block">
                                            <div class="instructor_carousel_content">
                                                <div><b>Eva</b></div>
                                                <div><b>Specialisatie:</b> Dressuur & Beginnersbegeleiding<br></div>
                                                <div><b>Ervaring:</b> 12 jaar<br></div>
                                                <div><b>Beschrijving:</b> Eva is gespecialiseerd in het begeleiden van
                                                    beginnende ruiters en dressuurlessen. Met haar geduldige aanpak en
                                                    duidelijke instructies helpt ze iedere ruiter zich zelfverzekerd te
                                                    voelen in het zadel. Ze heeft bijzondere aandacht voor de
                                                    basisvaardigheden en een correcte zit.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <div class="instructor_carousel">
                                            <img src="{{ asset('images/instructors/bram.jpg') }}" class="d-block">
                                            <div class="instructor_carousel_content">
                                                <div><b>Bram</b></div>
                                                <div><b>Specialisatie:</b> Springlessen & Gevorderde ruiters<br></div>
                                                <div><b>Ervaring:</b> 16 jaar<br></div>
                                                <div><b>Beschrijving:</b> Bram is onze enthousiaste springinstructeur
                                                    met ervaring in wedstrijdomgeving. Hij motiveert ruiters om hun
                                                    grenzen te verleggen op een veilige manier. Zijn lessen zijn
                                                    dynamisch en gericht op techniek en vertrouwen opbouwen.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <div class="instructor_carousel">
                                            <img src="{{ asset('images/instructors/sophie.jpg') }}" class="d-block">
                                            <div class="instructor_carousel_content">
                                                <div><b>Sophie</b></div>
                                                <div><b>Specialisatie:</b> Jeugdlessen & Certificatietraining<br></div>
                                                <div><b>Ervaring:</b> 8 jaar<br></div>
                                                <div><b>Beschrijving:</b> Sophie heeft een natuurlijke affiniteit met
                                                    kinderen en jongeren. Ze maakt paardrijles leuk en educatief, met
                                                    speciale aandacht voor examentraining. Haar creatieve lessen zorgen
                                                    voor lachende gezichten in de manege.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <div class="instructor_carousel">
                                            <img src="{{ asset('images/instructors/lisa.jpg') }}" class="d-block">
                                            <div class="instructor_carousel_content">
                                                <div><b>Lisa</b></div>
                                                <div><b>Specialisatie:</b> Dressuur & Jonge ruiters<br></div>
                                                <div><b>Ervaring:</b> 10 jaar<br></div>
                                                <div><b>Beschrijving:</b> Lisa is een geduldige en inspirerende
                                                    instructrice die zich richt op dressuurtechniek en het begeleiden
                                                    van jonge ruiters. Haar lessen zijn gestructureerd, motiverend en
                                                    afgestemd op individuele groei en plezier in het rijden.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                        data-bs-target="#instructor_carousel_controls" data-bs-slide="prev">
                                    <span class="carousel_control_icon">&#x276E;</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                        data-bs-target="#instructor_carousel_controls" data-bs-slide="next">
                                    <span class="carousel_control_icon">&#x276F;</span>
                                </button>
                            </div>
                            <hr>
                        </center>

                        <center class="avatar">
                            <div>
                                <img src="{{ asset('images/pieter.jpg') }}" alt="Avatar" class="img-fluid">
                                <div class="someone_says">“Geloof in mogelijkheden, niet in beperkingen. Onze manege
                                    bewijst dat paardrijden voor iedereen toegankelijk kan zijn.”
                                </div>
                                <div class="someone">—— Pieter Jansen, eigenaar</div>
                            </div>
                            <hr>
                        </center>

                        <h4 class="subheading">Angst bij het paardrijden?</h4>
                        <p>Bij manege Het Edele Ros begrijpen we dat paardrijden soms angst kan oproepen, vooral voor
                            beginners of mensen met een fysieke beperking. Onze ervaren instructeurs zijn
                            gespecialiseerd in het begeleiden van angstige ruiters met veel geduld en begrip.</p>
                        <p>We werken met rustige, goed getrainde paarden en bouwen de lessen langzaam op in uw eigen
                            tempo. U leert eerst vertrouwen opbouwen met het paard vanaf de grond, voordat u
                            daadwerkelijk gaat rijden. Onze methode is bewezen effectief voor het overwinnen van angst
                            en het ontwikkelen van zelfvertrouwen in het zadel.</p>

                        <center>
                            <video controls src="{{ asset('videos/wtf.mp4') }}" width="100%"></video>
                            <hr>
                        </center>

                        <h4 class="subheading">Onze Paarden</h4>
                        <p>Onze paarden zijn zorgvuldig geselecteerd en getraind om de perfecte partner te zijn voor
                            onze ruiters. Ze zijn geduldig, betrouwbaar en liefdevol in hun benadering.</p>
                        <p>Met onze 13 paarden - 2 hengsten, 5 ruinen en 6 merries - hebben we voor elke ruiter het
                            perfecte maatje. Elk paard heeft zijn eigen specialiteit, van rustige beginnerspaarden tot
                            meer ervaren paarden voor gevorderde ruiters. Onze dieren worden dagelijks verzorgd en
                            getraind om de beste begeleiding te bieden.</p>
                        <div class="horses">
                            <div class="horse">
                                <img src="{{ asset('images/golshi1.jpg') }}">
                                <p>Gold Ship</p>
                            </div>
                            <div class="horse">
                                <img src="{{ asset('images/golshi2.jpg') }}">
                                <p>Gold Ship</p>
                            </div>
                            <div class="horse">
                                <img src="{{ asset('images/golshi3.jpg') }}">
                                <p>Gold Ship</p>
                            </div>
                        </div>
                        <a href="{{ route('horses.index') }}" class="btn btn-primary" target="_blank"
                           style="float: right; background-color: rgb(211, 0, 0); border: none;">Bekijk alle paarden
                            &rarr;</a>
                        <br><br>
                        <center>
                            <hr>
                        </center>

                        <h4 class="subheading">Word Onderdeel van Onze Paardenfamilie</h4>
                        <p>Ben je klaar om te beginnen met paardrijden of wil je meer informatie over onze lessen?
                            Schrijf je vandaag nog in en ontdek de vreugde van paardrijden.</p>
                        <p>Neem contact met ons op via telefoon of e-mail, of bezoek onze manege voor een rondleiding.
                            We kijken ernaar uit om je te verwelkomen bij manege Het Edele Ros!</p>
                        <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2420.685700367396!2d5.0487147764501845!3d52.64759117209483!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c8a972c85a87f9%3A0xb143ff9c2570433!2sTalland%20College!5e0!3m2!1snl!2snl!4v1757590682741!5m2!1snl!2snl"
                                width="100%" height="450" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>

                        <center>
                            <hr>
                        </center>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <div class="footer">
        <div>
            Made by Laravel - &copy; 2025<br>
            <a href="{{ asset('pdfs/algemene_voorwaarden.pdf') }}" target="_blank">Algemene voorwaarden</a>
        </div>
    </div>

    <script>
        // Auto dismiss alert after 5 seconds
        setTimeout(function () {
            const alert = document.getElementById('welcomeAlert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('hide');
            }
        }, 5000);

        setTimeout(function () {
            const announcement = document.getElementById('announcement');
            if (announcement) {
                announcement.classList.remove('show');
                announcement.classList.add('hide');
            }
        }, 10000);
    </script>
@endsection
