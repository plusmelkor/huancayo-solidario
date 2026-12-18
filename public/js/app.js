// Huancayo Solidario – scripts propios (sin dependencias)
(function () {
    'use strict';

    // Botón "A+": aumenta el tamaño de letra y recuerda la preferencia en este navegador
    var html = document.documentElement;
    var boton = document.getElementById('btn-letra');

    function leerPreferencia() {
        try { return localStorage.getItem('hs-letra-grande') === '1'; } catch (e) { return false; }
    }
    function guardarPreferencia(valor) {
        try { localStorage.setItem('hs-letra-grande', valor ? '1' : '0'); } catch (e) { /* sin almacenamiento */ }
    }
    function aplicar(grande) {
        html.classList.toggle('letra-grande', grande);
        if (boton) { boton.setAttribute('aria-pressed', grande ? 'true' : 'false'); }
    }

    aplicar(leerPreferencia());
    if (boton) {
        boton.addEventListener('click', function () {
            var grande = !html.classList.contains('letra-grande');
            aplicar(grande);
            guardarPreferencia(grande);
        });
    }

    // Registro: muestra los campos de organización solo si se elige ese tipo de cuenta
    var radios = document.querySelectorAll('input[name="tipo_cuenta"]');
    var bloqueOrg = document.getElementById('campos-organizacion');
    function actualizarRegistro() {
        if (!bloqueOrg) { return; }
        var elegido = document.querySelector('input[name="tipo_cuenta"]:checked');
        bloqueOrg.hidden = !(elegido && elegido.value === 'organizacion');
    }
    radios.forEach(function (r) { r.addEventListener('change', actualizarRegistro); });
    actualizarRegistro();

    // Confirmación antes de acciones destructivas: <form data-confirmar="¿Seguro?">
    document.querySelectorAll('form[data-confirmar]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirmar'))) { e.preventDefault(); }
        });
    });

    // Imprimir constancia
    var imprimir = document.getElementById('btn-imprimir');
    if (imprimir) { imprimir.addEventListener('click', function () { window.print(); }); }
})();
