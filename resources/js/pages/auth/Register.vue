<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

const props = defineProps<{
    roleLabel?: string;
}>();

const form = useForm({
    name: '',
    email: '',
    phone: '',
    date_of_birth: '',
    gender: '',
    address: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthBase
        :title="`Create a ${props.roleLabel ?? 'patient'} account`"
        description="Register as a patient to request appointments and receive status emails."
    >
        <Head title="Patient Registration" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input id="name" type="text" required autofocus tabindex="1" autocomplete="name" v-model="form.name" placeholder="Full name" />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input id="email" type="email" required tabindex="2" autocomplete="email" v-model="form.email" placeholder="email@example.com" />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="phone">Phone</Label>
                    <Input id="phone" type="text" tabindex="3" autocomplete="tel" v-model="form.phone" placeholder="+63 900 123 4567" />
                    <InputError :message="form.errors.phone" />
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="date_of_birth">Date of birth</Label>
                        <Input id="date_of_birth" type="date" tabindex="4" v-model="form.date_of_birth" />
                        <InputError :message="form.errors.date_of_birth" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="gender">Gender</Label>
                        <select
                            id="gender"
                            v-model="form.gender"
                            class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
                        >
                            <option value="">Select gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="non_binary">Non-binary</option>
                        </select>
                        <InputError :message="form.errors.gender" />
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="address">Address</Label>
                    <textarea
                        id="address"
                        v-model="form.address"
                        class="min-h-24 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
                    />
                    <InputError :message="form.errors.address" />
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="emergency_contact_name">Emergency contact name</Label>
                        <Input id="emergency_contact_name" type="text" tabindex="5" v-model="form.emergency_contact_name" />
                        <InputError :message="form.errors.emergency_contact_name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="emergency_contact_phone">Emergency contact phone</Label>
                        <Input id="emergency_contact_phone" type="text" tabindex="6" v-model="form.emergency_contact_phone" />
                        <InputError :message="form.errors.emergency_contact_phone" />
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <Input id="password" type="password" required tabindex="7" autocomplete="new-password" v-model="form.password" placeholder="Password" />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">Confirm password</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        tabindex="8"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        placeholder="Confirm password"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <Button type="submit" class="mt-2 w-full" tabindex="9" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    Create patient account
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                Already have an account?
                <TextLink :href="route('login')" class="underline underline-offset-4" tabindex="10">Log in</TextLink>
            </div>
        </form>
    </AuthBase>
</template>
