<template>
    <v-app>
        <v-app-bar color="primary">
            <v-toolbar-title>Redcore Solutions Exam</v-toolbar-title>
            <v-app-bar-nav-icon @click="logout()">
                <v-icon v-tooltip="'Logout'">mdi-logout</v-icon>
            </v-app-bar-nav-icon>
        </v-app-bar>

        <v-main>
            <v-container>
                <HomePage></HomePage>
            </v-container>
        </v-main>
    </v-app>
</template>

<script setup lang="ts">
import axios from 'axios';
import HomePage from './Pages/HomePage.vue';

async function logout() {
    await axios.post('api/logout');
    location.reload();
}
</script>

<style scoped>

</style>
