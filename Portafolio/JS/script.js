document.addEventListener('DOMContentLoaded', () => {
    const hamburguesa = document.getElementById('hamburguesa');
    const navmenu = document.querySelector('.navmenu');
    const navLinks = document.querySelectorAll('.navmenu a');

    function cerrarMenu() {
        hamburguesa.classList.remove('active');
        navmenu.classList.remove('active');
        hamburguesa.setAttribute('aria-expanded', 'false');
    }

    // 1. abrir y cerrar el menu al hacer click en el boton hamburguesa (☰ → ✕)
    hamburguesa.addEventListener('click', () => {
        const abierto = navmenu.classList.toggle('active');
        hamburguesa.classList.toggle('active', abierto);
        hamburguesa.setAttribute('aria-expanded', String(abierto));
    })

    // 2 cerrar el menu cuando el usuario haga click en cualquier enlace
    navLinks.forEach(link => link.addEventListener('click', cerrarMenu))

    // 3 cerrar el menu al hacer click fuera de la navegacion
    document.addEventListener('click', (e) => {
        if (!hamburguesa.contains(e.target) && !navmenu.contains(e.target)) cerrarMenu();
    })

})

// ===== Tarjetas de actividades: voltear y regresar =====
document.querySelectorAll('.actividad-tarjeta').forEach(tarjeta => {
    const btnInfo = tarjeta.querySelector('.btn-info');
    const btnRegresar = tarjeta.querySelector('.btn-regresar');

    btnInfo.addEventListener('click', () => {
        tarjeta.classList.add('volteada');     // gira la tarjeta
    })

    btnRegresar.addEventListener('click', () => {
        tarjeta.classList.remove('volteada');  // regresa al frente
    })
})

// ===== Curriculum: vista previa flotante desde "Más información" =====
// Se dibuja con PDF.js en <canvas>, asi el visor no muestra boton de descargar ni imprimir.
const btnCV = document.getElementById('btn-cv');
const modalCV = document.getElementById('modal-cv');

if (btnCV && modalCV) {
    const visorCV = document.getElementById('visor-cv');
    let cvCargado = false;

    async function dibujarCV() {
        if (cvCargado) return;
        cvCargado = true;

        if (typeof pdfjsLib === 'undefined') {
            visorCV.innerHTML = '<p class="modal-cv-cargando">No se pudo cargar el visor. Revisa tu conexion a internet.</p>';
            cvCargado = false;
            return;
        }

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        try {
            const pdf = await pdfjsLib.getDocument(visorCV.dataset.src).promise;
            visorCV.innerHTML = '';
            const ancho = visorCV.clientWidth - 32;            // espacio disponible
            const nitidez = window.devicePixelRatio || 1;      // se ve nitido en pantallas retina

            for (let n = 1; n <= pdf.numPages; n++) {
                const pagina = await pdf.getPage(n);
                const base = pagina.getViewport({ scale: 1 });
                const escala = Math.min(ancho / base.width, 1.6);
                const vista = pagina.getViewport({ scale: escala * nitidez });

                const canvas = document.createElement('canvas');
                canvas.className = 'modal-cv-pagina';
                canvas.width = vista.width;
                canvas.height = vista.height;
                canvas.style.width = (vista.width / nitidez) + 'px';
                canvas.setAttribute('aria-label', 'Pagina ' + n + ' del curriculum');
                visorCV.appendChild(canvas);

                await pagina.render({ canvasContext: canvas.getContext('2d'), viewport: vista }).promise;
            }
        } catch (error) {
            console.error('Error al mostrar el CV:', error);
            visorCV.innerHTML = '<p class="modal-cv-cargando">No se pudo mostrar el curriculum.</p>';
            cvCargado = false;
        }
    }

    btnCV.addEventListener('click', () => {
        modalCV.showModal();
        document.body.style.overflow = 'hidden';  // evita que la pagina se mueva detras
        dibujarCV();
    })

    document.getElementById('cerrar-cv').addEventListener('click', () => modalCV.close());

    // cerrar al hacer click afuera de la ventana (en el fondo oscuro)
    modalCV.addEventListener('click', (e) => {
        const r = modalCV.getBoundingClientRect();
        const afuera = e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
        if (afuera) modalCV.close();
    })

    // sin menu de "Guardar imagen como..." sobre las paginas
    visorCV.addEventListener('contextmenu', (e) => e.preventDefault());

    modalCV.addEventListener('close', () => {
        document.body.style.overflow = '';
        btnCV.focus();
    })
}

// ===== Barras de habilidades: se cargan al llegar a la seccion =====
const observadorBarras = new IntersectionObserver((entradas, observador) => {
    entradas.forEach(entrada => {
        if (entrada.isIntersecting) {
            entrada.target.querySelectorAll('.progreso').forEach(progreso => {
                progreso.style.width = progreso.dataset.porcentaje + '%';  // toma el porcentaje del html
            })
            observador.unobserve(entrada.target);  // solo se anima una vez
        }
    })
}, { threshold: 0.3 });

document.querySelectorAll('.desarrollo-web, .Habilidades-Blandas').forEach(tarjeta => {
    observadorBarras.observe(tarjeta);
})

// ===== Formulario de contacto: envia el mensaje por correo con EmailJS =====

// >>> PON AQUI TUS 3 DATOS DE EMAILJS (https://dashboard.emailjs.com) <<<
const EMAILJS_PUBLIC_KEY = 'rZH8efVLHX4y6zwS3';    // Account > General > Public Key
const EMAILJS_SERVICE_ID = 'h3cmar07';    // Email Services > Service ID
const EMAILJS_TEMPLATE_ID = 'template_7mhf7xh';  // Email Templates > Settings > Template ID

const formulario = document.getElementById('formulario-contacto');
const btnEnviar = document.getElementById('btn-enviar');
const formEstado = document.getElementById('form-estado');

// muestra un aviso debajo del boton ('exito' o 'error')
function mostrarEstado(texto, tipo) {
    formEstado.textContent = texto;
    formEstado.className = 'form-estado ' + tipo;
}

formulario.addEventListener('submit', async (e) => {
    e.preventDefault();  // evita que la pagina se recargue

    // avisa si la libreria no cargo (por ejemplo, sin internet)
    if (typeof emailjs === 'undefined') {
        mostrarEstado('No se pudo conectar con el servicio de correo. Revisa tu conexion a internet.', 'error');
        return;
    }

    const textoOriginal = btnEnviar.innerHTML;
    btnEnviar.disabled = true;  // evita que se envie dos veces
    btnEnviar.textContent = 'Enviando...';
    mostrarEstado('', '');

    try {
        // toma los campos por su atributo "name": nombre, email, asunto y mensaje
        await emailjs.sendForm(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, formulario, {
            publicKey: EMAILJS_PUBLIC_KEY,
        });
        mostrarEstado('¡Mensaje enviado! Te respondere pronto.', 'exito');
        formulario.reset();
    } catch (error) {
        console.error('Error de EmailJS:', error.status, error.text);
        mostrarEstado('No se pudo enviar el mensaje. Intenta de nuevo mas tarde.', 'error');
    } finally {
        btnEnviar.disabled = false;
        btnEnviar.innerHTML = textoOriginal;
    }
})
// ===== Footer: año actual automatico =====
const anio = document.getElementById('anio');
if (anio) anio.textContent = new Date().getFullYear();
