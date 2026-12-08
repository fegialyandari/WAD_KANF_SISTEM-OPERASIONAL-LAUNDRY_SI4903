<<<<<<< HEAD

=======
>>>>>>> origin/Ilham_Modul_Layanan_&_Tarif
<aside class="sidebar">

    <div class="sidebar-title">
        MENU NAVIGASI
    </div>

    <nav class="sidebar-menu">

<<<<<<< HEAD
        <a href="#" class="sidebar-link">
=======
        <a href="{{ route('pesanan.index') }}"
           class="sidebar-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
>>>>>>> origin/Ilham_Modul_Layanan_&_Tarif
            <span>🧾</span>
            Pesanan
        </a>

        <a href="#" class="sidebar-link">
            <span>🧺</span>
            Mesin Cuci
        </a>

<<<<<<< HEAD
        <a href="{{ route('pelanggan.index') }}"
            class="sidebar-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
=======
        <a href="#" class="sidebar-link">
>>>>>>> origin/Ilham_Modul_Layanan_&_Tarif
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

<<<<<<< HEAD
</aside>
=======
</aside>
>>>>>>> origin/Ilham_Modul_Layanan_&_Tarif
