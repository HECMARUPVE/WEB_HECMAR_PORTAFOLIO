document.addEventListener('DOMContentLoaded', () => {

    // ===== Menu hamburguesa (igual que en las demas paginas) =====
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

    // ===== Mostrar / ocultar contraseña =====
    document.querySelectorAll('.btn-ver').forEach(boton => {
        boton.addEventListener('click', () => {
            const input = boton.parentElement.querySelector('input');
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            boton.querySelector('i').className = visible ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
            boton.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
            boton.title = visible ? 'Mostrar contraseña' : 'Ocultar contraseña';
        });
    });

    // ===== Ventana de edicion =====
    const modal = document.getElementById('modal-editar');
    const campos = {
        id: document.getElementById('editar-id'),
        idTexto: document.getElementById('editar-id-texto'),
        nombre: document.getElementById('editar-nombre'),
        correo: document.getElementById('editar-correo'),
        password: document.getElementById('editar-password'),
        rol: document.getElementById('editar-rol'),
        notaRol: document.getElementById('nota-rol'),
    };

    document.querySelectorAll('.btn-accion.editar').forEach(boton => {
        boton.addEventListener('click', () => {
            const d = boton.dataset;
            const soyYo = d.yo === '1';

            campos.id.value = d.id;
            campos.idTexto.textContent = '#' + d.id;
            campos.nombre.value = d.nombre;
            campos.correo.value = d.correo;
            campos.password.value = '';
            campos.password.type = 'password';
            campos.rol.value = d.rol;

            // un admin no puede bajarse a si mismo a usuario estandar
            campos.rol.querySelector('option[value="2"]').disabled = soyYo;
            campos.notaRol.hidden = !soyYo;

            modal.showModal();
            campos.nombre.focus();
        });
    });

    document.getElementById('cerrar-modal').addEventListener('click', () => modal.close());

    // clic fuera de la tarjeta cierra la ventana
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.close();
    });

    // ===== Switch de estado en tiempo real (fetch: guarda en la base sin recargar) =====
    const avisos = document.getElementById('avisos');

    function mostrarAviso(ok, mensajes) {
        const caja = document.createElement('div');
        caja.className = 'admin-aviso ' + (ok ? 'exito' : 'error');
        caja.setAttribute('role', ok ? 'status' : 'alert');
        mensajes.forEach(texto => {
            const p = document.createElement('p');
            p.innerHTML = `<i class="fa-solid ${ok ? 'fa-circle-check' : 'fa-circle-exclamation'}" aria-hidden="true"></i> `;
            p.append(texto);   // texto plano: nunca se interpreta como HTML
            caja.append(p);
        });
        avisos.replaceChildren(caja);
    }

    document.querySelectorAll('.form-switch').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const boton = form.querySelector('.switch');
            if (boton.disabled) return;
            boton.disabled = true;

            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'fetch' },
                });

                // la sesion se cerro (p. ej. desactivaron esta cuenta): al login
                if (resp.status === 401) {
                    location.href = 'login.php?cuenta=inactiva';
                    return;
                }

                const datos = await resp.json();
                if (datos.ok) {
                    boton.setAttribute('aria-checked', String(datos.activo));
                    boton.title = datos.activo ? 'Clic para desactivar' : 'Clic para activar';
                    form.closest('tr').classList.toggle('inactivo', !datos.activo);
                    document.getElementById('cuenta-total').textContent = datos.total;
                    document.getElementById('cuenta-activos').textContent = datos.activos;
                    document.getElementById('cuenta-inactivos').textContent = datos.total - datos.activos;
                }
                mostrarAviso(datos.ok, datos.mensajes);
            } catch {
                form.submit();   // si fetch falla, se envia el formulario normal (recarga la pagina)
            } finally {
                boton.disabled = false;
            }
        });
    });

    // ===== Confirmar antes de eliminar =====
    document.querySelectorAll('.form-eliminar').forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!confirm(`¿Eliminar a "${form.dataset.nombre}"? Esta accion no se puede deshacer.`)) {
                e.preventDefault();
            }
        });
    });

    // ===== Buscador (la busqueda la hace el servidor sobre todos los usuarios) =====
    const filtros = document.querySelector('.admin-filtros');
    const buscar = document.getElementById('buscar');
    let espera;

    // busca solo al dejar de escribir medio segundo
    buscar.addEventListener('input', () => {
        clearTimeout(espera);
        espera = setTimeout(() => filtros.requestSubmit(), 500);
    });

    // tras recargar con una busqueda, el cursor regresa al final del texto para seguir escribiendo
    if (buscar.value) {
        buscar.focus();
        buscar.setSelectionRange(buscar.value.length, buscar.value.length);
    }
});
