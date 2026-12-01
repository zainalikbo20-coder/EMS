document.addEventListener('DOMContentLoaded', () => {
    // Helper to display or clear inline field errors
    function setError(input, message) {
        const label = input.closest('label');
        const errorSpan = label ? label.querySelector('.field-error') : null;
        if (message) {
            input.classList.add('input-error');
            if (errorSpan) errorSpan.textContent = message;
        } else {
            input.classList.remove('input-error');
            if (errorSpan) errorSpan.textContent = '';
        }
    }

    // 1. Live Pakistani Mobile Number Formatter (03XX-XXXXXXX)
    const phoneInput = document.querySelector('input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', (e) => {
            let val = e.target.value.trim();

            // Convert +923XXXXXXXXX or 923XXXXXXXXX to 03XXXXXXXXX
            if (val.startsWith('+92')) {
                val = '0' + val.slice(3);
            } else if (val.startsWith('92') && val.length > 10) {
                val = '0' + val.slice(2);
            }

            // Strip non-digits and cap at 11 digits
            const digits = val.replace(/\D/g, '').slice(0, 11);

            // Auto-insert hyphen after the 4-digit network code (03XX)
            if (digits.length > 4) {
                e.target.value = digits.slice(0, 4) + '-' + digits.slice(4);
            } else {
                e.target.value = digits;
            }

            if (/^03[0-9]{2}-[0-9]{7}$/.test(e.target.value)) {
                setError(phoneInput, '');
            }
        });
    }

    // 2. Employee Form Validation (index.php)
    const employeeForm = document.getElementById('employeeForm');
    if (employeeForm) {
        employeeForm.addEventListener('submit', (e) => {
            let isValid = true;

            const firstName = employeeForm.querySelector('[name="first_name"]');
            const lastName  = employeeForm.querySelector('[name="last_name"]');
            const email     = employeeForm.querySelector('[name="email"]');
            const phone     = employeeForm.querySelector('[name="phone"]');
            const hireDate  = employeeForm.querySelector('[name="hire_date"]');
            const salary    = employeeForm.querySelector('[name="salary"]');
            const dept      = employeeForm.querySelector('[name="department_id"]');
            const role      = employeeForm.querySelector('[name="role_id"]');

            const nameRegex  = /^[A-Za-z\s'-]{2,50}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const pkPhoneRegex = /^03[0-9]{2}-[0-9]{7}$/;

            if (!nameRegex.test(firstName.value.trim())) {
                setError(firstName, 'Enter a valid first name (letters only, min 2 chars).');
                isValid = false;
            } else {
                setError(firstName, '');
            }

            if (!nameRegex.test(lastName.value.trim())) {
                setError(lastName, 'Enter a valid last name (letters only, min 2 chars).');
                isValid = false;
            } else {
                setError(lastName, '');
            }

            if (!emailRegex.test(email.value.trim())) {
                setError(email, 'Enter a valid email address.');
                isValid = false;
            } else {
                setError(email, '');
            }

            if (!pkPhoneRegex.test(phone.value.trim())) {
                setError(phone, 'Must be an 11-digit Pakistani mobile number (03XX-XXXXXXX).');
                isValid = false;
            } else {
                setError(phone, '');
            }

            if (!hireDate.value) {
                setError(hireDate, 'Select a hire date.');
                isValid = false;
            } else {
                setError(hireDate, '');
            }

            if (!salary.value || parseFloat(salary.value) <= 0) {
                setError(salary, 'Salary must be greater than 0.');
                isValid = false;
            } else {
                setError(salary, '');
            }

            if (!dept.value) {
                setError(dept, 'Select a department.');
                isValid = false;
            } else {
                setError(dept, '');
            }

            if (!role.value) {
                setError(role, 'Select a role.');
                isValid = false;
            } else {
                setError(role, '');
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // 3. Department Form Validation (setup.php)
    const deptForm = document.getElementById('deptForm');
    if (deptForm) {
        deptForm.addEventListener('submit', (e) => {
            let isValid = true;
            const name = deptForm.querySelector('[name="department_name"]');
            const loc  = deptForm.querySelector('[name="location"]');

            if (name.value.trim().length < 2) {
                setError(name, 'Department name is required.');
                isValid = false;
            } else {
                setError(name, '');
            }

            if (loc.value.trim().length < 2) {
                setError(loc, 'Location is required.');
                isValid = false;
            } else {
                setError(loc, '');
            }

            if (!isValid) e.preventDefault();
        });
    }

    // 4. Role Form Validation (setup.php)
    const roleForm = document.getElementById('roleForm');
    if (roleForm) {
        roleForm.addEventListener('submit', (e) => {
            let isValid = true;
            const title  = roleForm.querySelector('[name="role_title"]');
            const salary = roleForm.querySelector('[name="base_salary"]');

            if (title.value.trim().length < 2) {
                setError(title, 'Role title is required.');
                isValid = false;
            } else {
                setError(title, '');
            }

            if (!salary.value || parseFloat(salary.value) <= 0) {
                setError(salary, 'Base salary must be greater than 0.');
                isValid = false;
            } else {
                setError(salary, '');
            }

            if (!isValid) e.preventDefault();
        });
    }
});