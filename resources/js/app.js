import './bootstrap';
import './sweetalert-config';
import Swal from 'sweetalert2';

import Alpine from 'alpinejs';

// Disponibilizar SweetAlert2 globalmente
window.Swal = Swal;
window.Alpine = Alpine;

Alpine.start();
