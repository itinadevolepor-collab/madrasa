<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Madrasa</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Navbar custom styles */
        .navbar-custom {
          background: #000 !important;
          height: 64px;
          box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .navbar-custom .navbar-brand { color: #fff; font-size: 1.25rem; }
        .nav-main { display:flex; gap:1.6rem; align-items:center; list-style:none; }
        .nav-main .nav-link { color: rgba(255,255,255,0.85); padding: .5rem .25rem; font-weight:500; }
        .nav-main .nav-link:hover { color: #fff; }
        .nav-main .has-dropdown .nav-link::after { content: '\25BE'; margin-left: .45rem; font-size: .7rem; opacity: .85; }
        .user-btn { background: rgba(255,255,255,0.06); color: #fff; border-radius: 8px; padding: 6px 12px; border: 1px solid rgba(255,255,255,0.08); }
        .hero-overlay-content h1, .hero-overlay-content p { color: #fff; }
        /* Login modal simplified card style */
        .login-modal .modal-dialog { max-width: 480px; }
        .login-modal .modal-content {
          border-radius: 12px;
          box-shadow: 0 12px 40px rgba(0,0,0,0.12);
          border: none;
          overflow: hidden;
        }
        .login-modal .modal-body { padding: 2rem; }
        .login-modal .login-card { text-align: center; padding: 10px 20px; }
        .login-modal .login-card h2 { margin-bottom: 1.25rem; font-weight:700; }
        .login-modal .form-control { border-radius: 6px; height:46px; }
        .login-modal .btn-login {
          background: #3fb05b;
          border: none;
          color: #fff;
          padding: 12px 28px;
          border-radius: 8px;
          width: 100%;
          font-weight:600;
          box-shadow: 0 8px 20px rgba(63,176,91,0.18);
        }
        .login-modal .small-muted { color:#6c757d; }
    </style>
</head>
<body>
@php $isHome = request()->routeIs('home'); @endphp
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
  <div class="container d-flex align-items-center">
    <a class="navbar-brand fw-bold text-white me-4" href="{{ route('home') }}">MADRASA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsMain" aria-controls="navbarsMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsMain">
      <ul class="navbar-nav mx-auto nav-main">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
        <li class="nav-item">
            @if(session('authenticated') || auth()->check())
                <a class="nav-link" href="{{ route('result') }}">Result</a>
            @else
                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#resultModal">Result</a>
            @endif
        </li>
        @guest
            <li class="nav-item"><a class="nav-link" href="{{ route('student.login') }}">Student Login</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.login') }}">Admin Login</a></li>
        @endguest
        @auth
            <li class="nav-item">
                <span class="nav-link">Hello, {{ Auth::user()->name }}</span>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ Auth::user()->role === 'admin' ? route('admin.logout') : route('student.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

@yield('content')

<!-- Result login modal -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content login-modal">
      <div class="modal-body">
        <div class="login-card">
          <h2>Login</h2>
          <form id="resultLoginForm">
            @csrf
            <div class="mb-3 text-start">
              <label class="form-label">Email</label>
              <input type="text" name="userid" class="form-control" placeholder="Email">
            </div>
            <div class="mb-3 text-start">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
            <div id="resultLoginError" class="text-danger small d-none mb-2 text-start"></div>
            <div class="mt-3">
              <button type="submit" class="btn btn-login">Login</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('resultLoginForm');
  const errorEl = document.getElementById('resultLoginError');
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    errorEl.classList.add('d-none');
    const data = new FormData(form);

    try {
      const resp = await fetch("{{ route('result.login') }}", {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        },
        body: data
      });

      if (!resp.ok) {
        const json = await resp.json().catch(()=>({message: 'Login failed'}));
        errorEl.textContent = json.message || 'Invalid credentials';
        errorEl.classList.remove('d-none');
        return;
      }

      // success
      // close modal and redirect to /result
      const modalEl = document.getElementById('resultModal');
      const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      modal.hide();
      window.location.href = "{{ route('result') }}";

    } catch (err) {
      errorEl.textContent = 'An error occurred';
      errorEl.classList.remove('d-none');
    }
  });
});
</script>
@yield('scripts')
</body>
</html>
