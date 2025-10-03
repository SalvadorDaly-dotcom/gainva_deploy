import Swal from 'sweetalert2';

export default (config) => ({

    Insumoslist: [],
    csrfToken: '',

    init() {
        this.Insumoslist = config.initialInsumoList;
        console.log('InsumosRegistro.js init');
        console.log('Insumoslist', this.Insumoslist);
    },

    // ================================
    // 🗑️ Eliminar
    // ================================
    showConfirmDeleteModal: false,
    movementIdToDelete: null,
    isDeletingMovement: false,

    closeConfirmDeleteModal() {
        this.showConfirmDeleteModal = false;
        this.movementIdToDelete = null;
        this.isDeletingMovement = false;
    },

    confirmDelete(idInsumo) {
        console.log(`Solicitando confirmación para borrar insumo ID: ${idInsumo}`);

        // 🔹 Aquí usamos SweetAlert para confirmar
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡Este cambio no se puede revertir!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.movementIdToDelete = idInsumo;
                this.deleteMovement();
            }
        });
    },

    async deleteMovement() {
        this.isDeletingMovement = true;
        const idInsumo = this.movementIdToDelete;
        const url = config.apiEndpoints.deleteInsumo.replace('__ID__', idInsumo);
        this.csrfToken = config.csrfToken;

        fetch(url, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw new Error(err.message || 'Error al eliminar')});
            }
            return response.json();
        })
        .then(data => {
            Swal.fire({
                icon: 'success',
                title: '¡Eliminado!',
                text: data.message || 'Insumo eliminado con éxito.',
                confirmButtonText: 'Aceptar'
            });
        })
        .catch(error => {
            console.error('Error al eliminar insumo:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: `Error: ${error.message}`,
                confirmButtonText: 'Cerrar'
            });
        })
        .finally(() => {
            this.isDeletingMovement = false;
            this.closeConfirmDeleteModal();
            window.location.reload();
        });
    },

    // ================================
    // ✏️ Editar
    // ================================
    isUpdatingMovement: false,
    showEditModal: false,
    editingMovement: null,
    idInsumoActualizar: '',

    actuInsumo: {
        Nombre: '',
        Descripcion: '',
        idKarness: '',
        control_cebado: '',
        control_emergencia: '',
        almacenPrincipal: '',
        almacenSegundo: '',
    },

    openEditModal(idInsumo) {
        console.log("Abriendo modal de edición para:", idInsumo);
        this.fetchInsumoDetails(idInsumo);
        this.idInsumoActualizar = idInsumo;
        this.isUpdatingMovement = false;
        this.showEditModal = true;
    },

    fetchInsumoDetails(idInsumo) {
        var Encontrado = this.Insumoslist.find(insumo => insumo.idInsumo === idInsumo);

        if (!Encontrado) {
            console.error(`Insumo con ID ${idInsumo} no encontrado.`);
            return;
        }

        this.actuInsumo = {
            Nombre: Encontrado.Nombre,
            Descripcion: Encontrado.descripcion,
            idKarness: Encontrado.idKarness,
            control_cebado: Encontrado.control_cebado,
            control_emergencia: Encontrado.control_emergencia,
            almacenPrincipal: Encontrado.almacenPrincipal === 'Y',
            almacenSegundo: Encontrado.almacenSegundo === 'Y',
        };
    },

    closeEditModal() {
        this.showEditModal = false;
        this.editingMovement = null;
        this.idInsumoActualizar = '';
        this.actuInsumo = {
            Nombre: '',
            Descripcion: '',
            idKarness: '',
            control_cebado: '',
            control_emergencia: '',
            almacenPrincipal: '',
            almacenSegundo: ''
        };
    },

    updateMovement() {
        this.isUpdatingMovement = true;
        const idInsumo = this.idInsumoActualizar;

        const payload = {
            idInsumo: idInsumo,
            Nombre: this.actuInsumo.Nombre,
            descripcion: this.actuInsumo.Descripcion,
            idKarness: this.actuInsumo.idKarness,
            control_cebado: this.actuInsumo.control_cebado,
            control_emergencia: this.actuInsumo.control_emergencia,
            almacenPrincipal: this.actuInsumo.almacenPrincipal ? 'Y' : 'N',
            almacenSegundo: this.actuInsumo.almacenSegundo ? 'Y' : 'N',
        };

        const url = config.apiEndpoints.actualizarInsumo.replace('__ID__', idInsumo);
        this.csrfToken = config.csrfToken;

        fetch(url, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw new Error(err.message || 'Error al guardar')});
            }
            return response.json();
        })
        .then(data => {
            Swal.fire({
                icon: 'success',
                title: '¡Actualizado!',
                text: data.message || 'Insumo actualizado con éxito.',
                confirmButtonText: 'Aceptar'
            });
            this.actuInsumo = {
                Nombre: '',
                Descripcion: '',
                idKarness: '',
                control_cebado: '',
                control_emergencia: '',
                almacenPrincipal: '',
                almacenSegundo: ''
            };
        })
        .catch(error => {
            console.error('Error al actualizar insumo:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: `Error: ${error.message}`,
                confirmButtonText: 'Cerrar'
            });
        })
        .finally(() => {
            this.isUpdatingMovement = false;
            Livewire.emit('inventarioCambiado', 'nombre_del_inventario');
            this.closeEditModal();
            window.location.reload();
        });
    },

    // ================================
    // ➕ Crear
    // ================================
    showCrearModal: false,
    isCreatingInsumo: false,

    newInsumo: {
        Nombre: '',
        Descripcion: '',
        idKarness: '',
        control_cebado: '',
        control_emergencia: '',
        almacenPrincipal: '',
        almacenSegundo: '',
    },

    openCrearModal() {
        this.isCreatingInsumo = false;
        this.showCrearModal = true;
    },

    closeCrearModal() {
        this.showCrearModal = false;
        this.isCreatingInsumo = false;
    },

    async createInsumo() {
        this.isCreatingInsumo = true;

        const payload = {
            Nombre: this.newInsumo.Nombre,
            descripcion: this.newInsumo.Descripcion,
            idKarness: this.newInsumo.idKarness,
            control_cebado: this.newInsumo.control_cebado,
            control_emergencia: this.newInsumo.control_emergencia,
            almacenPrincipal: this.newInsumo.almacenPrincipal ? 'Y' : 'N',
            almacenSegundo: this.newInsumo.almacenSegundo ? 'Y' : 'N',
        };

        const url = config.apiEndpoints.createinsumo;
        this.csrfToken = config.csrfToken;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw new Error(err.message || 'Error al guardar')});
            }
            return response.json();
        })
        .then(data => {
            Swal.fire({
                icon: 'success',
                title: '¡Creado!',
                text: data.message || 'Insumo guardado con éxito.',
                confirmButtonText: 'Aceptar'
            });
            this.newInsumo = {
                Nombre: '',
                Descripcion: '',
                idKarness: '',
                control_cebado: '',
                control_emergencia: '',
                almacenPrincipal: '',
                almacenSegundo: ''
            };
        })
        .catch(error => {
            console.error('Error al guardar insumo:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: `Error: ${error.message}`,
                confirmButtonText: 'Cerrar'
            });
        })
        .finally(() => {
            this.isCreatingInsumo = false;
            this.closeCrearModal();
            window.location.reload();
        });
    },

});
