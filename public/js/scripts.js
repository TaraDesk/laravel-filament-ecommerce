document.addEventListener('livewire:navigated', () => {
    // Modals
    const modals = document.querySelectorAll('[id$="-modal"]');
    const toggleElements = document.querySelectorAll('[data-toggle]');

    toggleElements.forEach(open => {
        const modalId = open.dataset.toggle;
        const modal = document.getElementById(modalId);

        open.addEventListener('click', () => {
            const inputs = modal.querySelectorAll('input')
            if (inputs) {
                inputs.forEach(input => {
                    input.disabled = false;
                });
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        })
    });

    modals.forEach(modal => {
        const closeBtn = modal.querySelectorAll('.close');
        const toggleBtn = modal.querySelectorAll('[data-switch');

        closeBtn.forEach(close => {
            close.addEventListener('click', () => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            });
        });

        toggleBtn.forEach(toggle => {
            toggle.addEventListener('click', () => {
                const modalId = toggle.dataset.switch;
                const modalTarget = document.getElementById(modalId);

                const inputs = modal.querySelectorAll('input')
                if (inputs) {
                    inputs.forEach(input => {
                        input.disabled = false;
                    });
                }

                modal.classList.add('hidden');
                modalTarget.classList.remove('hidden');

                const inputsTarget = modalTarget.querySelectorAll('input')
                if (inputsTarget) {
                    inputsTarget.forEach(input => {
                        input.disabled = false;
                    });
                }
            });
        })

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }        
        });
    });

    // Mobile Navigation Menu
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton) {
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Dropdown Menu
    const userMenuButton = document.getElementById('user-menu-button');
    const userMenu = document.getElementById('user-menu');

    if(userMenuButton) {
        userMenuButton.addEventListener('click', () => {
            userMenu.classList.toggle('hidden');
        });
        
        document.addEventListener('click', (event) => {
            if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });
    }

    // Category Menu
    const categoryMenu = document.getElementById('category-menu');
    const productContainer = document.getElementById('products-container');
    const products = document.querySelectorAll('[data-category]');

    if (categoryMenu) {
        const categoryButtons = categoryMenu.querySelectorAll('[data-category-menu]'); 
        
        const activeClasses = ['bg-gray-300', 'text-white', 'hover:bg-gray-400'];
        const inactiveClasses = ['bg-gray-100', 'text-gray-700', 'hover:bg-gray-200'];

        categoryButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const icon = btn.querySelector('i');

                categoryButtons.forEach((el) => {
                    const iconBtn = el.querySelector('i');
                    el.classList.remove(...activeClasses);
                    el.classList.add(...inactiveClasses);
                    iconBtn.classList.remove('text-white');
                    iconBtn.classList.add('text-gray-500');
                });

                btn.classList.remove(...inactiveClasses);
                btn.classList.add(...activeClasses);
                icon.classList.remove('text-gray-500');
                icon.classList.add('text-white');

                let queryItems = [...products];
                const category = btn.dataset.categoryMenu;

                if (category != 'All') {
                    queryItems = queryItems.filter((product) => product.dataset.category === category);
                }

                productContainer.innerHTML = '';
            
                if(queryItems.length === 0) {
                    const messageEl = document.createElement('div');
                    messageEl.textContent = 'No products found.';
                    messageEl.classList.add('text-gray-500', 'text-center', 'py-4');
                    productContainer.appendChild(messageEl);
                } else {
                    queryItems.forEach((product) => {
                        productContainer.appendChild(product);
                    });
                }
            })
        });
    }

    // Flash Modal
    const flashModal = document.getElementById('flash-alert');

    if (flashModal) {
        flashModal.addEventListener('click', (e) => {
            if (e.target === flashModal) {
                flashModal.classList.add('hidden');
                flashModal.classList.remove('flex');
            }
        });
    }
});