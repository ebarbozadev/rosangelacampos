<div x-data="cookieConsent()" x-init="init()" x-cloak>
    <!-- Banner Principal (Card Flutuante) -->
    <div
        id="cookie-consent"
        x-show="bannerOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="fixed bottom-4 left-4 right-4 z-[9999] mx-auto w-full max-w-lg max-[700px]:bottom-0 max-[700px]:left-0 max-[700px]:right-0 max-[700px]:w-full max-[700px]:max-w-none max-[700px]:rounded-none max-[700px]:border-x-0 max-[700px]:border-b-0 rounded-2xl border border-white/10 bg-[#161618]/95 p-6 shadow-2xl backdrop-blur-md sm:left-6 sm:right-auto sm:mx-0">
        
        <div class="flex flex-col gap-4">
            <!-- Cabeçalho -->
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#C5A059]/10 text-[#C5A059]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"></path>
                        <path d="M8.5 8.5v.01"></path>
                        <path d="M16 15.5v.01"></path>
                        <path d="M12 12v.01"></path>
                        <path d="M11 17v.01"></path>
                        <path d="M7 14v.01"></path>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="font-serif text-lg font-bold text-white">Sua privacidade importa</h3>
                    <p class="text-sm leading-relaxed text-gray-400">
                        Utilizamos cookies para melhorar sua experiência e analisar nosso tráfego. 
                        Veja nossa <a href="{{ route('legal') }}#privacidade" class="font-medium text-[#C5A059] hover:underline">Política de Privacidade</a>.
                    </p>
                </div>
            </div>

            <!-- Botões -->
            <div class="max-[700px]:flex max-[700px]:flex-col grid grid-cols-2 gap-3 sm:flex sm:flex-wrap sm:justify-end">
                <button 
                    type="button" 
                    @click="openModal()" 
                    class="col-span-1 rounded-lg border border-white/10 bg-transparent px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-300 transition hover:bg-white/5 hover:text-white sm:w-auto">
                    Gerenciar
                </button>
                <button 
                    type="button" 
                    @click="acceptNecessary()" 
                    class="col-span-1 rounded-lg border border-white/10 bg-transparent px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-300 transition hover:bg-white/5 hover:text-white sm:w-auto">
                    Recusar
                </button>
                <button 
                    type="button" 
                    @click="acceptAll()" 
                    class="col-span-2 rounded-lg bg-[#C5A059] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-[#111111] shadow-lg transition hover:bg-[#d4b06e] hover:shadow-[#C5A059]/20 sm:col-span-1 sm:w-auto">
                    Aceitar Todos
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de Preferências -->
    <div
        x-show="modalOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        
        <div 
            @click.away="modalOpen=false"
            class="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-white/10 bg-[#161618] shadow-2xl">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-white/10 bg-[#111111] px-6 py-4">
                <h3 class="font-serif text-xl font-bold text-white">Preferências de Cookies</h3>
                <button @click="modalOpen=false" class="rounded-lg p-1 text-gray-400 hover:bg-white/10 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="max-h-[60vh] overflow-y-auto p-6 space-y-6">
                <p class="text-sm text-gray-400">
                    Personalize suas preferências de consentimento para cada categoria de cookie abaixo.
                </p>

                <div class="space-y-4">
                    <!-- Necessários -->
                    <div class="rounded-xl border border-white/5 bg-white/5 p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <h4 class="font-bold text-white">Necessários</h4>
                                <span class="rounded bg-[#C5A059]/20 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#C5A059]">Obrigatório</span>
                            </div>
                            <div class="flex h-5 w-5 items-center justify-center rounded bg-[#C5A059] text-[#111111]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">Essenciais para o funcionamento básico do site, como segurança e acesso.</p>
                    </div>

                    <!-- Analytics -->
                    <div class="rounded-xl border border-white/5 bg-white/5 p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <h4 class="font-bold text-white">Analíticos</h4>
                            </div>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" x-model="prefs.analytics" class="peer sr-only">
                                <div class="h-6 w-11 rounded-full bg-gray-700 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:bg-[#C5A059] peer-checked:after:translate-x-full peer-focus:outline-none"></div>
                            </label>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">Ajudam-nos a entender como os visitantes interagem com o site.</p>
                    </div>

                    <!-- Marketing -->
                    <div class="rounded-xl border border-white/5 bg-white/5 p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <h4 class="font-bold text-white">Marketing</h4>
                            </div>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" x-model="prefs.marketing" class="peer sr-only">
                                <div class="h-6 w-11 rounded-full bg-gray-700 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:bg-[#C5A059] peer-checked:after:translate-x-full peer-focus:outline-none"></div>
                            </label>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">Usados para exibir anúncios relevantes para você.</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 border-t border-white/10 bg-[#111111] px-6 py-4">
                <button 
                    @click="reset()" 
                    class="text-xs font-bold uppercase tracking-wider text-gray-500 transition hover:text-white mr-auto">
                    Resetar
                </button>
                <button 
                    @click="rejectAll()" 
                    class="rounded-lg border border-white/10 bg-transparent px-5 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white/10">
                    Rejeitar
                </button>
                <button 
                    @click="saveCustom()" 
                    class="rounded-lg bg-[#C5A059] px-6 py-2 text-xs font-bold uppercase tracking-wider text-[#111111] shadow-lg transition hover:bg-[#d4b06e]">
                    Salvar
                </button>
            </div>
        </div>
    </div>

    <!-- Botão Flutuante (Reabrir) -->
    <button
        x-show="!bannerOpen"
        x-transition
        @click="openModal()"
        class="fixed bottom-6 left-6 z-50 flex items-center justify-center rounded-full border border-white/10 bg-[#161618]/80 p-3 text-[#C5A059] shadow-lg backdrop-blur transition hover:bg-[#C5A059] hover:text-[#111111]"
        title="Preferências de Cookies">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"></path>
            <path d="M8.5 8.5v.01"></path>
            <path d="M16 15.5v.01"></path>
            <path d="M12 12v.01"></path>
            <path d="M11 17v.01"></path>
            <path d="M7 14v.01"></path>
        </svg>
    </button>
</div>

<script>
    window.cookieConsent = window.cookieConsent || function cookieConsent() {
        const cookieName = 'rgc_cookie_prefs';
        const maxAge = 60 * 60 * 24 * 365;

        return {
            bannerOpen: false,
            modalOpen: false,
            prefs: {
                necessary: true,
                analytics: false,
                marketing: false,
                consented: false,
            },
            init() {
                const saved = this.readCookie();
                if (saved) {
                    this.prefs = { ...this.prefs, ...saved };
                }
                // Pequeno delay para animação de entrada
                setTimeout(() => {
                    this.bannerOpen = !(saved?.consented === true);
                }, 500);
            },
            openModal() {
                this.modalOpen = true;
                this.bannerOpen = false;
            },
            readCookie() {
                const match = document.cookie.split('; ').find(row => row.startsWith(cookieName + '='));
                if (!match) return null;
                try {
                    return JSON.parse(decodeURIComponent(match.split('=')[1]));
                } catch (_) {
                    return null;
                }
            },
            writeCookie() {
                document.cookie = `${cookieName}=${encodeURIComponent(JSON.stringify(this.prefs))};path=/;max-age=${maxAge};SameSite=Lax`;
            },
            persist() {
                this.prefs.consented = true;
                this.writeCookie();
                this.bannerOpen = false;
                this.modalOpen = false;
                window.dispatchEvent(new CustomEvent('cookie:updated', { detail: { ...this.prefs } }));
            },
            acceptAll() {
                this.prefs.analytics = true;
                this.prefs.marketing = true;
                this.persist();
            },
            rejectAll() {
                this.prefs.analytics = false;
                this.prefs.marketing = false;
                this.persist();
            },
            acceptNecessary() {
                this.prefs.analytics = false;
                this.prefs.marketing = false;
                this.persist();
            },
            saveCustom() {
                this.persist();
            },
            reset() {
                document.cookie = `${cookieName}=;path=/;max-age=0;SameSite=Lax`;
                this.prefs = { necessary: true, analytics: false, marketing: false, consented: false };
                this.bannerOpen = true;
                this.modalOpen = false;
            },
        };
    };
</script>