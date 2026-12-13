// ===== Menu hamburguesa (para las paginas que no traen su propio script) =====
document.addEventListener('DOMContentLoaded', () => {
    const hamburguesa = document.getElementById('hamburguesa');
    const navmenu = document.getElementById('nav-menu');
    if (!hamburguesa || !navmenu) return;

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
});

// ===== Pagina 403: cuenta regresiva antes de redirigir (el servidor manda "Refresh") =====
document.addEventListener('DOMContentLoaded', () => {
    const cuenta = document.getElementById('cuenta-regresiva');
    if (!cuenta) return;
    let n = parseInt(cuenta.textContent, 10);
    const reloj = setInterval(() => {
        n = Math.max(0, n - 1);
        cuenta.textContent = n;
        if (n === 0) clearInterval(reloj);
    }, 1000);
});
