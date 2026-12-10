<nav x-data="{ open: false, profileOpen: false }"
     class="w-full px-5 pt-5 bg-transparent">

    <div class="w-full min-h-[78px] px-5 md:px-8 flex items-center justify-between gap-4 rounded-2xl border border-white/90 bg-white/80 backdrop-blur-md shadow-sm">

        <div class="hidden md:flex flex-1 items-center justify-between gap-4">

            <a href="{{ route('dashboard') }}"
               class="px-6 py-3 rounded-full text-sm font-semibold uppercase transition duration-300 {{ request()->routeIs('dashboard') ? 'bg-[#ca8f9b] text-white' : 'text-[#62565a] hover:bg-[#f3e5e7]' }}">
                Início
            </a>

            <a href="{{ route('flowers.index') }}"
               class="px-4 py-3 rounded-full text-sm font-semibold uppercase transition duration-300 text-[#62565a] hover:bg-[#f3e5e7]">
                Jardim da Comunidade
            </a>

            <a href="{{ route('flowers.my-garden') }}"
               class="px-4 py-3 rounded-full text-sm font-semibold uppercase transition duration-300 text-[#62565a] hover:bg-[#f3e5e7]">
                Meu Jardim
            </a>

            <a href="{{ route('flowers.create') }}"
               class="px-4 py-3 rounded-full text-sm font-semibold uppercase transition duration-300 text-[#62565a] hover:bg-[#f3e5e7]">
                Cadastrar flor
            </a>

        </div>

        <!-- Perfil -->
        <div class="hidden md:block relative ml-3">

            <button
                @click="profileOpen = !profileOpen"
                class="flex items-center gap-2 text-sm font-medium text-[#62565a] hover:text-[#a65d70] transition"
            >
                {{ Auth::user()->name }}
                <span class="text-xs">⌄</span>
            </button>

            <div
                x-show="profileOpen"
                @click.outside="profileOpen = false"
                x-transition
                x-cloak
                class="absolute right-0 mt-4 w-48 bg-white border border-[#eee5dc] rounded-xl shadow-lg py-2 z-50"
            >
                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-3 text-sm text-[#62565a] hover:bg-[#faf0f1] hover:text-[#a65d70]">
                    Meu perfil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full text-left px-4 py-3 text-sm text-[#62565a] hover:bg-[#faf0f1] hover:text-[#a65d70]">
                        Sair da conta
                    </button>
                </form>
            </div>

        </div>

        <!-- Botão mobile -->
        <button
            @click="open = !open"
            class="md:hidden text-[#62565a] p-2"
            aria-label="Abrir menu"
        >
            <span x-show="!open" class="text-2xl">☰</span>
            <span x-show="open" class="text-2xl">×</span>
        </button>

        <!-- Menu mobile -->
        <div
            x-show="open"
            x-transition
            x-cloak
            class="absolute left-5 right-5 top-24 md:hidden bg-white/95 backdrop-blur-md border border-white rounded-2xl shadow-lg p-4 z-50"
        >

            <div class="flex flex-col gap-2">

                <a href="{{ route('dashboard') }}"
                   class="px-4 py-3 rounded-xl text-sm text-[#62565a] hover:bg-[#f3e5e7]">
                    Início
                </a>

                <a href="{{ route('flowers.index') }}"
                   class="px-4 py-3 rounded-xl text-sm text-[#62565a] hover:bg-[#f3e5e7]">
                    Jardim da Comunidade
                </a>

                <a href="{{ route('flowers.my-garden') }}"
                   class="px-4 py-3 rounded-xl text-sm text-[#62565a] hover:bg-[#f3e5e7]">
                    Meu Jardim
                </a>

                <a href="{{ route('flowers.create') }}"
                   class="px-4 py-3 rounded-xl text-sm text-[#62565a] hover:bg-[#f3e5e7]">
                    Cadastrar flor
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="px-4 py-3 rounded-xl text-sm text-[#62565a] hover:bg-[#f3e5e7]">
                    Meu perfil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full text-left px-4 py-3 rounded-xl text-sm text-[#62565a] hover:bg-[#f3e5e7]">
                        Sair da conta
                    </button>
                </form>

            </div>
        </div>

    </div>
</nav>
