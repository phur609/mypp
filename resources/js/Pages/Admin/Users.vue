<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3'; // ✅ เพิ่ม Link
import { ref, watch } from 'vue';
import { debounce } from 'lodash'; // ✅ ใช้ debounce หน่วงเวลาค้นหา

// รับข้อมูล users (แบบ Pagination) และ filters
const props = defineProps({
    users: Object,
    filters: Object
});

// === 🔍 ระบบค้นหา ===
const search = ref(props.filters?.search || '');

watch(search, debounce((value) => {
    router.get(route('admin.users'), { search: value }, {
        preserveState: true,
        replace: true
    });
}, 500));

// ฟังก์ชันลบสมาชิก
const deleteUser = (id, name) => {
    if (confirm(`⚠️ คำเตือน!\n\nคุณต้องการไล่ "${name}" ออกจากระบบใช่หรือไม่?\n(ข้อมูลวัวและประวัติการรักษาของคนนี้จะหายไปทั้งหมด)`)) {
        router.delete(route('admin.users.destroy', id));
    }
};

// ฟังก์ชันแปลงวันที่
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('th-TH', {
        day: 'numeric', month: 'short', year: 'numeric'
    });
};
</script>

<template>
    <Head title="จัดการสมาชิก" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">👥 จัดการสมาชิก (User Management)</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">รายชื่อสมาชิกทั้งหมด</h3>
                            <p class="text-sm text-gray-500">จำนวนทั้งหมด: {{ users.total }} คน</p>
                        </div>

                        <div class="relative w-full md:w-72">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">🔍</span>
                            <input v-model="search" type="text" placeholder="ค้นหาชื่อ หรืออีเมล..." 
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 text-sm shadow-sm">
                        </div>
                    </div>

                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ชื่อผู้ใช้</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">บทบาท (Role)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">วันที่สมัคร</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold mr-3 text-lg">
                                                {{ user.user_name.charAt(0) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-gray-900">{{ user.user_name }}</div>
                                                <div class="text-sm text-gray-500">{{ user.email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                                            :class="{
                                                'bg-purple-100 text-purple-800': user.user_role === 'Admin',
                                                'bg-blue-100 text-blue-800': user.user_role === 'Vet',
                                                'bg-green-100 text-green-800': user.user_role === 'Owner'
                                            }">
                                            {{ user.user_role }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ formatDate(user.created_at) }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium">
                                        <button 
                                            v-if="user.user_role !== 'Admin'"
                                            @click="deleteUser(user.id, user.user_name)" 
                                            class="text-red-600 hover:text-red-900 border border-red-200 px-3 py-1 rounded hover:bg-red-50 transition"
                                        >
                                            🗑️ ไล่ออก
                                        </button>
                                        <span v-else class="text-gray-300 italic">ห้ามลบ</span>
                                    </td>
                                </tr>
                                
                                <tr v-if="users.data.length === 0">
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                        ไม่พบรายชื่อสมาชิกที่ค้นหา
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-between items-center">
                        <div class="text-sm text-gray-600">
                            แสดงหน้า {{ users.current_page }} จาก {{ users.last_page }}
                        </div>
                        <div class="flex space-x-1">
                            <template v-for="(link, key) in users.links" :key="key">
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
    </AuthenticatedLayout>
</template>