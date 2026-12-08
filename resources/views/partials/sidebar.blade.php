<aside class="sidebar">

    <div class="sidebar-title">
        MENU NAVIGASI
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('pesanan.index') }}"
           class="sidebar-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
            <span>🧾</span>
            Pesanan
        </a>

        <a href="{{ route('mesincuci.index') }}" 
            class="sidebar-link {{ request()->routeIs('mesincuci.*') ? 'active' : '' }}">
            <span>🧺</span>
            Mesin Cuci
        </a>

        <a href="{{ route('pelanggan.index') }}"
            class="sidebar-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <span>👥</span>
            Pelanggan
        </a>

        <a href="{{ route('bahan.index') }}"
           class="sidebar-link {{ request()->routeIs('bahan.*') ? 'active' : '' }}">
            <span>🧴</span>
            Bahan Pembersih
        </a>

        <a href="{{ route('supplier.index') }}"
           class="sidebar-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
            <span>🚚</span>
            Supplier
        </a>

    </nav>

</aside>
