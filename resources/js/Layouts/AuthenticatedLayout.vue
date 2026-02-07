<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

// ตัวแปรสำหรับเปิด/ปิดเมนูในมือถือ
const showingNavigationDropdown = ref(false);

// ดึงข้อมูลผู้ใช้ปัจจุบันเพื่อเช็คบทบาท (Role)
const user = usePage().props.auth.user;

// เช็คว่าลิงก์ไหนกำลังเปิดอยู่ (เพื่อให้ขึ้นสีเข้ม)
const route = window.route;
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex">
        
        <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col h-screen sticky top-0">
            
            <div class="h-16 flex items-center px-6 border-b border-gray-200 bg-green-600">
                <Link :href="route('dashboard')" class="text-xl font-bold text-white flex items-center gap-2">
                    🐮 Cattle System
                </Link>
            </div>

            <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                
                <Link :href="route('dashboard')" 
                      :class="{'bg-green-50 text-green-700 font-bold border-r-4 border-green-600': $page.url === '/dashboard'}"
                      class="flex items-center px-3 py-3 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition">
                    <span class="mr-3 text-xl">📊</span>
                    แดชบอร์ด
                </Link>

                <div v-if="user.user_role === 'Owner'" class="mt-6">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">เมนูเกษตรกร</p>
                    <Link href="#" class="flex items-center px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100">
                        <span class="mr-3">🐮</span> วัวของฉัน
                    </Link>
                    <Link href="#" class="flex items-center px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100">
                        <span class="mr-3">🚨</span> ประวัติแจ้งป่วย
                    </Link>
                </div>

                <div v-if="user.user_role === 'Vet'" class="mt-6">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">เมนูสัตวแพทย์</p>
                    <Link :href="route('dashboard')" class="flex items-center px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100">
                        <span class="mr-3">🚑</span> งานที่รอรักษา
                    </Link>
                    <Link :href="route('vet.history')" class="flex items-center px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100">
                        <span class="mr-3">✅</span> งานที่เสร็จแล้ว
                    </Link>
                </div>

                <div v-if="user.user_role === 'Admin'" class="mt-6">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">ผู้ดูแลระบบ</p>
                    <Link :href="route('admin.users')" class="flex items-center px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100">
                        <span class="mr-3">👥</span> จัดการสมาชิก
                    </Link>
                    <Link href="#" class="flex items-center px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100">
                        <span class="mr-3">💊</span> ข้อมูลยา/โรค
                    </Link>
                </div>

            </div>

            <div class="p-4 border-t border-gray-200 bg-gray-50">
                <Link :href="route('profile.edit')" class="flex items-center mb-3 text-sm text-gray-600 hover:text-green-700">
                    <span class="mr-2">👤</span> แก้ไขโปรไฟล์
                </Link>
                <Link :href="route('logout')" method="post" as="button" class="flex items-center w-full text-sm text-red-600 hover:text-red-800 font-bold">
                    <span class="mr-2">🚪</span> ออกจากระบบ
                </Link>
            </div>
        </aside>


        <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
            
            <header class="bg-white shadow h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-10">
                
                <div class="md:hidden">
                    <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 px-4">
                    <slot name="header" />
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-medium text-gray-800">{{ user.user_name }}</div>
                        <div class="text-xs text-gray-500">{{ user.user_role }}</div>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">
                        {{ user.user_name.charAt(0) }}
                    </div>
                </div>
            </header>

            <div v-if="showingNavigationDropdown" class="md:hidden bg-white border-b border-gray-200 p-4">
                <Link :href="route('dashboard')" class="block py-2 text-gray-700 font-bold">แดชบอร์ด</Link>
                <Link :href="route('profile.edit')" class="block py-2 text-gray-600">โปรไฟล์</Link>
                <Link :href="route('logout')" method="post" as="button" class="block py-2 text-red-600 w-full text-left">ออกจากระบบ</Link>
            </div>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                
                <div v-if="$page.props.flash?.message" class="max-w-7xl mx-auto mb-4">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                        <strong class="font-bold">สำเร็จ! </strong>
                        <span class="block sm:inline">{{ $page.props.flash.message }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" @click="$page.props.flash.message = null">
                            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                        </span>
                    </div>
                </div>
                <slot />
            </main>
        </div>

    </div>
</template>