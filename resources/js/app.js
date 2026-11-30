import './bootstrap';

const alertSuccess = document.querySelector('.alert-success');
if (alertSuccess) {
    setTimeout(() => {
        alertSuccess.style.transition = 'opacity 0.5s ease';
        alertSuccess.style.opacity = '0';
        setTimeout(() => alertSuccess.remove(), 500);
    }, 3000);
}

const formatDateInput = (e) => {
    const v = e.target.value.replace(/\D/g, '').slice(0, 8);

    if (v.length >= 5) {
        e.target.value = `${v.slice(0, 2)}-${v.slice(2, 4)}-${v.slice(4)}`;
    } else if (v.length >= 3) {
        e.target.value = `${v.slice(0, 2)}-${v.slice(2)}`;
    } else {
        e.target.value = v;
    }
};

['tanggal_kadaluarsa', 'tanggal_kunjungan', 'filter_tanggal'].forEach((id) => {
    const input = document.getElementById(id);
    if (input) {
        input.addEventListener('input', formatDateInput);
    }
});