{{-- start header  --}}
<nav class="topbar">
  <div class="topbar-left">
    <span class="address-pill"><i class="ti ti-world"></i> 127.0.0.1:8000/admin</span>
  </div>

  <div class="topbar-tools">
    <button class="tool-btn" type="button" aria-label="notifications">
      <i class="ti ti-bell"></i>
      <span class="badge-count">2</span>
    </button>
    <button class="tool-btn" type="button" aria-label="settings">
      <i class="ti ti-settings"></i>
    </button>
    @if (Auth::check())
      <div class="admin-user">
        <strong>{{ Auth::user()->name }}</strong>
        <span>{{ Auth::user()->role }}</span>
        @if (session('last_login'))
          <small class="d-block">Login terakhir: {{ session('last_login') }}</small>
        @endif
      </div>
      <form method="POST" action="{{ route('auth.logout') }}">
        @csrf
        <button type="submit" class="logout-btn"><i class="ti ti-logout"></i><span>Logout</span></button>
      </form>
    @else
      <div class="avatar" aria-label="user profile">?</div>
      <a href="{{ route('auth') }}" class="tool-btn">Login</a>
    @endif
  </div>
</nav>
{{-- end header  --}}
