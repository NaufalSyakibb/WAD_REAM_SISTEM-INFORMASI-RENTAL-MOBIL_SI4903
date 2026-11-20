<div class="navbar">
    <div class="navbar-brand">🚗 Rental Mobil</div>
    <div class="navbar-user">
        <span>{{ auth()->user()->name }}</span>
        <span class="badge-role badge-role-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</div>
