(() => {
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const menuPanel = document.getElementById('site-menu');
    const menuScrim = document.querySelector('[data-menu-scrim]');
    const menuClose = document.querySelector('[data-menu-close]');

    function setMenuOpen(isOpen) {
        if (!menuPanel || !menuToggle || !menuScrim) return;

        menuPanel.hidden = !isOpen;
        menuScrim.hidden = !isOpen;
        menuPanel.classList.toggle('is-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuPanel.setAttribute('aria-hidden', String(!isOpen));
        document.body.classList.toggle('menu-open', isOpen);

        if (isOpen) {
            menuClose?.focus();
        } else {
            menuToggle.focus();
        }
    }

    menuToggle?.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });
    menuClose?.addEventListener('click', () => setMenuOpen(false));
    menuScrim?.addEventListener('click', () => setMenuOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle?.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
        }
    });

    const roleSelect = document.querySelector('[data-registration-role]');
    const patientFields = document.querySelector('[data-patient-fields]');
    const familyFields = document.querySelector('[data-family-fields]');

    function toggleRegistrationFields() {
        if (!roleSelect) return;

        const isPatient = roleSelect.value === 'Patient';
        const isFamily = roleSelect.value === 'Family Member';

        if (patientFields) {
            patientFields.hidden = !isPatient;
            patientFields.querySelectorAll('[data-required-for-patient]').forEach((field) => {
                field.required = isPatient;
            });
        }

        if (familyFields) {
            familyFields.hidden = !isFamily;
            familyFields.querySelectorAll('[data-required-for-family]').forEach((field) => {
                field.required = isFamily;
            });
        }
    }

    roleSelect?.addEventListener('change', toggleRegistrationFields);
    toggleRegistrationFields();

    const patientIdInput = document.querySelector('[data-patient-id]');
    const patientNameInput = document.querySelector('[data-patient-name]');
    const appointmentForm = patientIdInput?.closest('form');
    let lookupTimer;

    async function loadPatientName() {
        if (!patientIdInput || !patientNameInput || !appointmentForm) return;

        const patientId = patientIdInput.value.trim();
        const lookupUrl = appointmentForm.dataset.patientLookupUrl;
        patientNameInput.value = '';
        patientNameInput.placeholder = 'Enter a patient ID';
        if (!patientId || !lookupUrl) return;

        patientNameInput.placeholder = 'Looking up patient…';

        try {
            const response = await fetch(lookupUrl.replace('__PATIENT__', encodeURIComponent(patientId)), {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error('Patient not found');

            const patient = await response.json();
            patientNameInput.value = patient.name;
            patientNameInput.placeholder = '';
        } catch {
            patientNameInput.placeholder = 'No approved patient found';
        }
    }

    patientIdInput?.addEventListener('input', () => {
        window.clearTimeout(lookupTimer);
        lookupTimer = window.setTimeout(loadPatientName, 250);
    });
    patientIdInput?.addEventListener('change', loadPatientName);

    const dateInput = document.querySelector('[data-appointment-date]');
    const timeInput = document.querySelector('[data-appointment-time]');
    const doctorSelect = document.querySelector('[data-doctor-select]');

    async function loadDoctors() {
        if (!doctorSelect || !dateInput || !timeInput || !patientIdInput) return;

        const doctorsUrl = doctorSelect.dataset.doctorsUrl;
        doctorSelect.replaceChildren(new Option('Enter patient, date and time', ''));

        if (!patientIdInput.value || !dateInput.value || !timeInput.value || !doctorsUrl) return;

        doctorSelect.replaceChildren(new Option('Loading doctors…', ''));
        const url = new URL(doctorsUrl, window.location.origin);
        url.searchParams.set('patient_id', patientIdInput.value);
        url.searchParams.set('date', dateInput.value);
        url.searchParams.set('time', timeInput.value);

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Unable to load doctors');

            const doctors = await response.json();
            doctorSelect.replaceChildren(new Option(
                doctors.length ? 'Select an available doctor' : 'No doctors available at this time',
                ''
            ));

            doctors.forEach((doctor) => {
                doctorSelect.add(new Option(`${doctor.first_name} ${doctor.last_name}`, doctor.id));
            });
        } catch {
            doctorSelect.replaceChildren(new Option('Doctors could not be loaded', ''));
        }
    }

    patientIdInput?.addEventListener('change', loadDoctors);
    dateInput?.addEventListener('change', loadDoctors);
    timeInput?.addEventListener('change', loadDoctors);

    document.querySelectorAll('[data-add-medication]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = button.closest('form');
            const rows = form?.querySelector('[data-medication-rows]');
            const firstRow = rows?.querySelector('[data-medication-row]');
            if (!rows || !firstRow) return;

            const index = rows.children.length;
            const newRow = firstRow.cloneNode(true);
            newRow.querySelectorAll('input').forEach((input) => {
                input.value = '';
                input.name = input.name.replace(/medications\[0\]/, `medications[${index}]`);
            });
            const slotSelect = newRow.querySelector('select');
            if (slotSelect) {
                slotSelect.name = `medications[${index}][time_slot]`;
                slotSelect.selectedIndex = Math.min(index, slotSelect.options.length - 1);
            }
            rows.append(newRow);
        });
    });
})();
