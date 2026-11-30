import * as bootstrap from 'bootstrap';
import './confirm-dialog';

window.bootstrap = bootstrap;

// Alert dengan kelas .alert-auto-dismiss tertutup otomatis setelah 6 detik
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alert-auto-dismiss').forEach((el) => {
        setTimeout(() => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        }, 6000);
    });
});
