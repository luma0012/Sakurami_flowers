<x-app-layout>

    <div class="min-h-screen px-6 py-16 sm:px-10"
         style="background-color: #faf7f0;">

        <div class="max-w-6xl mx-auto">

            <!-- Apresentação -->
            <div class="mb-14">

                <p class="text-xs uppercase tracking-[0.3em] mb-4"
                   style="color: #b47b83;">
                    SEU ESPAÇO BOTÂNICO
                </p>

                <h1 class="text-4xl sm:text-5xl font-normal mb-5"
                    style="color: #51413f; font-family: Georgia, serif;">
                    Um jardim chamado seu.
                </h1>

                <p class="text-base max-w-xl leading-relaxed"
                   style="color: #857875;">
                    Bem-vinda, {{ Auth::user()->name }}.
                    Um espaço para guardar descobertas, cultivar memórias
                    e conhecer a beleza de cada flor.
                </p>

            </div>

            <!-- Acessos principais -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Meu jardim -->
                <a href="{{ route('flowers.my-garden') }}"
                   class="group block rounded-2xl p-8 transition duration-300 hover:-translate-y-1"
                   style="background: #fffdf9; border: 1px solid #eee4dc; box-shadow: 0 8px 25px rgba(100,70,60,0.04);">

                    <span class="block text-sm tracking-widest mb-8"
                          style="color: #b47b83;">
                        01
                    </span>

                    <h2 class="text-2xl mb-3"
                        style="color: #594744; font-family: Georgia, serif;">
                        Meu Jardim
                    </h2>

                    <p class="text-sm leading-relaxed mb-7"
                       style="color: #91827c;">
                        Um cantinho para reunir todas as flores
                        que fazem parte da sua coleção.
                    </p>

                    <span class="text-sm group-hover:translate-x-1 inline-block transition"
                          style="color: #ad7180;">
                        Explorar jardim →
                    </span>

                </a>

                <!-- Cadastrar flor -->
                <a href="{{ route('flowers.create') }}"
                   class="group block rounded-2xl p-8 transition duration-300 hover:-translate-y-1"
                   style="background: #fffdf9; border: 1px solid #eee4dc; box-shadow: 0 8px 25px rgba(100,70,60,0.04);">

                    <span class="block text-sm tracking-widest mb-8"
                          style="color: #b47b83;">
                        02
                    </span>

                    <h2 class="text-2xl mb-3"
                        style="color: #594744; font-family: Georgia, serif;">
                        Nova descoberta
                    </h2>

                    <p class="text-sm leading-relaxed mb-7"
                       style="color: #91827c;">
                        Registre uma espécie, escreva sobre ela
                        e adicione uma nova página ao seu livro.
                    </p>

                    <span class="text-sm group-hover:translate-x-1 inline-block transition"
                          style="color: #ad7180;">
                        Cadastrar flor →
                    </span>

                </a>

                <!-- Comunidade -->
                <a href="{{ route('flowers.index') }}"
                   class="group block rounded-2xl p-8 transition duration-300 hover:-translate-y-1"
                   style="background: #fffdf9; border: 1px solid #eee4dc; box-shadow: 0 8px 25px rgba(100,70,60,0.04);">

                    <span class="block text-sm tracking-widest mb-8"
                          style="color: #b47b83;">
                        03
                    </span>

                    <h2 class="text-2xl mb-3"
                        style="color: #594744; font-family: Georgia, serif;">
                        Jardim coletivo
                    </h2>

                    <p class="text-sm leading-relaxed mb-7"
                       style="color: #91827c;">
                        Conheça as flores compartilhadas
                        por outras pessoas da comunidade.
                    </p>

                    <span class="text-sm group-hover:translate-x-1 inline-block transition"
                          style="color: #ad7180;">
                        Conhecer flores →
                    </span>

                </a>

            </div>

            <!-- Rodapé decorativo -->
            <div class="mt-16 pt-6 text-center"
                 style="border-top: 1px solid #eadfd6;">

                <p class="text-xs tracking-[0.2em]"
                   style="color: #b49a91; font-family: Georgia, serif;">
                    SAKURAMI FLOWERS · CULTIVANDO BELEZA EM CADA PÁGINA
                </p>

            </div>

        </div>

    </div>

</x-app-layout>
