import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener("alpine:init", () => {

    Alpine.store('sidebar', {
        expanded: JSON.parse(localStorage.getItem('sidebarExpanded') ?? 'true'),

        toggle() {
            this.expanded = !this.expanded;
            localStorage.setItem('sidebarExpanded', JSON.stringify(this.expanded));
        }
    });

    Alpine.store('theme', {
        darkMode: JSON.parse(localStorage.getItem('darkMode') ?? 'false'),

        toggle() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('darkMode', this.darkMode);
            document.documentElement.classList.toggle('dark', this.darkMode);
        }
    });

});

Alpine.start();
