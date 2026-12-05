export default function navigasiPemilik() {
    const layarDesktop = window.matchMedia('(min-width: 1024px)');

    return {
        desktop: layarDesktop.matches,
        sidebarOpen: false,
        pencarianTerbuka: false,
        pencarian: '',

        bukaMenu() {
            this.sidebarOpen = true;
            this.$nextTick(() => this.$refs.tutupDrawer.focus());
        },

        tutupMenu() {
            if (!this.sidebarOpen) return;

            this.sidebarOpen = false;
            this.$nextTick(() => this.$refs.bukaDrawer.focus());
        },

        sesuaikanLayar() {
            if (this.desktop === layarDesktop.matches) return;

            const fokusDiSidebar = this.$refs.sidebar.contains(document.activeElement);
            this.desktop = layarDesktop.matches;
            this.sidebarOpen = false;

            if (!this.desktop && fokusDiSidebar) {
                this.$nextTick(() => this.$refs.bukaDrawer.focus());
            }
        },

        tahanFokusDrawer(event) {
            if (!this.sidebarOpen) return;

            const tautan = Array.from(this.$refs.sidebar.querySelectorAll('a[href], button, summary'))
                .filter((item) => item.getClientRects().length && getComputedStyle(item).visibility === 'visible');
            const pertama = tautan[0];
            const terakhir = tautan.at(-1);

            if (event.shiftKey && document.activeElement === pertama) {
                event.preventDefault();
                terakhir.focus();
            } else if (!event.shiftKey && document.activeElement === terakhir) {
                event.preventDefault();
                pertama.focus();
            }
        },

        tanganiPintasan(event) {
            if (event.key === 'Escape' && this.sidebarOpen) {
                this.tutupMenu();
            }

            if ((event.ctrlKey || event.metaKey) && !event.altKey && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                this.bukaPencarian();
            }
        },

        bukaPencarian() {
            if (this.pencarianTerbuka) {
                this.$refs.kataPencarian.focus();
                return;
            }

            this.tutupMenu();
            this.pencarian = '';
            this.$nextTick(() => {
                const dialog = this.$refs.dialogMenu;
                if (dialog.open) return;

                dialog.showModal();
                this.pencarianTerbuka = true;
            });
        },

        tutupPencarian() {
            this.$refs.dialogMenu.close();
        },

        cocokMenu(tautan) {
            const kataKunci = tautan.dataset.pencarianMenu.toLocaleLowerCase('id');

            return this.pencarian.toLocaleLowerCase('id').trim().split(/\s+/)
                .every((kata) => kataKunci.includes(kata));
        },

        hasilPencarian() {
            return Array.from(this.$refs.dialogMenu.querySelectorAll('[data-pencarian-menu]'))
                .filter((tautan) => this.cocokMenu(tautan));
        },

        pindahHasil(event, arah) {
            const hasil = this.hasilPencarian();
            const posisi = hasil.indexOf(event.currentTarget);

            if (posisi === 0 && arah === -1) {
                this.$refs.kataPencarian.focus();
                return;
            }

            hasil[posisi + arah]?.focus();
        },

        bukaHasilPertama() {
            this.hasilPencarian()[0]?.click();
        },
    };
}
