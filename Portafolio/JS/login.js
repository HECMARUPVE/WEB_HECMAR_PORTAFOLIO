document.addEventListener('DOMContentLoaded', () => {

    // ===== Menu hamburguesa (igual que en index.php) =====
    const hamburguesa = document.getElementById('hamburguesa');
    const navmenu = document.getElementById('nav-menu');

    function cerrarMenu() {
        hamburguesa.classList.remove('active');
        navmenu.classList.remove('active');
        hamburguesa.setAttribute('aria-expanded', 'false');
    }

    hamburguesa.addEventListener('click', () => {
        const abierto = navmenu.classList.toggle('active');
        hamburguesa.classList.toggle('active', abierto);
        hamburguesa.setAttribute('aria-expanded', String(abierto));
    });

    navmenu.querySelectorAll('a').forEach(link => link.addEventListener('click', cerrarMenu));

    document.addEventListener('click', (e) => {
        if (!hamburguesa.contains(e.target) && !navmenu.contains(e.target)) cerrarMenu();
    });

    // ===== Pestañas: Iniciar sesion / Registrarse =====
    const tarjeta = document.querySelector('.login-form');
    const tabs = document.querySelectorAll('.login-tab');
    const paneles = {
        login: document.getElementById('formulario-login'),
        registro: document.getElementById('formulario-registro'),
    };
    const estado = document.getElementById('login-estado');
    const erroresServidor = document.querySelector('.login-errores');

    function mostrarEstado(texto, tipo) {
        estado.textContent = texto;
        estado.className = 'form-estado ' + tipo;
    }

    function cambiarPestana(nombre) {
        tarjeta.dataset.pestana = nombre;
        tabs.forEach(tab => tab.setAttribute('aria-selected', String(tab.dataset.tab === nombre)));
        Object.entries(paneles).forEach(([clave, panel]) => { panel.hidden = clave !== nombre; });
        mostrarEstado('', '');
        if (erroresServidor) erroresServidor.remove();  // los errores eran de la otra pestaña
        history.replaceState(null, '', nombre === 'registro' ? 'login.php?tab=registro' : 'login.php');
        paneles[nombre].querySelector('input:not([type=hidden])').focus();
    }

    tabs.forEach(tab => tab.addEventListener('click', () => cambiarPestana(tab.dataset.tab)));

    // enlaces "¿No tienes cuenta?" / "¿Ya tienes cuenta?"
    document.querySelectorAll('[data-ir]').forEach(enlace => {
        enlace.addEventListener('click', (e) => {
            e.preventDefault();
            cambiarPestana(enlace.dataset.ir);
        });
    });

    // ===== Mostrar / ocultar contraseña (cada campo tiene su ojito) =====
    document.querySelectorAll('.btn-ver').forEach(btn => {
        const input = btn.parentElement.querySelector('input');
        btn.addEventListener('click', () => {
            const oculto = input.type === 'password';
            input.type = oculto ? 'text' : 'password';
            btn.innerHTML = oculto
                ? '<i class="fa-solid fa-eye-slash" aria-hidden="true"></i>'
                : '<i class="fa-solid fa-eye" aria-hidden="true"></i>';
            btn.setAttribute('aria-label', oculto ? 'Ocultar contraseña' : 'Mostrar contraseña');
            btn.title = btn.getAttribute('aria-label');
        });
    });

    // quitar el borde rojo cuando el usuario corrige
    document.querySelectorAll('.login-panel input').forEach(input => {
        input.addEventListener('input', () => input.classList.remove('invalido'));
    });

    function marcar(input, mensaje) {
        input.classList.add('invalido');
        input.focus();
        mostrarEstado(mensaje, 'error');
        return false;
    }

    const correoValido = (valor) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor);

    // ===== Validacion antes de enviar (PHP vuelve a validar todo) =====
    paneles.login.addEventListener('submit', (e) => {
        const correo = document.getElementById('correo-login');
        const password = document.getElementById('password-login');

        const ok =
            (correoValido(correo.value.trim()) || marcar(correo, 'Escribe un correo valido.')) &&
            (password.value !== '' || marcar(password, 'Escribe tu contraseña.'));

        if (!ok) e.preventDefault();
    });

    paneles.registro.addEventListener('submit', (e) => {
        const nombre = document.getElementById('nombre-registro');
        const correo = document.getElementById('correo-registro');
        const password = document.getElementById('password-registro');
        const confirmar = document.getElementById('confirmar-registro');

        const ok =
            (nombre.value.trim() !== '' || marcar(nombre, 'Escribe tu nombre.')) &&
            (correoValido(correo.value.trim()) || marcar(correo, 'Escribe un correo valido.')) &&
            (password.value.length >= 8 || marcar(password, 'La contraseña debe tener al menos 8 caracteres.')) &&
            (password.value === confirmar.value || marcar(confirmar, 'Las contraseñas no coinciden.'));

        if (!ok) e.preventDefault();
    });
});
