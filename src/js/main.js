document.addEventListener('DOMContentLoaded', function () {

    const menuButton = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');
    const body = document.body;
    const megaMenu = document.getElementById('mega-menu');

    let menuOpened = false;



    menuButton.addEventListener('click', function () {
        menuButton.classList.toggle('open');
        body.classList.toggle('menu-opened');

        if( menuOpened ) {
            menu.classList.remove('opacity-100');
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 100);
            menuOpened = false;
        } else {
            menu.classList.remove('hidden');
            setTimeout(() => {
                menu.classList.add('opacity-100');
            }, 100);
            menuOpened = true;
        }
    });

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && !menuButton.contains(event.target)) {
            menuButton.classList.remove('open');
            menu.classList.remove('opacity-100');
            body.classList.remove('menu-opened');
            megaMenu.classList.remove('expand');
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 100);
            menuOpened = false;
        }
    });

    megaMenu.querySelectorAll('[id^="menu-item-"]').forEach(button => {
        if(button.classList.contains('menu-item-has-children')) {
            button.addEventListener('click', () => {
                const buttonId = button.id;
                const bottomMenu = megaMenu.querySelector('#mega-menu-bottom');

                bottomMenu.querySelectorAll('.menu-item').forEach(item => {
                    if (item.id === buttonId) {
                        item.classList.add('select');
                    }
                });

                megaMenu.classList.add('expand');
            });
        }
    });

    megaMenu.querySelector('button').addEventListener('click', () => {
        megaMenu.classList.remove('expand');
        megaMenu.querySelector('#mega-menu-bottom').querySelector('.select').classList.remove('select');
    })
});