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
      <a href="{{ route('profile.edit') }}" class="admin-user text-decoration-none">
        <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('assets admin/images/avatar/avatar-1.jpg') }}"
          alt="Foto profil {{ Auth::user()->name }}" class="rounded-circle"
          style="width: 36px; height: 36px; object-fit: cover;">
        <span>
          <strong class="d-block">{{ Auth::user()->name }}</strong>
          <span>{{ Auth::user()->role }}</span>
          @if (session('last_login'))
            <small class="d-block">Login terakhir: {{ session('last_login') }}</small>
          @endif
        </span>
      </a>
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
