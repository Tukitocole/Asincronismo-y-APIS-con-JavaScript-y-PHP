const API = "api/alumnos.php";

async function obtenerAlumnos() {
    try {
        const respuesta = await fetch(API);
        const datos = await respuesta.json();

        const tabla = document.getElementById("tablaAlumnos");
        tabla.innerHTML = "";

        if (!datos.ok) {
            mostrarResultado(datos);
            return;
        }

        datos.alumnos.forEach(alumno => {
            const fila = document.createElement("tr");

            fila.innerHTML = `
                <td>${alumno.id}</td>
                <td>${alumno.nombre}</td>
                <td>${alumno.apellido}</td>
                <td>${alumno.dni}</td>
                <td>${alumno.curso}</td>
                <td>${alumno.asistencia}%</td>
            `;

            tabla.appendChild(fila);
        });

        mostrarResultado(datos);

    } catch (error) {
        mostrarResultado({
            ok: false,
            mensaje: "No se pudo conectar con la API",
            error: error.message
        });
    }
}

async function crearAlumno() {
    const alumno = {
        nombre: document.getElementById("nombre").value,
        apellido: document.getElementById("apellido").value,
        dni: document.getElementById("dni").value,
        curso: document.getElementById("curso").value,
        asistencia: parseFloat(document.getElementById("asistencia").value)
    };

    if (!alumno.nombre || !alumno.apellido || !alumno.dni || !alumno.curso) {
        alert("Completá todos los campos obligatorios.");
        return;
    }

    try {
        const respuesta = await fetch(API, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(alumno)
        });

        const datos = await respuesta.json();
        mostrarResultado(datos);

        if (datos.ok) {
            alert("Alumno creado correctamente.");

            document.getElementById("nombre").value = "";
            document.getElementById("apellido").value = "";
            document.getElementById("dni").value = "";
            document.getElementById("curso").value = "";
            document.getElementById("asistencia").value = "";

            obtenerAlumnos();
        }

    } catch (error) {
        mostrarResultado({
            ok: false,
            mensaje: "Error al crear alumno",
            error: error.message
        });
    }
}

async function modificarAlumno() {
    const id = document.getElementById("idModificar").value;
    const asistencia = document.getElementById("nuevaAsistencia").value;

    if (!id || asistencia === "") {
        alert("Completá el ID y la nueva asistencia.");
        return;
    }

    try {
        const respuesta = await fetch(API + "?id=" + encodeURIComponent(id), {
            method: "PUT",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                asistencia: parseFloat(asistencia)
            })
        });

        const datos = await respuesta.json();
        mostrarResultado(datos);

        if (datos.ok) {
            alert("Alumno actualizado correctamente.");
            document.getElementById("idModificar").value = "";
            document.getElementById("nuevaAsistencia").value = "";
            obtenerAlumnos();
        }

    } catch (error) {
        mostrarResultado({
            ok: false,
            mensaje: "Error al modificar alumno",
            error: error.message
        });
    }
}

function mostrarResultado(datos) {
    document.getElementById("resultado").textContent =
        JSON.stringify(datos, null, 4);
}

obtenerAlumnos();
