<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// Estado reactivo: la lista de contactos que se muestra en la tabla
const contactos = ref([]);

// Estado del formulario (mismo objeto sirve para crear y para editar)
const form = ref({
    id: null,
    nombre: '',
    telefono: '',
    fecha_nacimiento: '',
});

// Si tiene un valor, estamos editando ese contacto; si es null, estamos creando uno nuevo
const editandoId = ref(null);

// Errores de validación que regresa Laravel (objeto con arreglos por campo)
const errores = ref({});

const cargando = ref(false);

// Cargar la lista al montar el componente
onMounted(() => {
    cargarContactos();
});

function cargarContactos() {
    cargando.value = true;
    axios.get('/api/contactos')
        .then(response => {
            contactos.value = response.data;
        })
        .catch(error => {
            console.error('Error al cargar contactos:', error);
        })
        .finally(() => {
            cargando.value = false;
        });
}

function guardar() {
    errores.value = {};

    const peticion = editandoId.value
        ? axios.put(`/api/contactos/${editandoId.value}`, form.value)
        : axios.post('/api/contactos', form.value);

    peticion
        .then(() => {
            resetForm();
            cargarContactos();
        })
        .catch(error => {
            if (error.response && error.response.status === 422) {
                errores.value = error.response.data.errors;
            } else {
                console.error('Error al guardar:', error);
            }
        });
}

function editar(contacto) {
    editandoId.value = contacto.id;
    form.value = {
        id: contacto.id,
        nombre: contacto.nombre,
        telefono: contacto.telefono,
        fecha_nacimiento: contacto.fecha_nacimiento,
    };
    errores.value = {};
}

function eliminar(id) {
    if (!confirm('¿Seguro que quieres eliminar este contacto?')) return;

    axios.delete(`/api/contactos/${id}`)
        .then(() => {
            cargarContactos();
            if (editandoId.value === id) resetForm();
        })
        .catch(error => {
            console.error('Error al eliminar:', error);
        });
}

function resetForm() {
    editandoId.value = null;
    form.value = { id: null, nombre: '', telefono: '', fecha_nacimiento: '' };
    errores.value = {};
}
</script>

<template>
    <h1 class="mb-4">Agenda Telefónica</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ editandoId ? 'Editar contacto' : 'Nuevo contacto' }}</h5>

            <form @submit.prevent="guardar">
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input v-model="form.nombre" type="text" class="form-control" :class="{ 'is-invalid': errores.nombre }">
                    <div class="invalid-feedback" v-if="errores.nombre">{{ errores.nombre[0] }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input v-model="form.telefono" type="number" class="form-control" :class="{ 'is-invalid': errores.telefono }">
                    <div class="invalid-feedback" v-if="errores.telefono">{{ errores.telefono[0] }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de nacimiento</label>
                    <input v-model="form.fecha_nacimiento" type="date" class="form-control" :class="{ 'is-invalid': errores.fecha_nacimiento }">
                    <div class="invalid-feedback" v-if="errores.fecha_nacimiento">{{ errores.fecha_nacimiento[0] }}</div>
                </div>

                <button type="submit" class="btn btn-primary">
                    {{ editandoId ? 'Actualizar' : 'Guardar' }}
                </button>
                <button type="button" class="btn btn-secondary ms-2" v-if="editandoId" @click="resetForm">
                    Cancelar
                </button>
            </form>
        </div>
    </div>

    <div v-if="cargando" class="text-center">Cargando...</div>

    <table class="table table-striped" v-else>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Fecha de nacimiento</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="contacto in contactos" :key="contacto.id">
                <td>{{ contacto.nombre }}</td>
                <td>{{ contacto.telefono }}</td>
                <td>{{ contacto.fecha_nacimiento }}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary me-2" @click="editar(contacto)">Editar</button>
                    <button class="btn btn-sm btn-outline-danger" @click="eliminar(contacto.id)">Eliminar</button>
                </td>
            </tr>
            <tr v-if="contactos.length === 0">
                <td colspan="4" class="text-center text-muted">No hay contactos todavía</td>
            </tr>
        </tbody>
    </table>
</template>