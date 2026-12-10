<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Distribuidora Licores JP</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #111827;
      color: #f9fafb;
      padding: 16px;
    }
    .card {
      width: 100%;
      max-width: 380px;
      background: #1f2937;
      border: 1px solid #374151;
      border-radius: 12px;
      padding: 28px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
    }
    h1 { font-size: 1.4rem; margin-bottom: 6px; }
    p.sub { font-size: 0.9rem; color: #9ca3af; margin-bottom: 20px; }
    .field { margin-bottom: 14px; }
    label { display: block; font-size: 0.85rem; margin-bottom: 6px; color: #d1d5db; }
    input {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #4b5563;
      background: #111827;
      color: #fff;
      font-size: 0.95rem;
    }
    input:focus { outline: none; border-color: #f59e0b; }
    button {
      width: 100%;
      padding: 11px;
      border: none;
      border-radius: 8px;
      background: #f59e0b;
      color: #111827;
      font-weight: bold;
      font-size: 0.95rem;
      cursor: pointer;
      margin-top: 6px;
    }
    button:hover { background: #d97706; }
    .msg {
      margin-top: 14px;
      font-size: 0.85rem;
      padding: 10px;
      border-radius: 8px;
      display: none;
      word-break: break-all;
    }
    .msg.ok { display: block; background: rgba(16, 185, 129, 0.15); color: #6ee7b7; border: 1px solid #10b981; }
    .msg.err { display: block; background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: 1px solid #ef4444; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Iniciar sesión</h1>
    <p class="sub">Distribuidora-Licores-JP · Acceso API</p>

    <form id="loginForm">
      <div class="field">
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required placeholder="admin@licoresjp.com" />
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required placeholder="••••••••" />
      </div>
      <button type="submit">Ingresar</button>
    </form>

    <div id="statusBox" class="msg"></div>
  </div>

  <script>
    const form = document.getElementById('loginForm');
    const box = document.getElementById('statusBox');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      box.className = 'msg';
      box.textContent = 'Validando credenciales...';
      box.style.display = 'block';

      const payload = {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value
      };

      try {
        const res = await fetch('/api/login', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (!res.ok) {
          box.className = 'msg err';
          box.textContent = data.message || 'Error al iniciar sesión.';
          return;
        }

        localStorage.setItem('sanctum_token', data.token);
        box.className = 'msg ok';
        box.textContent = 'Autenticado. Token guardado en localStorage.';
      } catch (err) {
        box.className = 'msg err';
        box.textContent = 'Error de conexión con el servidor.';
      }
    });
  </script>
</body>
</html>
