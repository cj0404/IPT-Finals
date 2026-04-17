import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    isActive?: boolean;
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    flash: {
        success?: string | null;
        error?: string | null;
    };
    ziggy: {
        location: string;
        url: string;
        port: null | number;
        defaults: Record<string, unknown>;
        routes: Record<string, string>;
    };
}

export interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'doctor' | 'patient';
    avatar?: string | null;
    profile_photo_url?: string | null;
    doctor_profile?: DoctorProfile | null;
    patient_profile?: PatientProfile | null;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export interface DoctorProfile {
    id: number;
    name?: string;
    email?: string;
    specialty: string;
    phone?: string | null;
    room?: string | null;
    biography?: string | null;
    consultation_fee?: number | null | string;
    profile_photo_url?: string | null;
}

export interface PatientProfile {
    id: number;
    name?: string;
    email?: string;
    phone?: string | null;
    date_of_birth?: string | null;
    gender?: string | null;
    address?: string | null;
    emergency_contact_name?: string | null;
    emergency_contact_phone?: string | null;
    profile_photo_url?: string | null;
}

export interface AppointmentRecord {
    id: number;
    reference_code: string;
    status: string;
    status_label: string;
    scheduled_at: string;
    scheduled_at_human: string;
    duration_minutes: number;
    reason: string;
    notes?: string | null;
    internal_notes?: string | null;
    status_notes?: string | null;
    detail_url: string;
    qr_svg?: null | string;
    doctor: {
        id: number;
        name: string;
        specialty?: string | null;
        room?: string | null;
        photo_url?: string | null;
    };
    patient: {
        id: number;
        name: string;
        phone?: string | null;
        photo_url?: string | null;
    };
}

export interface OptionItem {
    value: number | string;
    label: string;
}

export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    links: Array<{ active: boolean; label: string; url: null | string }>;
}

export type BreadcrumbItemType = BreadcrumbItem;
