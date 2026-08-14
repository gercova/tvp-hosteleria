import './bootstrap';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

// Confirm helper
window.confirmar = function(message, callback) {
    Swal.fire({
        title: '¿Estas seguro?',
        text: message || '',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Si, continuar',
        cancelButtonText: 'Cancelar',
    }).then((result) => {
        if (result.isConfirmed && typeof callback === 'function') callback();
    });
}

Alpine.start();
