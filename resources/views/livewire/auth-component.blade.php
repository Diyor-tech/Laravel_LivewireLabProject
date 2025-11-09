<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#0a0025] via-[#160040] to-[#0a001a] text-white font-['Poppins']">
    <div class="w-[420px] bg-white/10 backdrop-blur-xl border border-purple-500/40 shadow-[0_0_25px_5px_rgba(168,85,247,0.4)] rounded-3xl p-8 transition-all duration-500 text-white">

        {{-- Вкладки --}}
        <div class="flex justify-between items-center mb-6 border-b border-white/20 pb-2 pt-6">
            <h2 class="text-xl font-semibold tracking-wide {{ $tab === 'login' ? 'text-purple-300' : 'text-gray-400' }}">
                {{ $tab === 'login' ? 'Вход в систему' : 'Регистрация' }}
            </h2>
            <button wire:click="switchTab('{{ $tab === 'login' ? 'register' : 'login' }}')"
                    class="text-sm text-blue-300 hover:text-blue-400 transition-all duration-300">
                {{ $tab === 'login' ? 'Регистрация' : 'Войти' }}
            </button>
        </div>

        {{-- Форма входа --}}
        @if ($tab === 'login')
            <div class="space-y-6">
                <div class="relative">
                    <input type="text" wire:model.defer="name" placeholder="Имя пользователя"
                           class="w-full bg-transparent border-b border-gray-600 focus:border-purple-400 outline-none py-2 px-1 text-white placeholder-gray-400 focus:shadow-[0_0_8px_#a855f7] rounded-sm transition-all duration-300">
                    @error('name')
                    <span class="absolute left-0 text-xs text-red-400 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative">
                    <input type="password" wire:model.defer="password" placeholder="Пароль"
                           class="w-full bg-transparent border-b border-gray-600 focus:border-purple-400 outline-none py-2 px-1 text-white placeholder-gray-400 focus:shadow-[0_0_8px_#a855f7] rounded-sm transition-all duration-300">
                    @error('password')
                    <span class="absolute left-0 text-xs text-red-400 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <button wire:click="loginUser"
                        class="w-full py-2 rounded-xl bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 transition-all shadow-lg shadow-purple-800/50 font-semibold">
                    Войти
                </button>
            </div>
        @endif

        {{-- Регистрация --}}
        @if ($tab === 'register')
            <div class="space-y-6">
                <div class="relative">
                    <input type="text" wire:model.defer="name" placeholder="Имя пользователя"
                           class="w-full bg-transparent border-b border-gray-600 focus:border-blue-400 outline-none py-2 px-1 text-white placeholder-gray-400 focus:shadow-[0_0_8px_#3b82f6] rounded-sm transition-all duration-300">
                    @error('name')
                    <span class="absolute left-0 text-xs text-red-400 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative">
                    <input type="email" wire:model.defer="email" placeholder="Электронная почта"
                           class="w-full bg-transparent border-b border-gray-600 focus:border-blue-400 outline-none py-2 px-1 text-white placeholder-gray-400 focus:shadow-[0_0_8px_#3b82f6] rounded-sm transition-all duration-300">
                    @error('email')
                    <span class="absolute left-0 text-xs text-red-400 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative">
                    <input type="password" wire:model.defer="password" placeholder="Пароль (мин. 8 символов)"
                           class="w-full bg-transparent border-b border-gray-600 focus:border-blue-400 outline-none py-2 px-1 text-white placeholder-gray-400 focus:shadow-[0_0_8px_#3b82f6] rounded-sm transition-all duration-300">
                    @error('password')
                    <span class="absolute left-0 text-xs text-red-400 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <button wire:click="registerUser"
                        class="w-full py-2 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 transition-all shadow-lg shadow-blue-800/50 font-semibold">
                    Зарегистрироваться
                </button>
            </div>
        @endif

        {{-- Сообщение --}}
        @if ($message)
            <div class="mt-6 text-center text-sm font-semibold {{ str_contains($message, '❌') ? 'text-red-400' : 'text-green-400' }}">
                {{ $message }}
            </div>
        @endif
    </div>
</div>
