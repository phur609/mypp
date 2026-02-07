<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    cases: Array
});

// --- ฟังก์ชันเปิด Google Maps ---
const openMap = (lat, lng) => {
    window.open(`https://www.google.com/maps/search/?api=1&query=${lat},${lng}`, '_blank');
};

// --- จัดการ Modal รักษา ---
const showTreatModal = ref(false);
const selectedCase = ref(null);
const formTreat = useForm({
    case_id: '',
    diagnosis: '',
    treatment: '',
    cost: '',
});

const openTreatModal = (c) => {
    selectedCase.value = c;
    formTreat.case_id = c.case_id;
    showTreatModal.value = true;
};

const submitTreat = () => {
    formTreat.post(route('medical-records.store'), {
        onSuccess: () => {
            showTreatModal.value = false;
            formTreat.reset();
        }
    });
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('th-TH', {
        day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });
};
</script>

<template>
    <Head title="Vet Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">🚑 แผงควบคุมสัตวแพทย์</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <h3 class="text-xl font-bold mb-4 text-gray-700 flex items-center">
                    🚨 งานด่วน! รอการรักษา ({{ cases.length }} เคส)
                </h3>

                <div v-if="cases.length === 0" class="bg-white p-10 rounded-lg shadow text-center border-l-4 border-green-500">
                    <p class="text-2xl mb-2">🎉</p>
                    <p class="text-gray-500 text-lg">เยี่ยมมาก! วันนี้ไม่มีสัตว์ป่วยเลย</p>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    <div v-for="c in cases" :key="c.case_id" class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition flex flex-col">
                        
                        <div class="p-4 bg-gray-50 border-b flex gap-4 items-center">
                            <div class="h-16 w-16 flex-shrink-0 bg-gray-200 rounded-full overflow-hidden border-2 border-white shadow-sm">
                                <img v-if="c.animal.animal_image" :src="`/storage/${c.animal.animal_image}`" class="h-full w-full object-cover">
                                <div v-else class="h-full w-full flex items-center justify-center text-2xl">🐮</div>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg text-gray-800">
                                    {{ c.animal.animal_name }} 
                                    <span class="text-sm text-gray-500 font-normal">(เบอร์หู: {{ c.animal.animal_ear_tag }})</span>
                                </h4>
                                <div class="text-sm text-gray-600 flex flex-col">
                                    <span>👤 เจ้าของ: {{ c.reporter.user_name }}</span>
                                    <span class="text-xs text-gray-400">📞 <a :href="`tel:${c.reporter.user_phone}`" class="text-blue-500 underline">{{ c.reporter.user_phone }}</a></span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 flex-1">
                            <div class="flex justify-between items-start mb-2">
                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">แจ้งเมื่อ: {{ formatDate(c.created_at) }}</span>
                            </div>

                            <p class="text-gray-700 font-medium mb-3">อาการ: "{{ c.symptoms }}"</p>
                            
                            <div v-if="c.symptom_image" class="mt-2 p-2 bg-gray-50 rounded border border-gray-100">
                                <p class="text-xs text-gray-500 mb-1 font-bold">📸 ภาพถ่ายอาการ:</p>
                                <a :href="`/storage/${c.symptom_image}`" target="_blank" class="block group relative">
                                    <img :src="`/storage/${c.symptom_image}`" class="w-full h-48 object-cover rounded-lg shadow-sm group-hover:opacity-90 transition">
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                        <span class="bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">🔍 คลิกเพื่อดูรูปใหญ่</span>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="px-4 py-3 bg-gray-50 border-t flex gap-2 mt-auto">
                            <button @click="openMap(c.latitude, c.longitude)" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-bold shadow flex items-center justify-center gap-2 text-sm">
                                📍 นำทาง (GPS)
                            </button>
                            <button @click="openTreatModal(c)" 
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-bold shadow flex items-center justify-center gap-2 text-sm">
                                💉 รักษาทันที
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div v-if="showTreatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white p-6 rounded-lg w-full max-w-lg shadow-2xl">
                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <h3 class="text-xl font-bold text-gray-800">📋 บันทึกผลการรักษา</h3>
                    <button @click="showTreatModal = false" class="text-gray-400 hover:text-gray-600 text-xl">×</button>
                </div>

                <div class="mb-4 text-sm text-gray-600 bg-blue-50 p-3 rounded">
                    รักษา: <b>{{ selectedCase?.animal.animal_name }}</b> ({{ selectedCase?.animal.animal_ear_tag }})<br>
                    อาการ: {{ selectedCase?.symptoms }}
                </div>
                
                <form @submit.prevent="submitTreat" class="space-y-4">
                    <div>
                        <InputLabel value="วินิจฉัยโรค (เป็นอะไร?)" />
                        <textarea v-model="formTreat.diagnosis" class="w-full border-gray-300 rounded h-20 focus:border-green-500 focus:ring-green-500" required placeholder="เช่น ไข้ขา, ท้องอืด..."></textarea>
                    </div>
                    <div>
                        <InputLabel value="วิธีการรักษา/ยาที่ให้" />
                        <textarea v-model="formTreat.treatment" class="w-full border-gray-300 rounded h-20 focus:border-green-500 focus:ring-green-500" required placeholder="เช่น ฉีดยาแก้อักเสบ, ให้เกลือแร่..."></textarea>
                    </div>
                    <div>
                        <InputLabel value="ค่ารักษา (บาท)" />
                        <TextInput type="number" v-model="formTreat.cost" class="w-full focus:border-green-500 focus:ring-green-500" required />
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" @click="showTreatModal = false" class="px-4 py-2 bg-gray-200 rounded text-gray-700 hover:bg-gray-300">ยกเลิก</button>
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded font-bold shadow hover:bg-green-700 flex items-center gap-2">
                            <span>💾 บันทึกและปิดเคส</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </AuthenticatedLayout>
</template>