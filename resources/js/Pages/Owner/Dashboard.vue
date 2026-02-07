<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router, Link } from '@inertiajs/vue3'; // ✅ เพิ่ม Link
import { ref, watch } from 'vue'; // ✅ เพิ่ม watch
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { debounce } from 'lodash'; // ✅ เพิ่ม debounce สำหรับหน่วงเวลาค้นหา

// รับข้อมูล animals (ตอนนี้เป็น Object ที่มี pagination) และ filters (คำค้นหา)
const props = defineProps({
    animals: Object,
    filters: Object
});

// === 🔍 ส่วนที่ 0: ระบบค้นหา ===
const search = ref(props.filters?.search || '');

// เมื่อพิมพ์ search ให้ส่งค่าไป Server (หน่วงเวลา 500ms ไม่ให้ยิงรัวเกินไป)
watch(search, debounce((value) => {
    router.get(route('dashboard'), { search: value }, {
        preserveState: true, // ไม่รีเฟรชทั้งหน้า
        replace: true        // ไม่เก็บประวัติ URL รกๆ
    });
}, 500));

// === ส่วนที่ 1: จัดการการเพิ่ม/แก้ไขสัตว์ ===
const showModal = ref(false);
const isEditing = ref(false);
const form = useForm({
    id: null,
    animal_name: '',
    animal_ear_tag: '',
    animal_species: 'วัวเนื้อ',
    animal_image: null,
});

const openCreateModal = () => {
    isEditing.value = false;
    form.reset();
    showModal.value = true;
};

const openEditModal = (animal) => {
    isEditing.value = true;
    form.id = animal.animal_id;
    form.animal_name = animal.animal_name;
    form.animal_ear_tag = animal.animal_ear_tag;
    form.animal_species = animal.animal_species;
    form.animal_image = null;
    showModal.value = true;
};

const submitAnimal = () => {
    if (isEditing.value) {
        // กรณีแก้ไข
        router.post(route('animals.update', form.id), {
            _method: 'put',
            animal_name: form.animal_name,
            animal_ear_tag: form.animal_ear_tag,
            animal_species: form.animal_species,
            animal_image: form.animal_image,
        }, {
            onSuccess: () => showModal.value = false
        });
    } else {
        // กรณีเพิ่มใหม่
        form.post(route('animals.store'), {
            onSuccess: () => {
                showModal.value = false;
                form.reset();
            }
        });
    }
};

const deleteAnimal = (id) => {
    if (confirm('คุณต้องการลบข้อมูลสัตว์ตัวนี้ใช่หรือไม่?')) {
        router.delete(route('animals.destroy', id));
    }
};

// === ส่วนที่ 2: จัดการการแจ้งป่วย ===
const showCaseModal = ref(false);
const caseForm = useForm({
    animal_id: '',
    symptoms: '',
    latitude: '',
    longitude: '',
    symptom_image: null,
});

const openCaseModal = (animalId) => {
    caseForm.reset();
    caseForm.animal_id = animalId;
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((position) => {
            caseForm.latitude = position.coords.latitude;
            caseForm.longitude = position.coords.longitude;
        });
    }
    showCaseModal.value = true;
};

const submitCase = () => {
    caseForm.post(route('cases.store'), {
        onSuccess: () => showCaseModal.value = false
    });
};

// === ส่วนที่ 3: ดูประวัติการรักษา (History) ===
const showHistoryModal = ref(false);
const selectedAnimalHistory = ref(null);
const historyLoading = ref(false);

const openHistoryModal = async (animal) => {
    selectedAnimalHistory.value = null;
    showHistoryModal.value = true;
    historyLoading.value = true;

    try {
        const response = await fetch(route('animals.history', animal.animal_id));
        const data = await response.json();
        selectedAnimalHistory.value = {
            animal: animal,
            records: data
        };
    } catch (error) {
        alert('ไม่สามารถดึงข้อมูลประวัติได้');
    } finally {
        historyLoading.value = false;
    }
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('th-TH', {
        day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });
};
</script>

<template>
    <Head title="เมนูเกษตรกร" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">🌽 แผงควบคุมเกษตรกร</h2>
                <button @click="openCreateModal" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 transition">
                    + ลงทะเบียนสัตว์ใหม่
                </button>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        
                        <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
                            <h3 class="text-lg font-bold">📋 รายชื่อสัตว์เลี้ยงของคุณ</h3>
                            
                            <div class="relative w-full md:w-64">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">🔍</span>
                                <input v-model="search" type="text" placeholder="ค้นหาชื่อ หรือเบอร์หู..." 
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 text-sm">
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">รูปภาพ</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">เบอร์หู</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ชื่อ</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">สถานะ</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="animal in animals.data" :key="animal.animal_id">
                                        <td class="px-6 py-4">
                                            <div class="h-12 w-12 rounded-full overflow-hidden bg-gray-100 border">
                                                <img v-if="animal.animal_image" :src="`/storage/${animal.animal_image}`" class="h-full w-full object-cover">
                                                <span v-else class="flex items-center justify-center h-full text-xs text-gray-400">No Img</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-blue-600 font-bold">{{ animal.animal_ear_tag }}</td>
                                        <td class="px-6 py-4 font-medium">{{ animal.animal_name }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs rounded-full" 
                                                :class="animal.animal_status === 'Normal' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                                                {{ animal.animal_status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                            <button @click="openHistoryModal(animal)" class="text-yellow-600 hover:text-yellow-800 border border-yellow-200 px-2 py-1 rounded text-sm bg-yellow-50">
                                                📜 ประวัติ
                                            </button>
                                            
                                            <button @click="openEditModal(animal)" class="text-orange-500 hover:text-orange-700 border border-orange-200 px-2 py-1 rounded text-sm hover:bg-orange-50">
                                                ✏️ แก้ไข
                                            </button>
                                            
                                            <button @click="deleteAnimal(animal.animal_id)" class="text-gray-400 hover:text-red-600 border border-gray-200 px-2 py-1 rounded text-sm hover:bg-red-50">
                                                🗑 ลบ
                                            </button>
                                            
                                            <button @click="openCaseModal(animal.animal_id)" class="bg-red-600 text-white px-3 py-1 rounded text-sm shadow hover:bg-red-700">
                                                🚨 แจ้งป่วย
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="animals.data.length === 0">
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            ไม่พบข้อมูลสัตว์เลี้ยงที่ค้นหา
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex justify-end space-x-1" v-if="animals.links.length > 3">
                            <template v-for="(link, key) in animals.links" :key="key">
                                <div v-if="link.url === null" class="px-3 py-1 text-gray-400 bg-white border rounded text-sm" v-html="link.label" />
                                <Link v-else :href="link.url" class="px-3 py-1 border rounded text-sm hover:bg-gray-100 transition" 
                                    :class="{ 'bg-green-600 text-white border-green-600': link.active, 'bg-white text-gray-700': !link.active }" 
                                    v-html="link.label" />
                            </template>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white p-6 rounded-lg w-full max-w-md shadow-xl">
                <h3 class="text-xl font-bold mb-4">{{ isEditing ? '✏️ แก้ไขข้อมูลสัตว์' : '+ ลงทะเบียนสัตว์ใหม่' }}</h3>
                <form @submit.prevent="submitAnimal" class="space-y-4">
                    <div>
                        <InputLabel value="ชื่อเรียก" />
                        <TextInput v-model="form.animal_name" class="w-full" required />
                    </div>
                    <div>
                        <InputLabel value="เบอร์หู" />
                        <TextInput v-model="form.animal_ear_tag" class="w-full" required />
                    </div>
                    <div>
                        <InputLabel value="ชนิด/สายพันธุ์" />
                        <select v-model="form.animal_species" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="วัวเนื้อ">วัวเนื้อ</option>
                            <option value="วัวนม">วัวนม</option>
                            <option value="ควาย">ควาย</option>
                        </select>
                    </div>
                    <div>
                        <InputLabel value="รูปถ่าย (ถ้าจะเปลี่ยนให้เลือกใหม่)" v-if="isEditing" />
                        <InputLabel value="รูปถ่าย" v-else />
                        <input type="file" @change="e => form.animal_image = e.target.files[0]" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showModal = false" class="px-4 py-2 bg-gray-200 rounded">ยกเลิก</button>
                        
                        <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-green-600 text-white rounded font-bold shadow hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
                            <span v-if="form.processing" class="mr-2">⏳</span>
                            {{ form.processing ? 'กำลังบันทึก...' : (isEditing ? 'บันทึกแก้ไข' : 'ลงทะเบียน') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div v-if="showCaseModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white p-6 rounded-lg w-full max-w-md shadow-xl border-t-4 border-red-500">
                <h3 class="text-xl font-bold mb-4 text-red-600">🚨 แจ้งสัตว์ป่วยฉุกเฉิน</h3>
                <form @submit.prevent="submitCase" class="space-y-4">
                    <div>
                        <InputLabel value="อาการเบื้องต้น" />
                        <textarea v-model="caseForm.symptoms" class="w-full border-gray-300 rounded-md" rows="3" required placeholder="เช่น ซึม ไม่กินหญ้า..."></textarea>
                    </div>
                    <div>
                        <InputLabel value="ถ่ายรูปอาการ (ถ้ามี)" />
                        <input type="file" @change="e => caseForm.symptom_image = e.target.files[0]" class="w-full text-sm border p-1 rounded" />
                    </div>
                    <div class="text-xs text-gray-500 bg-gray-100 p-2 rounded">
                        📍 ระบบจะส่งพิกัด GPS ของคุณไปให้หมออัตโนมัติ ({{ caseForm.latitude }}, {{ caseForm.longitude }})
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showCaseModal = false" class="px-4 py-2 bg-gray-200 rounded">ยกเลิก</button>
                        
                        <button type="submit" :disabled="caseForm.processing" class="px-4 py-2 bg-red-600 text-white rounded font-bold shadow hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ caseForm.processing ? 'กำลังส่งข้อมูล...' : 'ส่งแจ้งเตือน 🚑' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div v-if="showHistoryModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg w-full max-w-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">
                
                <div class="p-4 bg-gray-100 border-b flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">
                        📜 ประวัติการรักษา: {{ selectedAnimalHistory?.animal?.animal_name }}
                    </h3>
                    <button @click="showHistoryModal = false" class="text-gray-500 hover:text-black text-2xl">×</button>
                </div>

                <div class="p-4 overflow-y-auto flex-1">
                    <div v-if="historyLoading" class="text-center py-10 text-gray-500">
                        กำลังโหลดข้อมูล... ⏳
                    </div>

                    <div v-else-if="selectedAnimalHistory?.records.length === 0" class="text-center py-10 text-gray-400 border-2 border-dashed rounded-lg">
                        ยังไม่มีประวัติการรักษา
                    </div>

                    <div v-else class="space-y-4">
                        <div v-for="record in selectedAnimalHistory.records" :key="record.case_id" class="border rounded-lg p-4 hover:shadow transition bg-white relative">
                            <div class="absolute top-4 right-4 text-xs text-gray-400">
                                วันที่: {{ formatDate(record.created_at) }}
                            </div>
                            
                            <div class="mb-2">
                                <span class="bg-red-100 text-red-800 text-xs px-2 py-0.5 rounded font-bold">อาการ</span>
                                <span class="ml-2 text-gray-700">{{ record.symptoms }}</span>
                            </div>

                            <div v-if="record.medical_record" class="bg-green-50 p-3 rounded border border-green-100 text-sm">
                                <div class="font-bold text-green-800 mb-1">✅ ผลการรักษา (หมอ{{ record.medical_record.vet?.user_name }})</div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                    <p><b>วินิจฉัย:</b> {{ record.medical_record.diagnosis_details }}</p>
                                    <p><b>การรักษา:</b> {{ record.medical_record.treatment_details }}</p>
                                    <p><b>ค่ารักษา:</b> {{ record.medical_record.cost }} บาท</p>
                                </div>
                            </div>
                            <div v-else class="text-orange-500 text-sm italic mt-2">
                                ⏳ รอการบันทึกผลจากหมอ...
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="p-3 border-t bg-gray-50 text-right">
                    <button @click="showHistoryModal = false" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">ปิด</button>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>