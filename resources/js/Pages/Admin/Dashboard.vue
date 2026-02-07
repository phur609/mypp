<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    total_users: Number,
    total_animals: Number,
    total_cases: Number,
    pending_cases: Number,
    completed_cases: Number,
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">🛠️ ผู้ดูแลระบบ (Admin)</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <h3 class="text-xl font-bold mb-4 text-gray-700">📊 ภาพรวมระบบวันนี้</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                        <p class="text-gray-500">สมาชิกทั้งหมด</p>
                        <p class="text-2xl font-bold">{{ total_users }} คน</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                        <p class="text-gray-500">วัวในระบบ</p>
                        <p class="text-2xl font-bold">{{ total_animals }} ตัว</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-red-500">
                        <p class="text-gray-500">แจ้งป่วย (รอหมอ)</p>
                        <p class="text-2xl font-bold text-red-600">{{ pending_cases }} เคส</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-purple-500">
                        <p class="text-gray-500">รักษาเสร็จสิ้น</p>
                        <p class="text-2xl font-bold">{{ completed_cases }} เคส</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>