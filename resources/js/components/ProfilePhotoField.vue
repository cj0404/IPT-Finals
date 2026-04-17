<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    form: any;
    preview?: string | null;
}>();
</script>

<template>
    <div class="grid gap-3">
        <Label for="profile_photo">Profile photo</Label>
        <div class="flex items-center gap-4">
            <div class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl bg-slate-100">
                <img v-if="preview" :src="preview" alt="Profile preview" class="h-full w-full object-cover" />
                <span v-else class="text-xs text-slate-500">No photo</span>
            </div>
            <Input id="profile_photo" type="file" accept="image/*" @input="(event: Event) => (form.profile_photo = (event.target as HTMLInputElement).files?.[0] ?? null)" />
        </div>
    </div>
</template>
