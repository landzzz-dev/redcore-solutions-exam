<template>
    <div class="center">
        <v-card rounded="xl" elevation="6" width="500px" class="pa-6">
            <v-card-title class="text-h5 text-center">Register your accout</v-card-title>
            <v-card-text>
                <v-form ref="form" class="d-flex flex-column ga-3">
                    <v-text-field
                        label="Full Name"
                        :rules="[v => !!v || 'Full name is required.']"
                        v-model="credential.full_name"
                    ></v-text-field>
                    <v-text-field
                        label="Email Address"
                        :rules="[v => !!v || 'Email address is required.']"
                        v-model="credential.email_address"
                    ></v-text-field>
                    <v-text-field
                        label="Password"
                        append-inner-icon="mdi-eye"
                        :rules="[v => !!v || 'Password is required.']"
                        v-model="credential.nominated_password"
                    ></v-text-field>
                    <v-text-field
                        label="Confirmed Password"
                        append-inner-icon="mdi-eye"
                        :rules="[v => !!v || 'Confirmed password is required.']"
                        v-model="credential.confirmed_password"
                    ></v-text-field>
                </v-form>
            </v-card-text>
            <v-card-actions>
                <v-btn size="large" class="w-100 bg-primary" @click="register()">
                    <v-icon class="mr-1">mdi-content-save</v-icon>
                    <span>Register</span>
                </v-btn>
            </v-card-actions>
            <!-- <div class="mt-6 mb-2 d-flex justify-space-between">
                <p>Already Registered?</p> <Link href="/login">Login Here</Link>
            </div> -->
        </v-card>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { reactive, ref } from 'vue';
import { Link } from '@inertiajs/vue3'

const credential = reactive({
    full_name: "",
    email_address: "",
    nominated_password: "",
    confirmed_password: "",
})

const form = ref()

async function register() {
    const { valid } = await form.value.validate();
    if (valid) {
        await axios.get('sanctum/csrf-cookie');
        await axios.post('api/register', credential);
        location.reload();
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
