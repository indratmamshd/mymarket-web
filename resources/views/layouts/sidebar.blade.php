@php
    // [Nama menu, nama route, pola route untuk menu aktif]
$menu = [
    ['Dashboard',          'dashboard',         'dashboard'],
    ['Products',           'products.index',    'products.index|products.create|products.edit'],
    ['Ingredients',        'ingredients.index', 'ingredients.*'],
    ['Product Recipes',    'recipes.pilih',     'recipes.*|products.recipes.*'],
    ['Expenses',           'expenses.pilih',    'expenses.*|products.expenses.*'],
    ['Profit Simulations', 'simulations.index', 'simulations.*'],
    ['Pricing',            'pricing.pilih',     'pricing.*|products.pricing.*'],
];
@endphp

<aside class="mm-sidebar">
    <a href="{{ route('dashboard') }}" class="mm-brand">MyMarket</a>

    <div class="mm-search">
        <input type="search" id="cariMenu" placeholder="⌕  Cari menu..." aria-label="Cari menu">
    </div>

    <nav class="mm-menu">
        @foreach ($menu as [$nama, $route, $pola])
            <a href="{{ $route && Route::has($route) ? route($route) : '#' }}"
               class="{{ request()->routeIs(...explode('|', $pola)) ? 'aktif' : '' }}">{{ $nama }}</a>
        @endforeach
    </nav>

    <details class="mm-user">
        <summary>
            <span class="mm-avatar"></span>
            <span>{{ Auth::user()->name }}</span>
        </summary>
        <div class="mm-user-menu">
            <a href="{{ route('profile.edit') }}">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </details>
</aside>

<script>
    // Menyaring menu sesuai ketikan
    document.getElementById('cariMenu').addEventListener('input', function () {
        const kata = this.value.toLowerCase();
        document.querySelectorAll('.mm-menu a').forEach((link) => {
            link.style.display = link.textContent.toLowerCase().includes(kata) ? '' : 'none';
        });
    });
</script>