document.addEventListener('DOMContentLoaded', function () {

    const eyeIcon = `
        <svg xmlns="http://www.w3.org/2000/svg"
             width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor"
             stroke-width="1.8" stroke-linecap="round"
             stroke-linejoin="round">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
    `;

    const eyeOffIcon = `
        <svg xmlns="http://www.w3.org/2000/svg"
             width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor"
             stroke-width="1.8" stroke-linecap="round"
             stroke-linejoin="round">
            <path d="M3 3l18 18"/>
            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
            <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
            <path d="M6.2 6.2C3.5 8.4 2 12 2 12s3.5 7 10 7a11 11 0 0 0 5.8-1.8"/>
        </svg>
    `;

    function initializePasswordFields() {

        document.querySelectorAll('input[type="password"]')
            .forEach(function (input) {

                if (input.closest('.sanad-password-field')) {
                    return;
                }

                const wrapper = document.createElement('div');
                wrapper.className = 'sanad-password-field';

                input.parentNode.insertBefore(wrapper, input);
                wrapper.appendChild(input);

                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'sanad-password-toggle';

                function updateButton() {
                    const visible = input.type === 'text';

                    const isArabic =
                        document.documentElement.lang.startsWith('ar');

                    const label = visible
                        ? (isArabic ? 'إخفاء كلمة المرور' : 'Hide password')
                        : (isArabic ? 'إظهار كلمة المرور' : 'Show password');

                    button.innerHTML = visible
                        ? eyeOffIcon
                        : eyeIcon;

                    button.setAttribute('aria-label', label);
                    button.title = label;
                }

                button.addEventListener('click', function () {

                    input.type = input.type === 'password'
                        ? 'text'
                        : 'password';

                    updateButton();
                });

                updateButton();

                wrapper.appendChild(button);
            });
    }

    initializePasswordFields();

    const observer = new MutationObserver(
        initializePasswordFields
    );

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

});