

  // Función para permitir solo letras y espacios en el campo de nombre
  function soloLetras(event) {
    var tecla = event.charCode || event.keyCode; // Obtiene el código de la tecla presionada
    // Permite solo letras (mayúsculas y minúsculas) y espacios
    if ((tecla >= 65 && tecla <= 90) || (tecla >= 97 && tecla <= 122) || tecla === 32 || (tecla >= 192 && tecla <= 255)) {
        return true;
    } else {
        event.preventDefault(); // Bloquea la entrada de números u otros caracteres
        return false;
    }
}
// Función para actualizar las unidades de medida en función del tipo de materia prima seleccionado
function actualizarUnidades() {
  // Obtener el valor seleccionado en el tipo de materia prima
  var tipoMateria = document.getElementById("tipo_mp").value;
  
  // Obtener el select de unidades de medida
  var udMedSelect = document.getElementById("ud_med");
  
  // Limpiar las opciones del select
  udMedSelect.innerHTML = "<option value='' disabled selected>Seleccionar</option>";

  // Definir las unidades de medida según el tipo de materia
  var unidadesPorTipo = {
      "Harinas": ["Kilogramos", "Gramos"],
      "Endulzantes": ["Kilogramos", "Gramos"],      
      "Lacteos": ["Litros","Mililitros","Gramos", "Kilogramos"],
      "Otros": ["Unidades","Litros","Mililitros","Gramos", "Kilogramos"]
  };

  // Agregar las opciones correspondientes al select
  if (unidadesPorTipo[tipoMateria]) {
      unidadesPorTipo[tipoMateria].forEach(function(unidad) {
          var option = document.createElement("option");
          option.value = unidad;
          option.textContent = unidad;
          udMedSelect.appendChild(option);
      });
  }

  // Mostrar el input "Otros" si se selecciona "Otros"
  if (tipoMateria === "Otros") {
      document.getElementById("otrosBox").style.display = "block";
  } else {
      document.getElementById("otrosBox").style.display = "none";
  }
}


