<template>
    <div>
        <v-row>
            <v-col cols="12">
                <h1>Welcome, {{ user.full_name }}</h1>
            </v-col>
            <v-col cols="12" sm="6" md="6" lg="6" xl="6"> 
                <v-card>
                    <div class="d-flex align-center pa-3">
                        <v-toolbar-title>List of Users</v-toolbar-title>
                        <v-btn class="bg-primary" @click="openCustomDialog('Add', 'users')">
                            <v-icon>mdi-plus</v-icon>
                            <span>Add user</span>
                        </v-btn>
                    </div>
                    <v-data-table
                        :headers="userHeaders"
                        :items="userItems"
                    >
                        <template v-slot:[`item.actions`]="{ item }">
                            <v-icon color="success" class="mr-1" @click="openCustomDialog('Edit', 'users', item)">mdi-pencil</v-icon>
                            <v-icon color="error" @click="openCustomDialog('Delete', 'users', item)">mdi-delete</v-icon>
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
            <v-col cols="12" sm="6" md="6" lg="6" xl="6"> 
                <v-card>
                    <div class="d-flex align-center pa-3">
                        <v-toolbar-title>List of Roles</v-toolbar-title>
                        <v-btn class="bg-primary" @click="openCustomDialog('Add', 'roles')">
                            <v-icon>mdi-plus</v-icon>
                            <span>Add role</span>
                        </v-btn>
                    </div>
                    <v-data-table
                        :headers="roleHeaders"
                        :items="roleItems"
                    >
                        <template v-slot:[`item.actions`]="{ item }">
                            <v-icon color="success" class="mr-1" @click="openCustomDialog('Edit', 'roles', item)">mdi-pencil</v-icon>
                            <v-icon color="error" @click="openCustomDialog('Delete', 'roles', item)">mdi-delete</v-icon>
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
        </v-row>

        <CustomDialog
            v-model="customDialog"
            :title="customDialogObject.title"
            :items="customDialogObject.items"
            :message="customDialogObject.message"
            :model="customDialogObject.model"
            @save="saveCrudFunction"
        ></CustomDialog>
    </div>
</template>

<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import axios from 'axios';
import CustomDialog from '../Components/CustomDialog.vue';

const page = usePage()
interface User {
    id: number;
    full_name: string;
    email_address: string;
    role: object;
}

interface Role {
    id: number;
    role_name: string;
    description: string;
}
const user = computed(() => page.props.user as User);

const userHeaders = ref([
    {title: 'Full Name', value: 'full_name'},
    {title: 'Email Address', value: 'email_address'},
    {title: 'Role', value: 'role.role_name', component: 'autocomplete', items: computed(() => roleItems.value)},
    {title: 'Actions', value: 'actions'},
])
const userItems = ref<User[]>([]);
async function getUsers() {
    try {
        const result = await axios.get('api/users');
        userItems.value = result.data.data;
    } catch (error) {
        if (error.response?.status === 401) {
            router.visit('/login');
        }
    }
}

const roleHeaders = ref([
    {title: 'Role Name', value: 'role_name'},
    {title: 'Description', value: 'description'},
    {title: 'Actions', value: 'actions'},
]);
const roleItems = ref<Role[]>([]);
async function getRoles() {
    const result = await axios.get('api/roles');
    roleItems.value = result.data.data;
}

onMounted(() => {
    getUsers();
    getRoles();
});

const userObject = ref({
    full_name: null,
    email_address: null,
    ["role.id"]: null,
    nominated_password: null,
    confirmed_password: null
});

const roleObject = ref({
    role_name: null,
    description: null
});

const customDialog = ref<object>(false);
const customDialogObject = reactive({
    title: "",
    items: {},
    model: {},
    message: ""
});

const openCustomDialog = (action: string, table: string, item: object) => {
    customDialog.value = true;
    actionStatus.value = action;
    tableStatus.value = table;
    
    const userHeader = [
        ...userHeaders.value.filter((item) => item.value !== 'actions'),
        {title: 'Password',  value: 'nominated_password'},
        {title: 'Confirm Password',  value: 'confirmed_password'},
    ];

    const roleHeader = [...roleHeaders.value.filter((item) => item.value !== 'actions')];

    if (action === 'Add') {
        if (table === 'users') {
            customDialogObject.title = 'Add user';
            customDialogObject.items = userHeader;
            customDialogObject.model = userObject.value     
        } else {
            customDialogObject.title = 'Add role';
            customDialogObject.items = roleHeader;
            customDialogObject.model = roleObject.value  
        }
    } else if (action === 'Edit') {
        if (table === 'users') {
            customDialogObject.title = 'Edit user';
            customDialogObject.items = userHeader
            customDialogObject.model = {...item};
        } else {
            customDialogObject.title = 'Edit role';
            customDialogObject.items = roleHeader;
            customDialogObject.model = {...item}
        }
    } else {
        if (table === 'users') {
            customDialogObject.title = 'Delete user';
            customDialogObject.message = item.full_name;
            customDialogObject.model = {...item}
        } else {
            customDialogObject.title = 'Delete role';
            customDialogObject.message = item.role_name;
            customDialogObject.model = {...item}
        }
    }
};

const actionStatus = ref<string>('');
const tableStatus = ref<string>('');

const saveCrudFunction = async (item: User) => {
    if (actionStatus.value !== 'Delete') {
        if (user.value.nominated_password !== item.nominated_password ||
            user.value.confirmed_password !== item.confirmed_password
        ) {
            if (item.nominated_password !== item.confirmed_password) {
                return alert("Password don't match");
            }
        }
    }

    try {
        if (actionStatus.value === 'Add') {
            if (tableStatus.value === 'users') {
                const result = await axios.post('api/users', item);
                alert(result.data.message)
            } else {
                const result = await axios.post('api/roles', item);
                alert(result.data.message)
            }
        } else if (actionStatus.value === 'Edit') {
            if (tableStatus.value === 'users') {
                const result = await axios.put('api/users/' + item.id, item);
                alert(result.data.message)
            } else {
                const result = await axios.put('api/roles/' + item.id, item);
                alert(result.data.message)
            }
        } else {
            if (tableStatus.value === 'users') {
                const result = await axios.delete('api/users/' + item.id);
                alert(result.data.message)
            } else {
                const result = await axios.delete('api/roles/' + item.id);
                alert(result.data.message)
            }
        }

        customDialog.value = false;
        location.reload(true);
        // if (tableStatus.value === 'users') {
        //     getUsers();
        // } else {
        //     getRoles();
        // }
    } catch (error) {
        let message = '';
        for (let err in error.response.data.errors) {
            message += "* " + error.response.data.errors[err] + '\n'
        }
        alert(message)
    }
}
</script>

<style scoped>

</style>
