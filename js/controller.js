awindow.onload = function () {
  const formRegister = document.getElementById('registerForm');
  const formLogin = document.getElementById('loginForm');

  if (formRegister) {
    formRegister.addEventListener('submit', manejarFormulario);
  }

  if (formLogin) {
    formLogin.addEventListener('submit', manejarFormulario);
  }
};

function manejarFormulario(event) {
  event.preventDefault();

  const form = event.target;
  let url = '';
  let mensajeElemento = null;

  if (form.id === 'registerForm') {
    url = 'insertbd.php';
    mensajeElemento = document.getElementById('messageRegister');
  } else if (form.id === 'loginForm') {
    url = 'loginbd.php';
    mensajeElemento = document.getElementById('messageLogin');
  } else {
    return; // formulario desconocido, no hacer nada
  }

  const datos = new FormData(form);

  fetch(url, {
    method: 'POST',
    body: datos,
  })
    .then((res) => {
      if (!res.ok) throw new Error(`HTTP error ${res.status}`);
      return res.json();
    })
    .then((data) => {
      if (data.estado === 'ok') {
        mensajeElemento.innerHTML = `<div style="color: green;">${data.mensaje || data.mensajes || 'Operación exitosa'}</div>`;
        form.reset();
        if (form.id === 'loginForm') {
          setTimeout(() => {
            mensajeElemento.innerHTML = '';
            window.location.href = 'index.php'; // Redirigir después del login
          }, 1500);
        } else {
          setTimeout(() => (mensajeElemento.innerHTML = ''), 4000);
        }
      } else {
        const mensajes = Array.isArray(data.mensajes) ? data.mensajes.join('<br>') : data.mensaje || data.mensajes || 'Error en la operación';
        mensajeElemento.innerHTML = `<div style="color: red;">${mensajes}</div>`;
        setTimeout(() => (mensajeElemento.innerHTML = ''), 4000);
      }
    })
    .catch((error) => {
      console.error('Error:', error);
      mensajeElemento.innerHTML = '<div style="color: red;">Error de conexión con el servidor</div>';
      setTimeout(() => (mensajeElemento.innerHTML = ''), 4000);
    });
}
