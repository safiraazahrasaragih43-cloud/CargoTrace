@extends('layouts.app')

@section('title', __('Masuk'))

@section('content')
<div class="min-h-[75vh] flex flex-col justify-center items-center py-8 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center space-y-2">
        <div class="inline-flex items-center px-3 py-1 rounded-full bg-sage-100 text-sage-700 text-xs font-bold">
            {{ __('Portal CargoTrace') }}
        </div>
        <h2 class="text-3xl font-extrabold tracking-tight text-espresso-900">
            {{ __('Masuk ke CargoTrace') }}
        </h2>
        <p class="text-sm text-espresso-500">
            {{ __('Visibilitas pengiriman & operasional logistik secara real-time') }}
        </p>
    </div>

    <div class="mt-7 sm:mx-auto sm:w-full sm:max-w-md w-full">
        <div class="bg-white border border-cream-200/80 py-8 px-6 shadow-[0_16px_40px_-14px_rgba(44,39,36,0.08)] rounded-3xl sm:px-10">
            <form class="space-y-5" method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-espresso-800 uppercase tracking-wider mb-1.5">{{ __('Alamat Email') }}</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           value="{{ old('email') }}"
                           placeholder="nama@perusahaan.com"
                           class="block w-full px-4 py-3 bg-cream-100/70 border border-cream-200 rounded-2xl placeholder-espresso-400 text-espresso-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sage-500 focus:border-transparent text-sm transition-all">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-espresso-800 uppercase tracking-wider mb-1.5">{{ __('Kata Sandi') }}</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           placeholder="••••••••"
                           class="block w-full px-4 py-3 bg-cream-100/70 border border-cream-200 rounded-2xl placeholder-espresso-400 text-espresso-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sage-500 focus:border-transparent text-sm transition-all">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                               class="h-4 w-4 text-sage-600 focus:ring-sage-500 border-cream-300 rounded bg-cream-50">
                        <label for="remember" class="ml-2 block text-xs font-medium text-espresso-600">
                            {{ __('Ingat Saya') }}
                        </label>
                    </div>

                    <div class="text-xs">
                        <a href="{{ route('register') }}" class="font-bold text-apricot-600 hover:text-apricot-500">
                            {{ __('Belum punya akun?') }}
                        </a>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="w-full flex justify-center py-3 px-4 rounded-full shadow-lg shadow-apricot-500/25 text-sm font-bold text-white bg-apricot-500 hover:bg-apricot-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-apricot-500 transition-all cursor-pointer">
                        {{ __('Masuk') }}
                    </button>
                </div>
            </form>

            <!-- Quick Role Selector (Admin, Operator, Customer) -->
            <div class="mt-6 pt-5 border-t border-cream-200">
                <p class="text-[11px] font-bold text-espresso-500 uppercase tracking-wider mb-2.5 text-center">{{ __('Pilih Peran Akun') }}</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="selectRole('admin@cargotrace.com', 'password', this)" 
                            class="role-btn p-2.5 rounded-2xl bg-cream-50 hover:bg-apricot-50 border border-cream-200 hover:border-apricot-300 text-center transition-all cursor-pointer group">
                        <span class="block text-xs font-extrabold text-apricot-600 group-hover:scale-105 transition-transform">{{ __('Admin') }}</span>
                        <span class="block text-[10px] text-espresso-500 truncate mt-0.5 font-mono">admin@...</span>
                    </button>
                    <button type="button" onclick="selectRole('operator@cargotrace.com', 'password', this)" 
                            class="role-btn p-2.5 rounded-2xl bg-cream-50 hover:bg-sage-50 border border-cream-200 hover:border-sage-300 text-center transition-all cursor-pointer group">
                        <span class="block text-xs font-extrabold text-sage-700 group-hover:scale-105 transition-transform">{{ __('Operator') }}</span>
                        <span class="block text-[10px] text-espresso-500 truncate mt-0.5 font-mono">operator@...</span>
                    </button>
                    <button type="button" onclick="selectRole('customer@cargotrace.com', 'password', this)" 
                            class="role-btn p-2.5 rounded-2xl bg-cream-50 hover:bg-cream-100 border border-cream-200 hover:border-espresso-300 text-center transition-all cursor-pointer group">
                        <span class="block text-xs font-extrabold text-espresso-800 group-hover:scale-105 transition-transform">{{ __('Customer') }}</span>
                        <span class="block text-[10px] text-espresso-500 truncate mt-0.5 font-mono">customer@...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectRole(email, password, btn) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
    
    document.querySelectorAll('.role-btn').forEach(b => {
        b.classList.remove('ring-2', 'ring-sage-500', 'bg-white', 'shadow-sm');
    });
    if (btn) {
        btn.classList.add('ring-2', 'ring-sage-500', 'bg-white', 'shadow-sm');
    }
}
</script>
@endsection
