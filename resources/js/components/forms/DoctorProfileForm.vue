<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import ProfilePhotoField from '@/components/ProfilePhotoField.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    form: any;
    preview?: string | null;
}>();
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2">
        <div class="grid gap-2">
            <Label for="doctor_name">Name</Label>
            <Input id="doctor_name" v-model="form.name" />
            <InputError :message="form.errors.name" />
        </div>
        <div class="grid gap-2">
            <Label for="doctor_email">Email</Label>
            <Input id="doctor_email" type="email" v-model="form.email" />
            <InputError :message="form.errors.email" />
        </div>
        <div class="grid gap-2">
            <Label for="doctor_password">Password</Label>
            <Input id="doctor_password" type="password" v-model="form.password" />
            <InputError :message="form.errors.password" />
        </div>
        <div class="grid gap-2">
            <Label for="doctor_password_confirmation">Confirm password</Label>
            <Input id="doctor_password_confirmation" type="password" v-model="form.password_confirmation" />
        </div>
        <div class="grid gap-2">
            <Label for="doctor_specialty">Specialty</Label>
            <Input id="doctor_specialty" v-model="form.specialty" />
            <InputError :message="form.errors.specialty" />
        </div>
        <div class="grid gap-2">
            <Label for="doctor_room">Room</Label>
            <Input id="doctor_room" v-model="form.room" />
            <InputError :message="form.errors.room" />
        </div>
        <div class="grid gap-2">
            <Label for="doctor_phone">Phone</Label>
            <Input id="doctor_phone" v-model="form.phone" />
            <InputError :message="form.errors.phone" />
        </div>
        <div class="grid gap-2">
            <Label for="doctor_fee">Consultation fee</Label>
            <Input id="doctor_fee" type="number" step="0.01" v-model="form.consultation_fee" />
            <InputError :message="form.errors.consultation_fee" />
        </div>
        <div class="grid gap-2 md:col-span-2">
            <Label for="doctor_biography">Biography</Label>
            <textarea
                id="doctor_biography"
                v-model="form.biography"
                class="min-h-28 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
            />
            <InputError :message="form.errors.biography" />
        </div>
        <div class="md:col-span-2">
            <ProfilePhotoField :form="form" :preview="preview" />
            <InputError class="mt-2" :message="form.errors.profile_photo" />
        </div>
    </div>
</template>
