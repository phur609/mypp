<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    user_name: '',
    user_phone: '',
    user_role: 'Owner', // เริ่มต้นเป็นเกษตรกร
    password: '',
    password_confirmation: '',
    address_detail: '',
    moo: '',
    sub_district: '',
    district: '',
    province: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <div class="mb-4 text-center">
            <h2 class="text-xl font-bold text-gray-700">สมัครสมาชิก</h2>
            <p class="text-sm text-gray-500">กรอกข้อมูลเพื่อเริ่มต้นใช้งานระบบ</p>
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="user_name" value="ชื่อ-นามสกุล" />
                <TextInput
                    id="user_name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.user_name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="ระบุชื่อจริง-นามสกุล"
                />
                <InputError class="mt-2" :message="form.errors.user_name" />
            </div>

            <div class="mt-4">
                <InputLabel for="user_phone" value="เบอร์โทรศัพท์ (ใช้สำหรับเข้าสู่ระบบ)" />
                <TextInput
                    id="user_phone"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.user_phone"
                    required
                    placeholder="08xxxxxxxx"
                />
                <InputError class="mt-2" :message="form.errors.user_phone" />
            </div>

            <div class="mt-4">
                <InputLabel for="user_role" value="สมัครในฐานะ" />
                <select
                    id="user_role"
                    v-model="form.user_role"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                >
                    <option value="Owner">เกษตรกร (เจ้าของสัตว์)</option>
                    <option value="Vet">สัตวแพทย์</option>
                    <option value="Admin">ผู้ดูแลระบบ</option>
                </select>
            </div>

            <div class="mt-6 border-t pt-4 bg-gray-50 p-3 rounded-lg">
                <h3 class="font-medium text-gray-900 mb-2">📍 ข้อมูลที่อยู่</h3>
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <InputLabel for="address_detail" value="บ้านเลขที่" />
                        <TextInput id="address_detail" type="text" class="mt-1 block w-full" v-model="form.address_detail" />
                    </div>
                    <div>
                        <InputLabel for="moo" value="หมู่ที่" />
                        <TextInput id="moo" type="text" class="mt-1 block w-full" v-model="form.moo" />
                    </div>
                </div>

                <div class="mt-3">
                    <InputLabel for="sub_district" value="ตำบล" />
                    <TextInput id="sub_district" type="text" class="mt-1 block w-full" v-model="form.sub_district" required />
                </div>
                <div class="mt-3">
                    <InputLabel for="district" value="อำเภอ" />
                    <TextInput id="district" type="text" class="mt-1 block w-full" v-model="form.district" required />
                </div>
                <div class="mt-3">
                    <InputLabel for="province" value="จังหวัด" />
                    <TextInput id="province" type="text" class="mt-1 block w-full" v-model="form.province" required />
                </div>
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="รหัสผ่าน" />
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel for="password_confirmation" value="ยืนยันรหัสผ่าน" />
                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />
            </div>

            <div class="flex items-center justify-end mt-6">
                <Link
                    :href="route('login')"
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md"
                >
                    เป็นสมาชิกอยู่แล้ว?
                </Link>

                <PrimaryButton class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    สมัครสมาชิก
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>