<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    cases: Array
});

// ฟังก์ชันแปลงวันที่
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('th-TH', {
        day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });
};
</script>

<template>
    <Head title="งานที่รักษาเสร็จแล้ว" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">✅ งานที่รักษาเสร็จแล้ว (Completed Cases)</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg border border-green-200 flex justify-between items-center">
                    <span class="font-bold text-lg">📊 จำนวนเคสทั้งหมด: {{ cases.length }} เคส</span>
                </div>

                <div v-if="cases.length === 0" class="text-center py-10 bg-white rounded shadow text-gray-400">
                    ยังไม่มีประวัติการรักษา
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div v-for="c in cases" :key="c.case_id" class="bg-white rounded-lg shadow border-l-4 border-green-500 overflow-hidden">
                        
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 rounded-full bg-gray-200 overflow-hidden mr-3 border">
                                        <img v-if="c.animal.animal_image" :src="`/storage/${c.animal.animal_image}`" class="h-full w-full object-cover">
                                        <span v-else class="flex h-full w-full items-center justify-center text-xs text-gray-500">No Img</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-lg text-gray-800">{{ c.animal.animal_name }} ({{ c.animal.animal_ear_tag }})</h3>
                                        <p class="text-xs text-gray-500">เจ้าของ: {{ c.reporter.user_name }}</p>
                                    </div>
                                </div>
                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">เสร็จสิ้น</span>
                            </div>

                            <hr class="my-2">

                            <div class="text-sm space-y-2 mt-3">
                                <p class="text-gray-600">
                                    <span class="font-bold text-red-500">🤒 อาการแจ้ง:</span> {{ c.symptoms }}
                                </p>
                                
                                <div class="bg-gray-50 p-3 rounded border border-gray-100">
                                    <p class="font-bold text-gray-700 mb-1">👨‍⚕️ บันทึกการรักษา:</p>
                                    
                                    <p><span class="font-semibold">วินิจฉัย:</span> {{ c.medical_record?.diagnosis_details || '-' }}</p>
                                    <p><span class="font-semibold">วิธีรักษา:</span> {{ c.medical_record?.treatment_details || '-' }}</p>
                                    <p class="mt-2 text-right font-bold text-lg text-green-600">
                                        💰 ค่ารักษา: {{ c.medical_record?.cost || 0 }} บาท
                                    </p>
                                </div>

                                <p class="text-xs text-gray-400 text-right pt-2">
                                    วันที่ปิดเคส: {{ formatDate(c.updated_at) }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>