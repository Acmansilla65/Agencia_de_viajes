// 1. FUNCIONES GLOBALES (FUERA)
function disableButton(control1) {
    if (control1) control1.disabled = true;
}

function enableButton(control1) {
    if (control1) control1.disabled = false;
}

async function makeFetchFormRequest(method, url, formOrData) {
    const formData = formOrData instanceof FormData ? formOrData : new FormData(formOrData);
    const response = await fetch(url, { method: method, body: formData });
    return await response.json();
}

async function cargarMisVuelos() {
    const cuerpoTabla = document.getElementById("cuerpoTablaVuelos");
    if (!cuerpoTabla) return;

    try {
        const response = await fetch('Controllers/ConsultaVuelosController.php');
        const result = await response.json();

        if (result.status === "success") {
            cuerpoTabla.innerHTML = "";
            if (result.data.length === 0) {
                cuerpoTabla.innerHTML = '<tr><td >Ningun Vuelo</td></tr>';
            } else {
                result.data.forEach(vuelo => {
                    const fila = document.createElement("tr");
                    fila.innerHTML = `
                        <td>${vuelo.origen.toUpperCase()}</td>
                        <td class="dest-highlight">${vuelo.pais.toUpperCase()}</td>
                        <td>${vuelo.fecha}</td>
                        <td>${vuelo.cantidad}</td>
                        
                    `;
                    cuerpoTabla.appendChild(fila);
                });
            }
        }
    } catch (error) {
        console.error("Error cargando vuelos:", error);
    }
}

document.addEventListener("DOMContentLoaded", () => {
           
    
    const fechaInput = document.getElementById("fecha");
    if (fechaInput) {
        const hoy = new Date();
        const offset = hoy.getTimezoneOffset() * 60000;
        const localISOTime = (new Date(hoy - offset)).toISOString().split('T')[0];

        fechaInput.setAttribute('min', localISOTime);

        if (fechaInput.value < localISOTime && fechaInput.value !== "") {
            fechaInput.value = localISOTime;
        }

        console.log("Fecha mínima establecida en:", localISOTime); 
    }

    cargarMisVuelos();
    

    
    const clockEl = document.getElementById("relojVuelos");
    if (clockEl) {
        setInterval(() => {
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString();
        }, 1000);
    }
    
 

    const continenteSelect = document.getElementById("continente");
    if (continenteSelect) {
        const paisSelect = document.getElementById("pais");
        const paises = {
            africa: ["Marruecos", "Egipto", "Kenia", "Angola", "Sudáfrica", "Madagascar"],
            europa: ["España", "Italia", "Francia", "Alemania", "Reino Unido", "Finlandia"],
            asia: ["Emiratos Árabes Unidos", "Rusia", "China", "Nepal", "Tailandia", "Japón"],
            america: ["Canadá", "Estados Unidos", "México", "Puerto Rico", "Brasil", "Argentina"],
            oceania: ["Indonesia", "Papúa Nueva Guinea", "Islas Salomón", "Fiyi", "Australia", "Nueva Zelanda"]
        };

        continenteSelect.addEventListener("change", () => {
            const continente = continenteSelect.value;
            paisSelect.innerHTML = '<option value="">Selecciona un país</option>';
            if (paises[continente]) {
                paises[continente].forEach(pais => {
                    const option = document.createElement("option");
                    option.value = pais.toLowerCase();
                    option.textContent = pais;
                    paisSelect.appendChild(option);
                });
            }
        });
    }

    const formReserva = document.getElementById("formReserva");
    if (formReserva) {
        const botonReserva = document.getElementById("SubmitReservas");
        formReserva.addEventListener("submit", async function (event) {
            event.preventDefault();
            disableButton(botonReserva);
            try {
                const response = await makeFetchFormRequest('POST', 'Controllers/InsercionReservaController.php', formReserva);
                if (response.status === "success") {
                    alert("✅ ¡Reserva confirmada!");
                    formReserva.reset();
                    cargarMisVuelos(); 
                } else {
                    alert("Atención: " + response.message);
                    if (response.message.includes("iniciar sesión")) {
                        window.location.href = "LoginView.php";
                    }
                }
            } catch (error) {
                console.error("Error reserva:", error);
                alert("Hubo un problema de conexión o un error en el servidor. Revisa la consola.");
            }
            enableButton(botonReserva);
        });
    }

    const InicioSesion = document.getElementById("InicioSesion");
    if (InicioSesion) {
        const botonRegistro = document.getElementById("SubmitPerfilCliente");
        InicioSesion.addEventListener("submit", async function (event) {
            event.preventDefault();
            disableButton(botonRegistro);
            try {
                const response = await makeFetchFormRequest('POST', 'Controllers/InsercionPerfilController.php', InicioSesion);
                if (response.status === "success") {
                    alert("¡Registro completado!");
                    location.reload();
                } else {
                    alert("Error: " + response.message);
                }
            } catch (error) {
                console.error("Error registro:", error);
            }
            enableButton(botonRegistro);
        });
    }

    const loginForm = document.getElementById("LoginForm");
    if (loginForm) {
        const botonLogin = document.getElementById("SubmitLogin");
        loginForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            disableButton(botonLogin);
            try {
                const response = await makeFetchFormRequest('POST', 'Controllers/LoginController.php', loginForm);
                if (response.status === "success") {
                    window.location.href = "Index.php";
                } else {
                    alert(response.message);
                }
            } catch (error) {
                console.error("Error login:", error);
            }
            enableButton(botonLogin);
        });
    }
});