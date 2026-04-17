<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Clinic Appointment System" />

    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_#e0f2fe,_#f8fafc_45%,_#ecfdf5)] text-slate-900">
        <div class="mx-auto max-w-7xl px-6 py-10 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Clinic Appointment System</p>
                    <h1 class="mt-3 text-4xl font-semibold tracking-tight sm:text-6xl">Fast scheduling for admins, doctors, and patients.</h1>
                </div>
                <div class="hidden gap-3 md:flex">
                    <Link :href="route('login')" class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700">Log in</Link>
                    <Link :href="route('register')" class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-medium text-white">Patient register</Link>
                </div>
            </div>

            <div class="mt-16 grid gap-6 xl:grid-cols-[1.2fr,0.8fr]">
                <div class="rounded-[2rem] border border-white/60 bg-white/80 p-8 shadow-xl shadow-sky-100 backdrop-blur">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-3xl bg-sky-50 p-5">
                            <p class="text-sm font-medium text-sky-700">Patients</p>
                            <h2 class="mt-3 text-2xl font-semibold">Book appointments and get email updates.</h2>
                        </div>
                        <div class="rounded-3xl bg-emerald-50 p-5">
                            <p class="text-sm font-medium text-emerald-700">Doctors</p>
                            <h2 class="mt-3 text-2xl font-semibold">Manage status, schedules, and daily caseload.</h2>
                        </div>
                        <div class="rounded-3xl bg-amber-50 p-5">
                            <p class="text-sm font-medium text-amber-700">Admins</p>
                            <h2 class="mt-3 text-2xl font-semibold">Run reports, export PDFs, and oversee clinic flow.</h2>
                        </div>
                        <div class="rounded-3xl bg-violet-50 p-5">
                            <p class="text-sm font-medium text-violet-700">Automation</p>
                            <h2 class="mt-3 text-2xl font-semibold">Observers, queues, Mailtrap email, and QR access.</h2>
                        </div>
                    </div>
                </div>

                <div class="rounded-[2rem] bg-slate-900 p-8 text-white shadow-2xl shadow-slate-300">
                    <p class="text-sm uppercase tracking-[0.3em] text-sky-200">Why teams use it</p>
                    <ul class="mt-6 space-y-4 text-sm text-slate-200">
                        <li>Role-based dashboards keep each user focused on the right work.</li>
                        <li>Responsive Vue workflows make booking and updates feel app-like.</li>
                        <li>PDF reports and analytics turn appointment data into operational insight.</li>
                    </ul>
                    <div class="mt-8 flex gap-3">
                        <Link :href="route('register')" class="rounded-2xl bg-white px-4 py-2 text-sm font-medium text-slate-900">Create patient account</Link>
                        <Link :href="route('login')" class="rounded-2xl border border-white/20 px-4 py-2 text-sm font-medium text-white">Clinic login</Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
