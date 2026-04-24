<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Absensi Kehadiran</title>
  <style>
    :root{--bg:#f7f9fc;--card:#fff;--accent:#0b64d6;--muted:#666}
    *{box-sizing:border-box;font-family:Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial}
    body{margin:0;background:var(--bg);display:flex;align-items:center;justify-content:center;height:100vh}
    .card{width:min(480px,95%);background:var(--card);border-radius:12px;padding:24px;box-shadow:0 6px 22px rgba(12,36,65,0.08);text-align:center}
    h2{margin-top:0;font-size:20px}
    p{margin:12px 0;color:#333}
    strong{color:#000}
    button{background:var(--accent);color:#fff;border:0;padding:12px 18px;border-radius:10px;cursor:pointer;font-weight:600;font-size:15px}
    button:hover{background:#084ab0}
    .msg{margin-top:16px;font-size:14px}
    .msg.success{color:green}
    .msg.error{color:#c00}
  </style>
</head>
<body>
  <main class="card">
    <h2>Absensi Kehadiran</h2>

    <form method="POST" action="{{ route('absen.store', $nama) }}">
      @csrf
      <p>Nama Tamu:</p>
      <p><strong>{{ $nama }}</strong></p>
      <button type="submit">✅ Masuk</button>
    </form>

    @if(session('success'))
      <p class="msg success">{{ session('success') }}</p>
    @endif
    @if(session('error'))
      <p class="msg error">{{ session('error') }}</p>
    @endif
  </main>
</body>
</html>
