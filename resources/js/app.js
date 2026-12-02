import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('logout-modal');

    if (modal) {
        const open = () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        const close = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.querySelectorAll('[data-logout-open]').forEach((button) => {
            button.addEventListener('click', open);
        });

        document.querySelectorAll('[data-logout-close]').forEach((button) => {
            button.addEventListener('click', close);
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                close();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                close();
            }
        });
    }

    const input = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('upload-placeholder');

    if (input && preview) {
        input.addEventListener('change', () => {
            const file = input.files && input.files[0];

            if (!file) {
                preview.classList.add('hidden');
                if (placeholder) {
                    placeholder.classList.remove('hidden');
                }
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
        });
    }
});
