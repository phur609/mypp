<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="ยินดีต้อนรับ" />

    <div class="min-h-screen flex flex-col items-center justify-center bg-green-50">
        
        <div class="text-8xl mb-4 animate-bounce">
            🐮
        </div>

        <h1 class="text-4xl font-bold text-green-800 mb-2">
            Cattle System
        </h1>
        <p class="text-xl text-gray-600 mb-8">
            ระบบจัดการฟาร์มวัวและสุขภาพสัตว์
        </p>

        <div class="space-x-4">
            
            <Link
                v-if="$page.props.auth.user"
                :href="route('dashboard')"
                class="px-6 py-3 bg-green-600 text-white rounded-lg font-bold shadow hover:bg-green-700 transition"
            >
                🚀 ไปที่หน้าทำงาน (Dashboard)
            </Link>

            <template v-else>
                <Link
                    :href="route('login')"
                    class="px-6 py-3 bg-white text-green-700 border-2 border-green-600 rounded-lg font-bold shadow hover:bg-green-50 transition"
                >
                    🔑 เข้าสู่ระบบ
                </Link>

                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="px-6 py-3 bg-green-600 text-white rounded-lg font-bold shadow hover:bg-green-700 transition"
                >
                    📝 ลงทะเบียนใหม่
                </Link>
            </template>
        </div>

        <div class="mt-12 text-sm text-gray-400">
            พัฒนาโดย นักศึกษาโปรเจกต์จบ 🎓
        </div>

    </div>
</template>