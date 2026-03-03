document.addEventListener("DOMContentLoaded", function () {
    cargarTareas();

    document.getElementById("formTarea")
    .addEventListener("submit", function(e) {

        e.preventDefault();

        const titulo = document.getElementById("titulo").value;
        const descripcion = document.getElementById("descripcion").value;

        fetch("agregar.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `Titulo=${encodeURIComponent(titulo)}&Descripcion=${encodeURIComponent(descripcion)}`
        })
        .then(response => response.text())
        .then(() => {
            document.getElementById("formTarea").reset();
            cargarTareas();
        });
    });
});

function cargarTareas() {
    fetch("obtener.php")
    .then(response => response.text())
    .then(data => {
        const lista = document.getElementById("listaTareas");
        lista.style.opacity = "0";

        setTimeout(() => {
            lista.innerHTML = data;
            lista.style.opacity = "1";
            lista.style.transition = "opacity 0.5s ease-in-out";
        }, 200);
    });
}

function eliminarTarea(id) {
    if(confirm("¿Seguro que deseas eliminar esta tarea?")){
        fetch("eliminar.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(() => {
            cargarTareas();
        });
    }
}

function confirmar() {
    return confirm("¿Seguro que deseas eliminar esta tarea?");
}