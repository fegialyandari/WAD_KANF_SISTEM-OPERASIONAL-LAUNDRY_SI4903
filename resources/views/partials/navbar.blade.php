
<header class="app-navbar">
    <div class="navbar-left">
        <span class="app-brand">Sistem Operasional Laundry</span>
    </div>

    <div class="navbar-right">
        <span class="user-info">
            {{ auth()->user()->name }}
            ({{ ucfirst(auth()->user()->role) }})
        </span>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</header>
