document.addEventListener('DOMContentLoaded', () => {
  const display = document.getElementById('calc-display');
  const expresionEl = document.getElementById('calc-expresion');
  const historialEl = document.getElementById('calc-historial');

  if (!display) return;

  let valorActual = '0';
  let valorPrevio = null;
  let operacionActual = null;
  let reemplazar = false;

  const actualizarDisplay = () => {
    display.textContent = valorActual;
  };

  const agregarAlHistorial = (texto) => {
    if (!historialEl) return;
    const li = document.createElement('li');
    li.textContent = texto;
    historialEl.prepend(li);
  };

  const manejarNumero = (num) => {
    if (reemplazar || valorActual === '0') {
      valorActual = num;
      reemplazar = false;
    } else {
      valorActual += num;
    }
    actualizarDisplay();
  };

  const manejarPunto = () => {
    if (!valorActual.includes('.')) {
      valorActual += '.';
      actualizarDisplay();
    }
  };

  const manejarOperacion = (op) => {
    if (operacionActual && !reemplazar) {
      calcularResultado();
    }
    valorPrevio = parseFloat(valorActual);
    operacionActual = op;
    reemplazar = true;
    expresionEl.textContent = `${valorPrevio} ${op}`.replace('*', '×').replace('/', '÷');
  };

  const limpiarTodo = () => {
    valorActual = '0';
    valorPrevio = null;
    operacionActual = null;
    reemplazar = false;
    expresionEl.textContent = '';
    actualizarDisplay();
  };

  const borrarUltimo = () => {
    if (reemplazar) return;
    if (valorActual.length <= 1) {
      valorActual = '0';
    } else {
      valorActual = valorActual.slice(0, -1);
    }
    actualizarDisplay();
  };

  const calcularResultado = () => {
    if (operacionActual === null || valorPrevio === null) return;
    const actual = parseFloat(valorActual);
    let resultado;

    switch (operacionActual) {
      case '+':
        resultado = valorPrevio + actual;
        break;
      case '-':
        resultado = valorPrevio - actual;
        break;
      case '*':
        resultado = valorPrevio * actual;
        break;
      case '/':
        if (actual === 0) {
          display.textContent = 'Error';
          expresionEl.textContent = 'No se puede dividir por 0';
          valorActual = '0';
          valorPrevio = null;
          operacionActual = null;
          reemplazar = true;
          return;
        }
        resultado = valorPrevio / actual;
        break;
      default:
        return;
    }

    agregarAlHistorial(`${valorPrevio} ${operacionActual} ${actual} = ${resultado}`);
    valorActual = String(resultado);
    valorPrevio = null;
    expresionEl.textContent = '';
    operacionActual = null;
    reemplazar = true;
    actualizarDisplay();
  };

  const manejarTecla = (key) => {
    if (!isNaN(key)) {
      manejarNumero(key);
    } else if (key === '.') {
      manejarPunto();
    } else if (['+', '-', '*', '/'].includes(key)) {
      manejarOperacion(key);
    } else if (key === 'Enter' || key === '=') {
      calcularResultado();
    } else if (key === 'Backspace') {
      borrarUltimo();
    } else if (key.toUpperCase() === 'C' || key === 'Escape') {
      limpiarTodo();
    }
  };

  document.querySelectorAll('.calc-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const key = btn.getAttribute('data-key');
      if (key === 'C') {
        limpiarTodo();
      } else if (key === 'DEL') {
        borrarUltimo();
      } else if (key === '=') {
        calcularResultado();
      } else if (key === '.') {
        manejarPunto();
      } else {
        manejarTecla(key);
      }
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
    manejarTecla(e.key);
  });

  actualizarDisplay();
});