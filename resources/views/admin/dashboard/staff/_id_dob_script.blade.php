<script>
(function () {
    function birthDateFromId(value) {
        var digits = String(value || '').replace(/\D/g, '');
        if (digits.length < 6) {
            return '';
        }
        var year = 2000 + parseInt(digits.slice(0, 2), 10);
        var month = parseInt(digits.slice(2, 4), 10);
        var day = parseInt(digits.slice(4, 6), 10);
        function real(y) {
            var dt = new Date(y, month - 1, day);
            return dt.getFullYear() === y && dt.getMonth() === month - 1 && dt.getDate() === day;
        }
        if (!real(year)) {
            return '';
        }
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        if (new Date(year, month - 1, day) > today) {
            year -= 100;
            if (!real(year)) {
                return '';
            }
        }
        return year + '-' + String(month).padStart(2, '0') + '-' + String(day).padStart(2, '0');
    }

    function bind() {
        var idInput = document.getElementById('ID_number');
        var dateInput = document.getElementById('date_of_birth');
        if (!idInput || !dateInput || idInput.dataset.dobBound === '1') {
            return;
        }
        idInput.dataset.dobBound = '1';
        var readout = document.getElementById('date_of_birth_readout');

        function apply() {
            var digits = idInput.value.replace(/\D/g, '').slice(0, 13);
            if (digits !== idInput.value) {
                idInput.value = digits;
            }
            if (digits.length === 0) {
                dateInput.value = '';
            } else {
                var parsed = birthDateFromId(digits);
                if (parsed) {
                    dateInput.value = parsed;
                }
            }
            if (!readout) {
                return;
            }
            if (dateInput.value) {
                var parts = dateInput.value.split('-');
                readout.textContent = 'Date of birth: ' + parts[2] + '/' + parts[1] + '/' + parts[0];
            } else {
                readout.textContent = 'The first 6 digits of the ID number fill this date (day/month/year).';
            }
        }

        idInput.addEventListener('input', apply);
        apply();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bind);
    } else {
        bind();
    }
})();
</script>
