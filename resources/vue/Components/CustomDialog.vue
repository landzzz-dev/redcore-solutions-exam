<template>
    <div>
        <v-dialog persistent width="450px" v-model="dialog"> 
            <v-card v-if="!title.includes('Delete')">
                <v-card-title>
                    <div>{{ title }}</div>
                    <v-icon @click="closeDialog()">mdi-close</v-icon>
                </v-card-title>
                <v-card-text>
                    <v-form ref="form" class="d-flex flex-column ga-2">
                        <div v-for="(item, index) in items" :key="index">
                            <v-text-field
                                v-if="item.component !== 'autocomplete'"
                                :label="item.title"
                                :rules="[v => !!v || item.title + ' is required.']"
                                v-model="model[item.value]"
                            ></v-text-field>
                            <v-autocomplete
                                v-else
                                :label="item.title"
                                item-title="role_name"
                                item-value="id"
                                :items="item.items"
                                :rules="[v => !!v || item.title + ' is required.']"
                                v-model="model.role_id"
                            ></v-autocomplete>
                        </div>
                    </v-form>
                </v-card-text>
                <v-card-actions>
                    <v-btn class="w-100 bg-success" @click="saveCrudFunction(model)">
                        <v-icon>mdi-content-save</v-icon>
                        <span>Save</span>
                    </v-btn>
                </v-card-actions>
            </v-card>
            <v-card v-else>
                <v-card-title>
                    <div>{{ title }}</div>
                    <v-icon @click="dialog = false">mdi-close</v-icon>
                </v-card-title>
                <v-card-text class="text-h6 pa-10 text-center">
                    Are you sure to delete <b>{{ message }}</b>?
                </v-card-text>
                <v-card-actions class="d-flex">
                    <v-btn class="bg-error w-50 flex-fill" @click="dialog = false">NO</v-btn>
                    <v-btn class="bg-primary w-50 flex-fill" @click="saveCrudFunction(model, true)">YES</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';

const dialog = defineModel();

defineProps({
    title: String,
    items: Object,
    model: Object,
    message: String
});

const emit = defineEmits(['save']);

const form = ref();

const saveCrudFunction = async (model: object, isDelete: string) => {
    if (isDelete) {
        emit('save', model);
    } else {
        const { valid } = await form.value.validate();
        if (valid) {
            emit('save', model);
        }
    }
}

const closeDialog = () => {
    dialog.value = false;
    form.value.reset();
}

</script>

<style scoped>

</style>