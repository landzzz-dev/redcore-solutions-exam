<template>
    <div class="center">
        <v-card rounded="xl" elevation="6" width="500px" class="pa-6">
            <v-title class="pb-6 text-h5 text-center">Welcome, Login your accout</v-title>
            <v-card-text>
                <v-form ref="form" class="d-flex flex-column ga-2">
                    <v-text-field
                        clearable
                        label="Email Address"
                        prepend-inner-icon="mdi-account"
                        :rules="[v => !!v || 'Email address is required.']"
                        v-model="credential.email_address"
                    ></v-text-field>
                    <v-text-field
                        clearable
                        label="Password"
                        prepend-inner-icon="mdi-lock"
                        :rules="[v => !!v || 'Password is required.']"
                        v-model="credential.nominated_password"
                    ></v-text-field>
                </v-form>
            </v-card-text>
            <v-card-actions>
                <v-btn size="large" class="w-100 bg-primary" @click="login()">
                    <v-icon class="mr-1">mdi-login</v-icon>
                    <span>Login</span>
                </v-btn>
            </v-card-actions>
            <!-- <div class="mt-6 mb-2 d-flex justify-space-between">
                <p>Not Registered?</p> <Link href="/register">Register Here</Link>
            </div> -->
        </v-card>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { reactive, ref } from 'vue';
// import { Link } from '@inertiajs/vue3'

const credential = reactive({
    email_address: "",
    nominated_password: ""
})

const form = ref()

async function login() {
    try {
        const { valid } = await form.value.validate();
        if (valid) {
            await axios.get('sanctum/csrf-cookie');
            await axios.post('api/login', credential);
            location.reload();
        }
    } catch (error) {
        if (error.response.data.status === 'error') {
            alert(error.response.data.message);
        }
    }
}
</script>

<style scoped>
.center {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
</style>
