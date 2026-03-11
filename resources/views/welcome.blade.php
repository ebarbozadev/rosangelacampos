<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Language" content="pt-BR">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no">
    <title>Rosângela G. Campos · Advocacia Previdenciária</title>
    <meta name="description" content="Especialista em Direito Previdenciário com atendimento online e presencial para todo o Brasil. Planejamento, recursos, revisões e defesa de benefícios negados pelo INSS.">
    <meta name="keywords" content="advocacia previdenciária, advogada INSS, aposentadoria, revisão de benefício, BPC LOAS, pensão por morte, auxílio doença, planejamento previdenciário, Ponta Grossa, Piraí do Sul, consultoria INSS online">
    <meta name="author" content="Rosângela G. Campos Advocacia Previdenciária">
    <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
    <meta name="theme-color" content="#111111">
    <meta name="application-name" content="Rosângela G. Campos">
    <meta name="apple-mobile-web-app-title" content="Rosângela G. Campos">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">

    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="26x26" href="{{ asset('images/favicon-26.png') }}">
    <link rel="icon" type="image/png" sizes="28x28" href="{{ asset('images/favicon-28.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon-64.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="canonical" href="https://advrosangelagcampos.com.br/">
    <link rel="alternate" href="https://advrosangelagcampos.com.br/" hreflang="pt-BR">

    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Rosângela G. Campos Advocacia Previdenciária">
    <meta property="og:title" content="Rosângela G. Campos · Advocacia Previdenciária">
    <meta property="og:description" content="Advogada dedicada exclusivamente ao Direito Previdenciário. Atendimento presencial em Ponta Grossa e online para o Brasil.">
    <meta property="og:url" content="https://advrosangelagcampos.com.br/">
    <meta property="og:image" content="https://advrosangelagcampos.com.br/images/hero-portrait.png">
    <meta property="og:image:alt" content="Retrato da Dra. Rosângela G. Campos">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Rosângela G. Campos · Advocacia Previdenciária">
    <meta name="twitter:description" content="Advogada dedicada exclusivamente ao Direito Previdenciário. Atendimento presencial em Ponta Grossa e online para o Brasil.">
    <meta name="twitter:image" content="https://advrosangelagcampos.com.br/images/hero-portrait.png">
    {{-- twitter:site pode ser definido quando o @handle estiver disponível --}}

    <link rel="preconnect" href="https://advrosangelagcampos.com.br" crossorigin>
    <link rel="preload" as="image" href="{{ asset('images/logo.png') }}">
    <link rel="preload" as="image" href="{{ asset('images/hero-portrait.png') }}">

    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": ["Organization", "LegalService"],
      "name": "Rosângela G. Campos Advocacia Previdenciária",
      "url": "https://advrosangelagcampos.com.br/",
      "logo": "https://advrosangelagcampos.com.br/images/logo.png",
      "image": "https://advrosangelagcampos.com.br/images/hero-portrait.png",
      "telephone": "+55 42 99960-9914",
      "email": "rosangelagoesdecampos@gmail.com",
      "priceRange": "R$",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Rua Souza Dantas, 618, Jardim Carvalho",
        "addressLocality": "Ponta Grossa",
        "addressRegion": "PR",
        "postalCode": "84015-102",
        "addressCountry": "BR"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": -25.0946,
        "longitude": -50.162
      },
      "areaServed": "Brazil",
      "openingHoursSpecification": [
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday"
          ],
          "opens": "09:00",
          "closes": "18:00"
        },
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": "Saturday",
          "opens": "09:00",
          "closes": "12:00",
          "description": "Atendimento mediante agendamento"
        }
      ],
      "hasMap": "https://www.google.com/maps/place/Rua+Souza+Dantas,+618+-+Jardim+Carvalho,+Ponta+Grossa+-+PR"
    }
    </script>
    @vite(['resources/css/app.css'])
    <style>
        html { scroll-behavior: smooth; }
        @media (max-width: 767px) {
            [data-animate] { transform: translateY(20px); }
            [data-animate="up"] { transform: translateY(20px); }
            [data-animate="left"] { transform: translateY(20px); }
            [data-animate="right"] { transform: translateY(20px); }
        }

        @media (min-width: 768px) {
            [data-animate] { transform: translateY(40px); }
            [data-animate="up"] { transform: translateY(40px); }
            [data-animate="left"] { transform: translateX(-50px); }
            [data-animate="right"] { transform: translateX(50px); }
        }

        [data-animate].is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        [data-delay="100"] { transition-delay: .1s; }
        [data-delay="200"] { transition-delay: .2s; }
        [data-delay="300"] { transition-delay: .3s; }
        [data-delay="400"] { transition-delay: .4s; }
        [data-delay="500"] { transition-delay: .5s; }
        [data-delay="600"] { transition-delay: .6s; }

        [x-cloak] { display: none !important; }

        /* Slick-style dots recolor to match brand */
        #depoimentos .slick-dots li button:before {
            color: #C5A059;
            opacity: .35;
        }
        #depoimentos .slick-dots li.slick-active button:before {
            opacity: 1;
            color: #C5A059;
        }
        #depoimentos .slick-dots {
            bottom: -18px;
        }
    </style>
</head>
<body class="font-sans text-gray-300 bg-[#111111] overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 opacity-60 blur-3xl">
        <div class="absolute -top-32 right-10 h-72 w-72 bg-[#C5A059]/40 rounded-full"></div>
        <div class="absolute bottom-0 left-0 h-64 w-64 bg-[#C5A059]/30 rounded-full"></div>
    </div>

    <header class="fixed w-full z-40 transition-all duration-300" x-data="{ scrolled: false, open:false }" x-init="() => { scrolled = (window.scrollY > 20); window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 }); }" :class="scrolled ? 'bg-[#111111] shadow-[0_4px_30px_rgba(0,0,0,0.5)] py-3' : 'bg-transparent py-6'">
        <div class="container mx-auto px-4 md:px-8 flex justify-between items-center">
            <a href="#" class="flex items-center gap-2 z-50 flex-shrink-0 group">
                <img src="{{ asset('images/logo.png') }}" alt="Dra. Rosângela Logo" class="h-10 w-auto object-contain group-hover:scale-105 transition-transform">
                <div class="flex flex-col min-w-0">
                    <span class="text-white font-serif font-bold text-base md:text-lg leading-none tracking-wide whitespace-nowrap">ROSÂNGELA G. CAMPOS</span>
                    <span class="text-[#C5A059] text-[8px] md:text-[9px] tracking-[0.2em] font-bold mt-0.5">ADVOCACIA PREVIDENCIÁRIA ESPECIALIZADA</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center space-x-8 text-xs md:text-sm uppercase tracking-widest font-medium">
                @foreach (['Início'=>'#inicio','Serviços'=>'#servicos','Sobre'=>'#sobre','Depoimentos'=>'#depoimentos'] as $label=>$href)
                    <a href="{{ $href }}" class="text-gray-300 hover:text-[#C5A059] transition-colors">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="hidden lg:block">
                <a href="#contato" class="px-6 py-2.5 bg-[#C5A059] hover:bg-[#b08d4f] text-[#111111] font-bold text-sm uppercase tracking-wider rounded-full shadow-lg transition-transform hover:-translate-y-0.5">Fale Conosco</a>
            </div>

            <button class="lg:hidden text-white p-2 z-50 rounded-md" @click="open = !open">
                <span x-show="!open">☰</span>
                <span x-show="open">✕</span>
            </button>
        </div>

        <div class="fixed inset-0 bg-[#111111] z-40 lg:hidden flex flex-col justify-center items-center space-y-8 shadow-2xl transition-transform duration-300" x-show="open" x-transition>
            @foreach (['Início'=>'#inicio','Serviços'=>'#servicos','Sobre'=>'#sobre','Depoimentos'=>'#depoimentos'] as $label=>$href)
                <a href="{{ $href }}" @click="open=false" class="text-2xl font-serif font-bold text-white hover:text-[#C5A059] transition-colors">{{ $label }}</a>
            @endforeach
            <a href="#contato" @click="open=false" class="px-8 py-3 bg-[#C5A059] text-[#111111] font-bold rounded-full mt-4">Fale Conosco</a>
        </div>
    </header>

<main class="relative">
        <section id="inicio" class="relative min-h-screen pt-32 pb-20 md:pt-40 overflow-hidden bg-[#111111]">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-[#2a2315] via-[#111111] to-[#111111] opacity-60 pointer-events-none" aria-hidden="true"></div>

            <div class="container mx-auto px-4 md:px-8 h-full flex flex-col lg:flex-row items-center relative z-10">
                <div class="md:w-full lg:w-1/2 mb-16 md:mb-0 z-20 md:pr-10" data-animate>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 border border-[#C5A059]/40 bg-[#C5A059]/10 rounded-full text-xs font-bold uppercase tracking-widest text-[#C5A059] mb-8">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                        Especialista em INSS
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white leading-[1.1] mb-6">
                        Advogada
                        <br>
                        especializada em
                        <span class="text-[#C5A059] italic font-medium">Direito Previdenciário</span>
                    </h1>

                    <div class="space-y-3 text-gray-400 text-sm md:text-base mb-8 max-w-xl leading-relaxed">
                        <p>
                            Dra. Rosângela G. Campos é especialista em Direito Previdenciário com mais de 10 anos de atuação exclusiva, dedicada integralmente a defender seus clientes em todas as frentes, administrativa e judicialmente na área previdenciária.
                        </p>
                        <p>
                            Com três especializações na área e nota 5,0 ★ no Google, é referência em aposentadorias, revisão de benefícios e recuperação de direitos negados, tanto junto ao INSS quanto na Justiça Federal.
                        </p>
                        <p>
                            O que realmente diferencia a Dra. Rosângela é o cuidado com cada pessoa. Aqui você não é apenas mais um processo, você é ouvido, respeitado e acompanhado em cada etapa, do início ao resultado. Com escritório em Ponta Grossa, está sempre perto de quem precisa.
                        </p>
                        <p>📍 Atendimento presencial em Ponta Grossa e Piraí do Sul</p>
                        <p>💻 Atendimento on-line para todo o Brasil</p>
                        <p>Saiba mais sobre seus direitos. Entre em contato agora.</p>
                        <div class="flex flex-col sm:flex-row gap-3 text-gray-300 text-xs md:text-sm mt-3">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3 h-3 text-[#C5A059] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 21s-6-4.35-6-10a6 6 0 1 1 12 0c0 5.65-6 10-6 10Z"></path>
                                    <circle cx="12" cy="11" r="2"></circle>
                                </svg>
                                Presencial em Ponta Grossa e Piraí do Sul
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3 h-3 text-[#C5A059] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m12 2 8 4-8 4-8-4 8-4Z"></path>
                                    <path d="m4 10 8 4 8-4"></path>
                                    <path d="m4 18 8 4 8-4"></path>
                                </svg>
                                On-line para todo o Brasil
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-4" data-animate data-delay="100">
                        <a href="https://wa.me/5542999609914" class="w-full sm:w-auto px-8 py-4 bg-[#C5A059] hover:bg-[#b08d4f] text-[#111111] font-bold rounded-full transition-transform hover:-translate-y-1 flex items-center justify-center gap-3" target="_blank" rel="noopener">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                            </svg>
                            Falar com Especialista
                        </a>
                        <a href="#servicos" class="text-gray-300 hover:text-white flex items-center gap-2 text-sm font-medium transition-colors">
                            Ver serviços
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>

                    <div class="flex flex-wrap md:grid md:grid-cols-4 gap-4 md:gap-8 mt-10 pt-6 border-t border-white/10 text-center md:text-left justify-center md:justify-start">
                        <div class="flex-1 min-w-[100px]">
                            <p class="text-[#C5A059] font-serif text-3xl font-bold mb-1">10+</p>
                            <p class="text-gray-500 text-xs font-bold tracking-wider uppercase leading-snug">
                                Anos de
                                <br class="hidden md:block">
                                Atuação
                            </p>
                        </div>
                        <div class="flex-[2] min-w-[160px] md:col-span-2">
                            <p class="text-[#C5A059] font-serif text-2xl lg:text-3xl font-bold mb-1">Atendimento</p>
                            <p class="text-gray-500 text-xs font-bold tracking-wider uppercase leading-snug">
                                Humanizado
                            </p>
                        </div>
                        <div class="flex-1 min-w-[100px]">
                            <p class="text-[#C5A059] font-serif text-3xl font-bold mb-1">5,0</p>
                            <p class="text-gray-500 text-xs font-bold tracking-wider uppercase leading-snug">
                                Nota no
                                <br class="hidden md:block">
                                Google
                            </p>
                        </div>
                    </div>
                </div>

                <div class="md:w-full lg:w-1/2 flex justify-center md:justify-end items-center relative w-full h-full" data-animate data-delay="150">
                    <div class="relative w-full max-w-[600px] h-[500px] md:h-[600px] lg:h-[700px] flex items-end">
                        <div class="relative w-full h-full flex justify-center items-end">
                            <img src="{{ asset('images/hero-portrait.png') }}" alt="Doutora Rosângela G. Campos" class="w-[90%] max-h-full object-contain object-bottom drop-shadow-2xl relative z-10">
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-[#C5A059]/10 rounded-full blur-3xl -z-10" aria-hidden="true"></div>
                            <div class="absolute top-10 right-0 md:right-10 bg-[#C5A059] text-[#111111] px-4 py-1.5 rounded-full text-xs font-bold tracking-widest shadow-lg z-20">
                                OAB ATIVA
                            </div>
                        </div>

                        <div class="absolute -top-4 -left-4 w-24 h-24 border-t-2 border-l-2 border-[#C5A059] rounded-tl-3xl opacity-50 pointer-events-none" aria-hidden="true"></div>
                        <div class="absolute -bottom-4 -right-4 w-24 h-24 border-b-2 border-r-2 border-[#C5A059] rounded-br-3xl opacity-50 pointer-events-none" aria-hidden="true"></div>

                        <div class="absolute -bottom-6 -left-6 z-20 bg-[#161618] border border-white/10 p-5 rounded-2xl shadow-2xl">
                            <div class="flex text-[#C5A059] mb-2">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-white font-serif text-2xl font-bold mb-1">5,0</p>
                            <!-- <p class="text-gray-400 text-xs">+250 avaliações Google</p> -->
                        </div>

                        <div class="absolute -bottom-10 -right-10 w-32 h-32 opacity-20 pointer-events-none" aria-hidden="true" style="background-image: radial-gradient(circle at 2px 2px, #C5A059 1px, transparent 0); background-size: 16px 16px;"></div>
                    </div>
                </div>
            </div>
        </section>

        @php
            $especialidades = [
                ['title' => 'Aposentadoria Rural', 'img' => 'https://images.unsplash.com/photo-1735504646170-e8b0f2e8ac81?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxydXJhbCUyMHdvcmtlciUyMGZhcm1lciUyMGVsZGVybHklMjBicmF6aWx8ZW58MXx8fHwxNzcwMjMxMjIzfDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Aposentadoria Urbana', 'img' => 'https://images.unsplash.com/photo-1758686254563-5c5ab338c8b9?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlbGRlcmx5JTIwc21pbGluZyUyMHBvcnRyYWl0fGVufDF8fHx8MTc3MzA5NzA2M3ww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Planejamento INSS', 'img' => 'https://images.unsplash.com/photo-1753955900083-b62ee8d97805?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmaW5hbmNpYWwlMjBwbGFubmluZyUyMGNhbGN1bGF0b3IlMjBwYXBlcnN8ZW58MXx8fHwxNzczMDk3MDYzfDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'BPC/LOAS', 'img' => 'https://images.unsplash.com/photo-1758686254137-2f6c945de9e3?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlbGRlcmx5JTIwY291cGxlJTIwaGFwcHklMjByZWFkaW5nfGVufDF8fHx8MTc3MDIzMTIyM3ww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Auxílio Doença', 'img' => 'https://images.unsplash.com/photo-1758691461935-202e2ef6b69f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkb2N0b3IlMjBjb25zdWx0aW5nJTIwcGF0aWVudHxlbnwxfHx8fDE3NzMwNDQ3NDh8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Pensão por Morte', 'img' => 'https://images.unsplash.com/photo-1766974889613-491c4706effb?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmYW1pbHklMjBob2xkaW5nJTIwaGFuZHMlMjBzdXBwb3J0fGVufDF8fHx8MTc3MzA5NzA2M3ww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Revisão de Benefício', 'img' => 'https://images.unsplash.com/photo-1758518731462-d091b0b4ed0d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxsZWdhbCUyMGRvY3VtZW50JTIwcmV2aWV3JTIwcGFwZXJ3b3JrJTIwb2ZmaWNlfGVufDF8fHx8MTc3MzEwMjA3N3ww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Salário Maternidade', 'img' => 'https://images.unsplash.com/photo-1758518730384-be3d205838e8?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxidXNpbmVzcyUyMGhhbmRzaGFrZSUyMG1lZXRpbmclMjBvZmZpY2V8ZW58MXx8fHwxNzcwMTc1NDc3fDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Aposent. Pessoa c/ Deficiência', 'img' => 'https://images.unsplash.com/photo-1643930825365-af2452a0acc5?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx3aGVlbGNoYWlyJTIwZGlzYWJpbGl0eSUyMGFjY2Vzc2liaWxpdHl8ZW58MXx8fHwxNzczMTAyMDc0fDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
                ['title' => 'Aposentadoria Especial', 'img' => 'https://images.unsplash.com/photo-1770430724878-ef327337a9ae?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxpbmR1c3RyaWFsJTIwd29ya2VyJTIwc2FmZXR5JTIwaGVsbWV0JTIwY29uc3RydWN0aW9ufGVufDF8fHx8MTc3MzEwMjA3NHww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'],
            ];
        @endphp

        <section id="servicos" class="py-24 bg-[#161618] relative border-t border-white/5 overflow-hidden">
            <div class="container mx-auto px-4 md:px-8">
                <div class="mb-12 text-center" data-animate>
                    <span class="block text-[#C5A059] font-bold tracking-widest text-xs md:text-sm mb-3 uppercase">Especialidades</span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif font-bold text-white relative inline-block pb-4">
                        NOSSAS ÁREAS DE ATUAÇÃO
                        <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-20 h-1.5 bg-[#C5A059] rounded-full"></span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5 mt-12">
                    @foreach ($especialidades as $index => $item)
                        <a href="https://wa.me/5542999609914?text={{ rawurlencode('Olá doutora, tudo bem? Gostaria de falar sobre ' . $item['title'] . ', como funciona?') }}"
                           target="_blank"
                           rel="noopener"
                           aria-label="Falar sobre {{ $item['title'] }} no WhatsApp"
                           class="group relative h-72 rounded-xl overflow-hidden shadow-2xl cursor-pointer bg-[#222224] border border-white/5 block"
                           data-animate
                           style="transition-delay: {{ 0.08 * $index }}s;">
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110" style="background-image: url('{{ $item['img'] }}');"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-[#111111]/60 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-300"></div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <h3 class="text-white text-xl font-serif font-bold mb-2 border-l-4 border-[#C5A059] pl-3 group-hover:text-[#C5A059] transition-colors">
                                    {{ $item['title'] }}
                                </h3>
                                <div class="h-0 overflow-hidden group-hover:h-auto transition-all duration-300">
                                    <p class="text-gray-300 text-sm mt-2 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity delay-75">
                                        Saiba mais
                                        <svg class="w-4 h-4 inline-block text-[#C5A059] shrink-0" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14"></path>
                                            <path d="m12 5 7 7-7 7"></path>
                                        </svg>
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="py-24 bg-[#111111] text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-5" aria-hidden="true" style="background-image: radial-gradient(circle at 2px 2px, #C5A059 1px, transparent 0); background-size: 40px 40px;"></div>

            <div class="container mx-auto px-4 md:px-8 relative z-10">
                <div class="text-center max-w-3xl mx-auto mb-16" data-animate>
                    <span class="flex items-center justify-center gap-4 text-[#C5A059] font-bold tracking-[0.2em] text-xs uppercase mb-6">
                        <span class="w-12 h-[1px] bg-[#C5A059]/50"></span>
                        NOSSO DIFERENCIAL
                        <span class="w-12 h-[1px] bg-[#C5A059]/50"></span>
                    </span>
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white mb-6">
                        Por que escolher
                        <br>o <span class="text-[#C5A059] italic font-medium pr-2">escritório?</span>
                    </h2>
                    <p class="text-gray-400 text-lg leading-relaxed">
                        Combinamos experiência técnica com atendimento humano para
                        <br>
                        garantir o melhor resultado no seu caso previdenciário.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="bg-[#181A1F] rounded-2xl p-8 md:p-10 relative overflow-hidden group border border-white/5 hover:border-[#C5A059]/30 transition-colors" data-animate>
                        <div class="absolute top-6 right-6 font-serif text-6xl md:text-7xl font-bold text-white/[0.03] pointer-events-none group-hover:text-[#C5A059]/10 transition-colors">01</div>
                        <div class="w-14 h-14 rounded-xl border border-[#C5A059]/30 bg-[#C5A059]/10 flex items-center justify-center text-[#C5A059] mb-8">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path>
                                <circle cx="12" cy="8" r="6"></circle>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-serif font-bold text-white mb-6 leading-tight">Experiência e Resultados</h3>
                        <div class="w-8 h-[2px] bg-[#C5A059] mb-6"></div>
                        <p class="text-gray-400 leading-relaxed text-sm">
                            Mais de 10 anos de atuação exclusiva em Direito Previdenciário. Referência em aposentadorias e revisões em Ponta Grossa e região.
                        </p>
                    </div>

                    <div class="bg-[#181A1F] rounded-2xl p-8 md:p-10 relative overflow-hidden group border border-white/5 hover:border-[#C5A059]/30 transition-colors" data-animate data-delay="200">
                        <div class="absolute top-6 right-6 font-serif text-6xl md:text-7xl font-bold text-white/[0.03] pointer-events-none group-hover:text-[#C5A059]/10 transition-colors">02</div>
                        <div class="w-14 h-14 rounded-xl border border-[#C5A059]/30 bg-[#C5A059]/10 flex items-center justify-center text-[#C5A059] mb-8">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-serif font-bold text-white mb-6 leading-tight whitespace-pre-line">Clareza e&#10;Comprometimento</h3>
                        <div class="w-8 h-[2px] bg-[#C5A059] mb-6"></div>
                        <p class="text-gray-400 leading-relaxed text-sm">
                            Acompanhamos você em cada etapa do processo com honestidade e total comprometimento. Cada pessoa merece ser ouvida e orientada com clareza.
                        </p>
                    </div>

                    <div class="bg-[#181A1F] rounded-2xl p-8 md:p-10 relative overflow-hidden group border border-white/5 hover:border-[#C5A059]/30 transition-colors" data-animate data-delay="400">
                        <div class="absolute top-6 right-6 font-serif text-6xl md:text-7xl font-bold text-white/[0.03] pointer-events-none group-hover:text-[#C5A059]/10 transition-colors">03</div>
                        <div class="w-14 h-14 rounded-xl border border-[#C5A059]/30 bg-[#C5A059]/10 flex items-center justify-center text-[#C5A059] mb-8">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-serif font-bold text-white mb-6 leading-tight">Excelência Comprovada</h3>
                        <div class="w-8 h-[2px] bg-[#C5A059] mb-6"></div>
                        <p class="text-gray-400 leading-relaxed text-sm">
                            Avaliada com nota 5,0 ⭐ por mais de 250 avaliações. Atendimento presencial em Ponta Grossa, Piraí do Sul e outras localidades.
                        </p>
                    </div>
                </div>

                <div class="mt-24 pt-12 border-t border-white/10" data-animate data-delay="600">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-0 divide-x-0 md:divide-x divide-white/10">
                        <div class="text-center px-4">
                            <p class="text-[#C5A059] font-serif text-4xl md:text-5xl font-bold mb-2">+10</p>
                            <p class="text-gray-500 text-[10px] md:text-xs font-bold tracking-[0.15em] uppercase">ANOS DE EXPERIÊNCIA</p>
                        </div>
                        <div class="text-center px-4">
                            <p class="text-[#C5A059] font-serif text-4xl md:text-5xl font-bold mb-2">250</p>
                            <p class="text-gray-500 text-[10px] md:text-xs font-bold tracking-[0.15em] uppercase">AVALIAÇÕES NO GOOGLE</p>
                        </div>
                        <div class="text-center px-4">
                            <p class="text-[#C5A059] font-serif text-4xl md:text-5xl font-bold mb-2">5,0</p>
                            <p class="text-gray-500 text-[10px] md:text-xs font-bold tracking-[0.15em] uppercase">NOTA MÉDIA GOOGLE</p>
                        </div>
                        <div class="text-center px-4">
                            <p class="text-[#C5A059] font-serif text-4xl md:text-5xl font-bold mb-2">100%</p>
                            <p class="text-gray-500 text-[10px] md:text-xs font-bold tracking-[0.15em] uppercase">FOCO PREVIDENCIÁRIO</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="sobre" class="py-24 bg-[#161618] border-t border-white/5 overflow-hidden">
            <div class="container mx-auto px-4 md:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                    <div class="lg:w-1/2 flex justify-center" data-animate="left">
                        <div class="relative w-full max-w-lg">
                            <div class="absolute top-4 left-4 w-full h-full border-2 border-[#C5A059] rounded-2xl opacity-50"></div>
                            <img src="https://static.wixstatic.com/media/544d29_e7940ff93bf941bf9cb96669cebcba0b~mv2.jpeg/v1/crop/x_0,y_32,w_1068,h_1337/fill/w_343,h_421,al_c,q_80,usm_0.66_1.00_0.01,enc_avif,quality_auto/WhatsApp%20Image%202025-07-08%20at%2020_37_16%20(1).jpeg" alt="Dra. Rosângela Campos" class="rounded-2xl shadow-2xl w-full h-auto relative z-10 object-cover aspect-[4/5] opacity-90">
                            <div class="absolute -bottom-8 -right-8 bg-[#181A1F] p-5 rounded-2xl shadow-2xl z-20 hidden md:block border border-white/10 border-l-4 border-l-[#C5A059] min-w-[200px]">
                                <p class="text-[#C5A059] font-bold text-[10px] uppercase tracking-widest mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m12 17-5 3 1.4-5.8L4 9.5l5.9-.5L12 4l2.1 5 5.9.5-4.4 4.7L17 20z"></path>
                                    </svg>
                                    Pós-Graduações
                                </p>
                                <ul class="space-y-2">
                                    <li class="text-gray-300 text-sm font-medium flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                                        UEPG 2020
                                    </li>
                                    <li class="text-gray-300 text-sm font-medium flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                                        LEGALE 2022
                                    </li>
                                    <li class="text-gray-300 text-sm font-medium flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                                        ESMAFE 2025
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="lg:w-1/2" data-animate="right">
                        <h3 class="text-[#C5A059] font-bold uppercase tracking-widest mb-2 text-sm">A Profissional</h3>
                        <h2 class="text-4xl md:text-5xl font-serif font-bold text-white mb-8">
                            Dra. Rosângela G. Campos
                        </h2>

                        <div class="space-y-5 text-gray-300 text-base leading-relaxed">
                            <p>
                                Advogada especializada em
                                <strong class="text-[#C5A059] font-medium"> Direito Previdenciário </strong>,
                                com três especializações na área: Universidade Estadual de Ponta Grossa – UEPG (2020),
                                Faculdade Legale (2022) e Escola da Magistratura Federal do Paraná – ESMAFE (2025).
                                Inscrita na OAB/PR sob o n.º 97.877.
                            </p>
                            <p>
                                Sou apaixonada pela minha profissão e pelo impacto que ela tem na vida das pessoas. Acredito no poder transformador do Direito Previdenciário e, por isso, estudo diariamente para oferecer sempre o melhor aos meus clientes e colegas de profissão.
                            </p>
                            <blockquote class="border-l-4 border-[#C5A059] pl-6 italic text-gray-400 my-4 bg-[#111111] p-6 rounded-r-lg shadow-sm border-r border-y border-white/5">
                                Meus valores são inegociáveis: fé, respeito, honestidade e integridade. Atuo exclusivamente
                                em demandas administrativas e judiciais contra o INSS.
                            </blockquote>
                        </div>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <div class="px-4 py-2 bg-[#111111] rounded-lg shadow-sm border border-white/10 text-gray-300 font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#C5A059]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 12l2 2 4-4"></path>
                                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                                3 Pós-Graduações
                            </div>
                            <div class="px-4 py-2 bg-[#111111] rounded-lg shadow-sm border border-white/10 text-gray-300 font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#C5A059]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 12l2 2 4-4"></path>
                                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                                OAB/PR 97.877
                            </div>
                            <div class="px-4 py-2 bg-[#111111] rounded-lg shadow-sm border border-white/10 text-gray-300 font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#C5A059]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 12l2 2 4-4"></path>
                                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                                Especialista em INSS
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @php
            $etapas = [
                ['step' => '01', 'title' => 'Atendimento', 'desc' => 'Conversa inicial para entender seu caso e histórico.'],
                ['step' => '02', 'title' => 'Análise', 'desc' => 'Estudo detalhado da documentação e cálculo de tempo.'],
                ['step' => '03', 'title' => 'Ação', 'desc' => 'Protocolo administrativo ou judicial do seu pedido.'],
                ['step' => '04', 'title' => 'Concessão', 'desc' => 'Acompanhamento até a implantação do benefício.'],
            ];
        @endphp

        <section class="py-24 bg-[#111111]">
            <div class="container mx-auto px-4 md:px-8">
                <div class="mb-12 text-center" data-animate>
                    <span class="block text-[#C5A059] font-bold tracking-widest text-xs md:text-sm mb-3 uppercase">Metodologia</span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif font-bold text-white relative inline-block pb-4">
                        Como funciona o processo?
                        <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-20 h-1.5 bg-[#C5A059] rounded-full"></span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mt-16 relative">
                    <div class="hidden md:block absolute top-12 left-0 w-full h-0.5 bg-[#C5A059]/20 -z-10" aria-hidden="true"></div>

                    @foreach ($etapas as $index => $etapa)
                        <div class="bg-[#161618] p-6 rounded-xl border border-white/5 shadow-2xl hover:shadow-[#C5A059]/5 transition-shadow text-center group"
                             data-animate
                             @if ($index) data-delay="{{ $index * 200 }}" @endif>
                            <div class="w-24 h-24 bg-[#111111] border-4 border-[#C5A059] text-[#C5A059] rounded-full flex items-center justify-center text-3xl font-bold font-serif mx-auto mb-6 group-hover:bg-[#C5A059] group-hover:text-[#111111] transition-colors relative">
                                {{ $etapa['step'] }}
                            </div>
                            <h3 class="text-xl font-bold font-serif text-white mb-3">{{ $etapa['title'] }}</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">{{ $etapa['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="depoimentos" class="py-24 bg-[#161618] border-t border-white/5 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-64 h-64 bg-[#C5A059]/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-[#C5A059]/10 rounded-full blur-3xl translate-x-1/2 translate-y-1/2 pointer-events-none" aria-hidden="true"></div>

            <div class="container mx-auto px-4 md:px-8 relative z-10">
                <div class="mb-12 text-center" data-animate>
                    <span class="block text-[#C5A059] font-bold tracking-widest text-xs md:text-sm mb-3 uppercase">Histórias de Sucesso</span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif font-bold text-white relative inline-block pb-4">
                        O que nossos clientes dizem
                        <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-20 h-1.5 bg-[#C5A059] rounded-full"></span>
                    </h2>
                </div>

                <div class="sk-ww-google-reviews" data-embed-id="25661791" style="display:none"></div><script src="https://widgets.sociablekit.com/google-reviews/widget.js" defer></script>
                <style>
                    .sk-ww-google-reviews,
                    .sk-ww-google-reviews *,
                    .sk-google-reviews,
                    .sk-google-reviews *,
                    div[data-embed-id="25661791"] {
                        display: none !important;
                        visibility: hidden !important;
                        opacity: 0 !important;
                        pointer-events: none !important;
                    }
                </style>

                <div class="px-4 md:px-12 mt-12 slick-slider slick-initialized slick-dotted"
                     x-data='successCarousel([])'
                     x-init="init($refs.track, $refs.slider); const comp = $data; if (window.loadSociablekitReviews) { window.loadSociablekitReviews((list)=>{ comp.items = Array.isArray(list) ? list : []; if (typeof comp.buildLoop === 'function') { comp.buildLoop(); } comp.current = comp.baseIndex; }); }"
                     @mouseenter="pause()"
                     @mouseleave="resume()"
                     @pointerdown="onDown($event)"
                     @pointermove="onMove($event)"
                     @pointerup="onUp($event)"
                     @pointercancel="onUp($event)"
                     @pointerleave="onUp($event)"
                     data-animate
                     data-delay="100">
                    <div class="slick-list overflow-hidden pb-12" x-ref="slider">
                        <div class="slick-track -mx-3" x-ref="track" :style="trackStyle()" @transitionend="handleLoop">
                            <template x-for="(review, index) in looped" :key="index">
                                <div class="slick-slide flex-shrink-0" :style="slideStyle()">
                                    <div class="h-full px-3 py-4">
                                        <div class="bg-[#111111] p-8 rounded-2xl shadow-xl border border-white/5 h-[500px] flex flex-col relative hover:-translate-y-2 transition-transform duration-300">
                                            <svg class="absolute top-6 right-6 text-white/5 w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 15V7H6l-2 4v4h6Zm10 0V7h-4l-2 4v4h6Z"></path>
                                            </svg>

                                            <div class="flex items-center mb-6">
                                                <img :src="review.avatar" :alt="review.name" class="w-14 h-14 rounded-full mr-4 object-cover" loading="lazy">
                                                <div>
                                                    <h4 class="font-bold text-white text-sm" x-text="review.name"></h4>
                                                    <div class="flex text-[#C5A059] mt-1 mb-1 gap-[2px]">
                                                        <template x-for="i in 5" :key="i">
                                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                                <path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"></path>
                                                            </svg>
                                                        </template>
                                                    </div>
                                                    <span class="text-gray-500 text-xs" x-text="review.date"></span>
                                                </div>
                                            </div>

                                            <div class="text-gray-300 text-sm leading-relaxed mb-6 flex-grow overflow-auto flex justify-between" style="flex-direction: column;">
                                                <p x-text="'&quot;' + review.text + '&quot;'"></p>
                                                <template x-if="review.response">
                                                    <div class="mt-4 bg-[#1a1a1a] p-4 rounded-lg border-l-2 border-[#C5A059]">
                                                        <h5 class="text-xs font-bold text-white mb-1">Resposta do proprietário</h5>
                                                        <p class="text-xs text-gray-400 leading-relaxed" x-text="review.response"></p>
                                                    </div>
                                                </template>
                                            </div>

                                            <div class="flex gap-2 pt-4 border-t border-white/5">
                                                <a :href="review.link || googleFallback"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   @click.stop
                                                   @pointerdown.stop
                                                   @pointerup.stop
                                                   class="flex-1 py-1.5 flex items-center justify-center gap-2 bg-[#1a1a1a] hover:bg-[#252525] rounded-md transition-colors text-gray-300 text-xs cursor-pointer relative z-10">
                                                    <img src="https://widgets.sociablekit.com/images/google_icon.png" alt="Google" class="w-4 h-4">
                                                    Ver no Google
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <ol class="slick-dots relative flex justify-center gap-3 mt-0">
                        <template x-for="i in dotCount()" :key="i">
                            <li :class="{'slick-active': activeDot() === (i - 1)}">
                                <button type="button" @click="goTo(i - 1)">
                                    <span class="sr-only">Ir para depoimento <span x-text="i"></span></span>
                                </button>
                            </li>
                        </template>
                    </ol>
                </div>
                <script>
                    window.loadSociablekitReviews = function(cb){
                        var tries = 0;
                        function extract(){
                            var source = document.querySelector('.sk-ww-google-reviews');
                            if (!source) return [];
                            var posts = source.querySelectorAll('.sk-post');
                            if (!posts || !posts.length) return [];
                            var out = [];
                            for (var i = 0; i < posts.length; i++) {
                                var p = posts[i];
                                var avatarEl = p.querySelector('.sk-post__user-image');
                                var nameEl = p.querySelector('.sk-post__user-link');
                                var textEl = p.querySelector('.sk-post__text-content');
                                var ratingEls = p.querySelectorAll('.sk-post__rating .sk-post__rating-icon');
                                var dateEl = p.querySelector('.sk-post__date');
                                var ownerEl = p.querySelector('.sk-post__owners-text');
                                var bodyEl = p.querySelector('.sk-post__body');
                                out.push({
                                    name: nameEl ? nameEl.textContent.trim() : '',
                                    date: dateEl ? dateEl.textContent.trim() : '',
                                    text: textEl ? textEl.textContent.trim() : '',
                                    response: ownerEl ? ownerEl.textContent.trim() : '',
                                    avatar: avatarEl ? avatarEl.src : '',
                                    rating: ratingEls ? ratingEls.length : 5,
                                    link: bodyEl ? bodyEl.getAttribute('data-link') : ''
                                });
                            }
                            return out;
                        }
                        var timer = setInterval(function(){
                            tries++;
                            var data = extract();
                            if (data && data.length) {
                                clearInterval(timer);
                                if (typeof cb === 'function') cb(data);
                            } else if (tries > 60) {
                                clearInterval(timer);
                            }
                        }, 500);
                    };
                </script>
            </div>
        </section>

        @php
            $faqs = [
                [
                    'question' => 'Quanto tempo demora para sair a aposentadoria?',
                    'answer' => 'O tempo pode variar dependendo do tipo de aposentadoria e da complexidade do caso. Em média, processos administrativos no INSS levam de 3 a 8 meses, enquanto processos judiciais podem levar de 1 a 3 anos aproximadamente. Nossa equipe trabalha para agilizar ao máximo cada etapa.',
                ],
                [
                    'question' => 'Preciso ir até o escritório para dar entrada no processo?',
                    'answer' => 'Não necessariamente. Oferecemos atendimento 100% online para todo o Brasil. Toda a documentação pode ser enviada digitalmente de forma segura e realizamos reuniões por videochamada.',
                ],
                [
                    'question' => 'O que é Planejamento Previdenciário?',
                    'answer' => 'É um estudo detalhado do seu histórico de trabalho e contribuições para identificar o melhor momento para se aposentar e garantir o maior valor de benefício possível, evitando prejuízos financeiros vitalícios.',
                ],
                [
                    'question' => 'Tive meu benefício negado pelo INSS, e agora?',
                    'answer' => 'Não se preocupe, isso é comum. É possível recorrer tanto administrativamente quanto judicialmente. Analisaremos o motivo da negativa e traçaremos a melhor estratégia para reverter a decisão.',
                ],
                [
                    'question' => 'Trabalhei na roça, esse tempo conta para aposentadoria?',
                    'answer' => 'Sim! O tempo de trabalho rural, mesmo sem registro em carteira, pode ser averbado para somar ao tempo de contribuição ou para conceder aposentadoria rural, desde que devidamente comprovado documentalmente.',
                ],
                [
                    'question' => 'Quem tem direito ao BPC/LOAS?',
                    'answer' => 'Idosos acima de 65 anos ou pessoas com deficiência de qualquer idade que comprovem não possuir meios de prover a própria manutenção nem de tê-la provida por sua família (baixa renda).',
                ],
                [
                    'question' => 'Vocês cobram para fazer a análise inicial?',
                    'answer' => 'Realizamos uma triagem inicial para entender o seu caso. Para análises profundas, cálculos e pareceres jurídicos completos, trabalhamos com contrato de honorários transparente e justo.',
                ],
            ];
        @endphp

        <section id="faq" class="py-24 bg-[#111111] border-t border-white/5 overflow-hidden">
            <div class="container mx-auto px-4 md:px-8 max-w-4xl">
                <div class="mb-12 text-center" data-animate>
                    <span class="block text-[#C5A059] font-bold tracking-widest text-xs md:text-sm mb-3 uppercase">Dúvidas Frequentes</span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif font-bold text-white relative inline-block pb-4">
                        Perguntas Comuns
                        <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1.5 bg-[#C5A059] rounded-full"></span>
                    </h2>
                </div>

                <div class="mt-12 space-y-4" data-orientation="vertical" x-data="{ open: 0 }">
                    @foreach ($faqs as $index => $faq)
                        <div class="border border-white/10 rounded-lg overflow-hidden data-[state=open]:border-[#C5A059]/50 transition-all"
                             data-orientation="vertical"
                             :data-state="open === {{ $index }} ? 'open' : 'closed'"
                             data-animate
                             style="transition-delay: {{ 0.08 * $index }}s;">
                            <h3 data-orientation="vertical" :data-state="open === {{ $index }} ? 'open' : 'closed'">
                                <button
                                    type="button"
                                    class="flex justify-between items-center w-full px-6 py-5 text-left bg-[#161618] hover:bg-[#1a1a1a] transition-colors group"
                                    :aria-controls="'faq-content-{{ $index }}'"
                                    :aria-expanded="open === {{ $index }}"
                                    :data-state="open === {{ $index }} ? 'open' : 'closed'"
                                    data-orientation="vertical"
                                    id="faq-trigger-{{ $index }}"
                                    @click="open = open === {{ $index }} ? null : {{ $index }}">
                                    <span class="font-bold text-white group-hover:text-[#C5A059] text-lg font-serif">{{ $faq['question'] }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                         class="lucide lucide-chevron-down text-gray-500 transition-transform duration-300 ease-out group-data-[state=open]:rotate-180 group-data-[state=open]:text-[#C5A059]">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </button>
                            </h3>
                            <div
                                :data-state="open === {{ $index }} ? 'open' : 'closed'"
                                id="faq-content-{{ $index }}"
                                role="region"
                                :aria-labelledby="'faq-trigger-{{ $index }}'"
                                data-orientation="vertical"
                                class="data-[state=open]:animate-accordion-down data-[state=closed]:animate-accordion-up overflow-hidden bg-[#111111]"
                                x-show="open === {{ $index }}"
                                x-transition
                                x-cloak>
                                <div class="px-6 py-5 text-gray-400 leading-relaxed border-t border-white/5">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="contato" class="py-24 bg-[#0a0a0a] border-t border-white/5 overflow-hidden">
            <div class="container mx-auto px-4 md:px-8">
                <div class="flex flex-col lg:flex-row bg-[#111111] rounded-3xl overflow-hidden border border-white/10 shadow-2xl" data-animate>
                    <div class="lg:w-5/12 relative min-h-[400px] lg:min-h-[600px] bg-cover bg-top bg-no-repeat" style="background-image: url('{{ asset('images/contact-hero.png') }}');" data-animate="left">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:via-[#111111]/10 lg:to-[#111111]"></div>
                    </div>

                    <div class="lg:w-7/12 p-8 md:p-12 lg:p-16 flex flex-col justify-center space-y-10" data-animate="right">
                        <h3 class="text-3xl lg:text-4xl font-serif font-bold text-white border-l-4 border-[#C5A059] pl-4">
                            Entre em Contato
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="flex items-start gap-4 group">
                                <div class="bg-[#161618] p-3 rounded-lg text-[#C5A059] group-hover:bg-[#C5A059] group-hover:text-[#111111] transition-colors border border-white/5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.06 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.08 6.1 2 2 0 0 1 4.06 4h3a2 2 0 0 1 2 1.72c.12.81.37 1.6.72 2.34a2 2 0 0 1-.45 2.11L8.09 11a16 16 0 0 0 4 4l.83-.25a2 2 0 0 1 2.11.45c.74.35 1.53.6 2.34.72A2 2 0 0 1 20 16.92Z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-white text-lg mb-1">Telefone / WhatsApp</p>
                                    <a href="tel:+5542999609914" class="text-gray-400 hover:text-[#C5A059] transition-colors block font-medium">
                                        (42) 9 9960-9914
                                    </a>
                                    <p class="text-[10px] text-green-500 mt-1 font-bold uppercase tracking-wider">
                                        Atendimento Online
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 group">
                                <div class="bg-[#161618] p-3 rounded-lg text-[#C5A059] group-hover:bg-[#C5A059] group-hover:text-[#111111] transition-colors border border-white/5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <polyline points="3 7 12 13 21 7"></polyline>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-white text-lg mb-1">E-mail</p>
                                    <a href="mailto:rosangelagoesdecampos@gmail.com" class="text-gray-400 hover:text-[#C5A059] transition-colors text-sm break-all">
                                        rosangelagoesdecampos@gmail.com
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 group md:col-span-2">
                                <div class="bg-[#161618] p-3 rounded-lg text-[#C5A059] group-hover:bg-[#C5A059] group-hover:text-[#111111] transition-colors border border-white/5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-white text-lg mb-1">Nosso Escritório</p>
                                    <p class="text-gray-400">Rua Souza Dantas, 618, Jardim Carvalho, 84.015-102 - Ponta Grossa-PR</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto h-56 rounded-xl overflow-hidden border border-white/10 relative shadow-inner">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3603.5!2d-50.1620!3d-25.0946!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94e81a412c755555%3A0x97d82d963824c1c3!2sRua%20Souza%20Dantas%2C%20618%20-%20Jardim%20Carvalho%2C%20Ponta%20Grossa%20-%20PR!5e0!3m2!1spt-BR!2sbr!4v1716300000000!5m2!1spt-BR!2sbr"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-full grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition-all duration-700"
                                title="Mapa de Localização">
                            </iframe>
                        </div>

                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <p class="text-sm text-gray-500">Acompanhe nas Redes Sociais:</p>
                            <div class="flex gap-3">
                                <a href="#" class="p-2 bg-[#161618] border border-white/5 rounded-full hover:bg-[#C5A059] hover:text-[#111111] transition-colors text-gray-400" aria-label="Instagram">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <path d="M17.5 6.5h.01"></path>
                                    </svg>
                                </a>
                                <a href="#" class="p-2 bg-[#161618] border border-white/5 rounded-full hover:bg-[#C5A059] hover:text-[#111111] transition-colors text-gray-400" aria-label="Facebook">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                    </svg>
                                </a>
                                <a href="#" class="p-2 bg-[#161618] border border-white/5 rounded-full hover:bg-[#C5A059] hover:text-[#111111] transition-colors text-gray-400" aria-label="LinkedIn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                                        <path d="M8 11v5"></path>
                                        <path d="M8 8v.01"></path>
                                        <path d="M12 16v-5"></path>
                                        <path d="M12 13.5a2.5 2.5 0 0 1 5 0V16"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-[#0a0a0a] text-gray-400 pt-16 pb-8 border-t border-white/5 overflow-hidden">
            <div class="container mx-auto px-4 md:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-12 mb-12">
                    <div class="space-y-6 md:col-span-2 lg:col-span-1" data-animate>
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.png') }}" alt="Dra. Rosângela Logo" class="h-16 w-auto object-contain">
                            <div class="flex flex-col">
                                <span class="text-white font-serif font-bold text-xl leading-none">ROSÂNGELA G. CAMPOS</span>
                                <span class="text-[#C5A059] text-[9px] tracking-[0.3em] font-bold mt-1">ADVOCACIA PREVIDENCIÁRIA ESPECIALIZADA</span>
                            </div>
                        </div>
                        <p class="text-sm leading-relaxed text-gray-500">
                            Escritório especializado em Direito Previdenciário, comprometido com a ética e a garantia dos direitos sociais de nossos clientes em todo o Brasil.
                        </p>
                        <div class="text-[#C5A059] font-bold text-sm border border-[#C5A059]/30 inline-block px-3 py-1 rounded bg-[#C5A059]/10">
                            OAB/PR 97.877
                        </div>
                    </div>

                    <div data-animate>
                        <h4 class="text-white font-serif font-bold text-lg mb-6 border-l-2 border-[#C5A059] pl-3">Áreas de Atuação</h4>
                        <ul class="space-y-3">
                            @foreach (['Aposentadoria Rural','Aposentadoria Urbana','Aposentadoria Especial','Aposent. Pessoa c/ Deficiência','BPC/LOAS','Auxílio Doença','Pensão por Morte','Planejamento INSS'] as $item)
                                <li>
                                    <a href="#" class="hover:text-[#C5A059] transition-colors flex items-center gap-2 text-sm">
                                        <span class="w-1 h-1 bg-gray-600 rounded-full"></span> {{ $item }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div data-animate>
                        <h4 class="text-white font-serif font-bold text-lg mb-6 border-l-2 border-[#C5A059] pl-3">Atendimento</h4>
                        <p class="text-sm text-gray-500 mb-4">
                            Segunda a Sexta: 09h às 18h<br>
                            Sábados: Agendamento prévio
                        </p>
                        <a href="https://wa.me/5542999609914" class="flex items-center justify-center gap-2 w-full py-3 bg-[#C5A059] hover:bg-[#b08d4f] text-[#111111] rounded font-bold transition-colors text-sm" target="_blank" rel="noopener">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="#111111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                            </svg>
                            Iniciar WhatsApp
                        </a>
                    </div>
                </div>

                <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-600" data-animate>
                    <p>&copy; {{ date('Y') }} Rosângela G. Campos Advocacia. Todos os direitos reservados.</p>
                    <div class="flex gap-6 mt-4 md:mt-0">
                        <a href="{{ route('legal') }}#termos" class="hover:text-[#C5A059] transition-colors">Termos de Uso</a>
                        <a href="{{ route('legal') }}#privacidade" class="hover:text-[#C5A059] transition-colors">Política de Privacidade</a>
                        <a href="{{ route('legal') }}#cookies" class="hover:text-[#C5A059] transition-colors">Cookies</a>
                    </div>
                </div>
            </div>
        </footer>
    </main>

    <a href="https://wa.me/5542999609914" target="_blank" rel="noopener" class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-16 h-16 bg-green-500 rounded-full shadow-[0_0_20px_rgba(34,197,94,0.5)] hover:bg-green-600 transition-all hover:scale-110" aria-label="WhatsApp">
        <span class="absolute w-full h-full rounded-full bg-green-500 opacity-30 animate-ping duration-1000"></span>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
        </svg>
    </a>

    @include('components.cookie-consent')

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        function successCarousel(initialItems) {
            return {
                items: initialItems ?? [],
                looped: [],
                visible: 3,
                googleFallback: 'https://www.google.com/maps/search/?api=1&query=Ros%C3%A2ngela%20G.%20Campos%20Advocacia%20Previdenci%C3%A1ria%2C%20Rua%20Souza%20Dantas%2C%20618%20-%20Jardim%20Carvalho%2C%20Ponta%20Grossa%20-%20PR',
                current: 0,
                baseIndex: 0,
                timer: null,
                trackEl: null,
                sliderEl: null,
                dragging: false,
                startX: 0,
                dragDeltaPx: 0,
                trackTransition: 'transform 700ms ease-out',
                slideWidthPx: 0,
                init() {
                    this.trackEl = arguments[0] ?? null;
                    this.sliderEl = arguments[1] ?? null;
                    this.buildLoop();
                    this.current = this.baseIndex;
                    this.updateVisible();
                    window.addEventListener('resize', () => this.updateVisible());
                    this.resume();
                },
                updateVisible() {
                    const w = window.innerWidth;
                    this.visible = w >= 1280 ? 3 : w >= 640 ? 2 : 1;
                    this.slideWidthPx = this.sliderEl ? this.sliderEl.getBoundingClientRect().width / this.visible : 0;
                    if (this.current > this.maxIndex()) {
                        this.current = this.maxIndex();
                    }
                },
                maxIndex() {
                    return Math.max(0, this.looped.length - this.visible);
                },
                trackStyle() {
                    const offsetPx = this.current * this.slideWidthPx;
                    const dragAdjust = this.dragDeltaPx || 0;
                    return `
                        display: flex;
                        width: ${this.looped.length * this.slideWidthPx}px;
                        transition: ${this.trackTransition};
                        transform: translateX(${-(offsetPx - dragAdjust)}px);
                    `;
                },
                slideStyle() {
                    return `flex: 0 0 ${this.slideWidthPx}px; max-width: ${this.slideWidthPx}px;`;
                },
                buildLoop() {
                    // clone items to allow seamless loop: [items, items, items]
                    this.looped = [...this.items, ...this.items, ...this.items];
                    this.baseIndex = this.items.length; // start at middle block
                },
                next() {
                    this.trackTransition = 'transform 700ms ease-out';
                    this.current += 1;
                    this.handleLoopSoon();
                },
                goTo(index) {
                    this.trackTransition = 'transform 700ms ease-out';
                    this.current = this.baseIndex + index;
                },
                pause() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                resume() {
                    this.pause();
                    this.timer = setInterval(() => this.next(), 4000);
                },
                dotCount() {
                    return this.items.length;
                },
                activeDot() {
                    const rel = ((this.current - this.baseIndex) % this.items.length + this.items.length) % this.items.length;
                    return rel;
                },
                handleLoopSoon() {
                    // ensure loop without visible jump
                    requestAnimationFrame(() => {
                        if (this.current >= this.baseIndex + this.items.length) {
                            this.current = this.current - this.items.length;
                            this.trackTransition = 'none';
                            requestAnimationFrame(() => this.trackTransition = 'transform 700ms ease-out');
                        }
                        if (this.current < this.baseIndex) {
                            this.current = this.current + this.items.length;
                            this.trackTransition = 'none';
                            requestAnimationFrame(() => this.trackTransition = 'transform 700ms ease-out');
                        }
                    });
                },
                handleLoop() {
                    // called on transitionend for safety
                    this.handleLoopSoon();
                },
                onDown(e) {
                    this.dragging = true;
                    this.startX = e.clientX ?? e.touches?.[0]?.clientX ?? 0;
                    this.dragDeltaPx = 0;
                    this.pause();
                    this.trackTransition = 'none';
                    this.trackEl?.setPointerCapture?.(e.pointerId);
                },
                onMove(e) {
                    if (!this.dragging) return;
                    const x = e.clientX ?? e.touches?.[0]?.clientX ?? 0;
                    this.dragDeltaPx = x - this.startX;
                },
                onUp(e) {
                    if (!this.dragging) return;
                    const threshold = (this.sliderEl?.getBoundingClientRect().width ?? 1) / 6; // ~16%
                    const delta = this.dragDeltaPx;
                    this.dragging = false;
                    this.dragDeltaPx = 0;
                    this.trackTransition = 'transform 700ms ease-out';
                    if (delta > threshold) {
                        this.current -= 1;
                    } else if (delta < -threshold) {
                        this.current += 1;
                    }
                    this.handleLoopSoon();
                    this.resume();
                    if (e?.pointerId && this.trackEl?.releasePointerCapture) {
                        this.trackEl.releasePointerCapture(e.pointerId);
                    }
                },
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            document.querySelectorAll('[data-animate]').forEach(el => observer.observe(el));

            function samePageHashAnchor(a) {
                try {
                    const url = new URL(a.href, location.href);
                    return url.origin === location.origin && url.pathname === location.pathname && url.hash;
                } catch (_) { return false; }
            }
            document.addEventListener('click', function(e) {
                const a = e.target.closest('a[href]');
                if (!a) return;
                if (!samePageHashAnchor(a)) return;
                const url = new URL(a.href, location.href);
                const el = document.querySelector(url.hash);
                if (!el) return;
                e.preventDefault();
                history.pushState(null, '', url.hash);
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, false);
            if (location.hash) {
                const el = document.querySelector(location.hash);
                if (el) {
                    setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'start' }), 0);
                }
            }
        });
    </script>
</body>
</html>


