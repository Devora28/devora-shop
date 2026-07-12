<script setup>
    import Main from "@/Layouts/Main.vue";
    import ProfileSidebar from "@/Components/ProfileSidebar.vue";
    import {Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot} from "@headlessui/vue";
    import {computed, ref} from "vue";
    import {Head, useForm, usePage} from "@inertiajs/vue3";
    import {toast} from "vue-sonner";
    defineOptions({layout:Main});
    const props = defineProps({
        sidebarData: Object,
    });
    const page = usePage();
    const userFullName = computed(() => {
        const fullName = `${page.props.auth.user.first_name ?? ''} ${page.props.auth.user.last_name ?? ''}`.trim();
        return fullName.length > 0 ? fullName : 'خالی';
    });
    const userNationalCode = computed(() => {
        const nationalCode = page.props.auth.user.national_code ?? '';
        return nationalCode.length > 0 ? nationalCode : 'خالی';
    });
    const userMobile = computed(() => {
        const mobile = page.props.auth.user.mobile ?? '';
        return mobile.length > 0 ? mobile : 'خالی';
    });
    const userEmail = computed(() => {
        const email = page.props.auth.user.email ?? '';
        return email.length > 0 ? email : 'خالی';
    });
    const activeModal = ref(null);
    const openModal = (modal) => {
        activeModal.value = modal;
    };
    const closeModal = () => {
        activeModal.value = null;
    };
    const fullNameForm = useForm({
        first_name: '',
        last_name: ''
    });
    const nationalCodeForm = useForm({
        national_code: ''
    });
    const mobileForm = useForm({
        mobile: '',
    });
    const passwordForm = useForm({
        password: '',
        password_confirmation: '',
    });
    const validations = computed(() => ({
        length: passwordForm.password.length >= 8 && passwordForm.password.length <= 255,
        lowercase: /[a-z]/.test(passwordForm.password),
        uppercase: /[A-Z]/.test(passwordForm.password),
        number: /\d/.test(passwordForm.password),
    }));
    const validCount = computed(() => {
        return Object.values(validations.value).filter(Boolean).length;
    });
    const indicatorClasses = computed(() => {
        switch (validCount.value) {
            case 1:
                return ['bg-red-500', 'dark:bg-zinc-600', 'dark:bg-zinc-600', 'dark:bg-zinc-600']
            case 2:
                return ['bg-yellow-500', 'bg-yellow-500', 'dark:bg-zinc-600', 'dark:bg-zinc-600']
            case 3:
                return ['bg-sky-500', 'bg-sky-500', 'bg-sky-500', 'dark:bg-zinc-600']
            case 4:
                return [
                    'bg-green-500 dark:bg-green-400',
                    'bg-green-500 dark:bg-green-400',
                    'bg-green-500 dark:bg-green-400',
                    'bg-green-500 dark:bg-green-400',
                ]
            default:
                return ['dark:bg-zinc-600', 'dark:bg-zinc-600', 'dark:bg-zinc-600', 'dark:bg-zinc-600']
        }
    });
    const editFullName = () => {
        fullNameForm.patch(route('edit-full-name'),{
            onSuccess: () => {
                toast.success('نام و نام‌خانوادگی به‌روزرسانی شد');
                fullNameForm.reset();
                closeModal();
            }
        });
    }
    const editNationalCode = () => {
        nationalCodeForm.patch(route('edit-national-code'),{
            onSuccess: () => {
                toast.success('کد ملی به‌روزرسانی شد');
                nationalCodeForm.reset();
                closeModal();
            }
        });
    }
    const editMobile = () => {
        mobileForm.patch(route('edit-mobile'),{
            onSuccess: () => {
                toast.success('موبایل به‌روزرسانی شد');
                mobileForm.reset();
                closeModal();
            }
        });
    }
    const editPassword = () => {
        passwordForm.patch(route('edit-password'),{
            onSuccess: () => {
                toast.success('رمز‌عبور به‌روزرسانی شد');
                passwordForm.reset();
                closeModal();
            }
        });
    }
</script>

<template>
    <Head title="ویرایش اطلاعات کاربری"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container grid grid-cols-12 gap-4 pb-28 pt-10 lg:pb-10">
            <!-- Sidebar -->
            <ProfileSidebar
                :sidebar-data="sidebarData"
            />
            <!-- Content -->
            <div class="col-span-12 lg:col-span-9">
                <div class="rounded-lg bg-muted shadow">
                    <div class="py-5">
                        <div class="mb-16 flex justify-between px-5">
                            <h1 class="relative w-fit font-medium lg:text-lg">
                                اطلاعات حساب کاربری شما
                                <span
                                    class="absolute right-0 top-10 h-[3px] w-full animate-fill-border rounded-full bg-primary">
                                </span>
                            </h1>
                        </div>
                        <div class="grid grid-cols-2 gap-4 px-5">
                            <div class="col-span-2 sm:col-span-1">
                                <button
                                    @click="openModal('fullName')"
                                    class="w-full"
                                    type="button"
                                >
                                    <div class="relative rounded-lg border p-4 hover:border-border/50">
                                        <div class="flex justify-between">
                                            <div class="flex flex-col items-start gap-y-2">
                                                <div class="text-text/60">نام و نام خانوادگی</div>
                                                <div class="mr-2 text-text/80">{{userFullName}}</div>
                                            </div>

                                            <div class="i-lucide-pen size-5 text-primary"></div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <button
                                    @click="openModal('nationalCode')"
                                    class="w-full"
                                    type="button"
                                >
                                    <div
                                        class="relative rounded-lg border p-4 hover:border-border/50"
                                    >
                                        <div class="flex justify-between">
                                            <div class="flex flex-col items-start gap-y-2">
                                                <div class="text-text/60">کد ملی</div>
                                                <div class="mr-2 text-text/80">{{userNationalCode}}</div>
                                            </div>
                                            <div class="i-lucide-pen size-5 text-primary"></div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <button
                                    @click="openModal('mobile')"
                                    class="w-full"
                                    type="button"
                                >
                                    <div class="relative rounded-lg border p-4 hover:border-border/50">
                                        <div class="flex justify-between">
                                            <div class="flex flex-col items-start gap-y-2">
                                                <div class="text-text/60">شماره موبایل</div>
                                                <div class="mr-2 text-text/80">{{userMobile}}</div>
                                            </div>
                                            <div class="i-lucide-pen size-5 text-primary"></div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <button
                                    @click="openModal('email')"
                                    class="w-full"
                                    type="button"
                                >
                                    <div class="relative rounded-lg border p-4 hover:border-border/50">
                                        <div class="flex justify-between">
                                            <div class="flex flex-col items-start gap-y-2">
                                                <div class="text-text/60">ایمیل</div>
                                                <div class="mr-2 text-text/80">
                                                    {{userEmail}}
                                                </div>
                                            </div>
                                            <div class="i-lucide-pen size-5 text-primary"></div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                            <div class="col-span-2">
                                <button
                                    @click="openModal('password')"
                                    class="w-full"
                                    type="button"
                                >
                                    <div class="relative rounded-lg border p-4 hover:border-border/50">
                                        <div class="flex justify-between">
                                            <div class="flex flex-col items-start gap-y-2">
                                                <div class="text-text/60">کلمه عبور</div>
                                                <div class="mr-2 select-none text-text/80">
                                                    <label>
                                                        <input
                                                            type="password"
                                                            disabled
                                                            readonly
                                                            value="password"
                                                            class="cursor-pointer select-none bg-transparent"
                                                        />
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="i-lucide-pen size-5 text-primary"></div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Full name Modal -->
    <TransitionRoot appear :show="activeModal === 'fullName'" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="closeModal"
        >
            <!-- Backdrop -->
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"/>
            </TransitionChild>
            <!-- Modal -->
            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-md overflow-hidden rounded-lg border bg-muted shadow">
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="md:text-lg">
                                        تغییر نام و نام خانوادگی
                                    </DialogTitle>
                                    <button
                                        type="button"
                                        @click="closeModal"
                                        class="text-text/60 duration-300 hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                    </button>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <div class="mb-4 grid grid-cols-2 gap-x-4 gap-y-2 sm:gap-6 sm:gap-y-4">
                                    <!-- Name -->
                                    <div class="col-span-2 sm:col-span-1">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="name"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="fullNameForm.first_name"
                                                    type="text"
                                                    id="name"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                                    نام
                                                </span>
                                            </label>
                                            <p v-show="fullNameForm.errors.first_name" class="h-5 text-sm text-warning">
                                                {{fullNameForm.errors.first_name}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Family -->
                                    <div class="col-span-2 sm:col-span-1">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="family"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="fullNameForm.last_name"
                                                    type="text"
                                                    id="family"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                                    نام خانوادگی
                                                </span>
                                            </label>
                                            <p v-show="fullNameForm.errors.last_name" class="h-5 text-sm text-warning">
                                                {{fullNameForm.errors.last_name}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Footer -->
                                <div class="flex justify-end gap-4">
                                    <button
                                        @click="editFullName"
                                        type="button"
                                        class="btn-primary w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        ویرایش
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- National Code Modal -->
    <TransitionRoot appear :show="activeModal === 'nationalCode'" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="closeModal"
        >
            <!-- Backdrop -->
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"/>
            </TransitionChild>
            <!-- Modal -->
            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-md overflow-hidden rounded-lg border bg-muted shadow">
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="md:text-lg">
                                        تغییر کد ملی
                                    </DialogTitle>
                                    <button
                                        type="button"
                                        @click="closeModal"
                                        class="text-text/60 duration-300 hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                    </button>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <div class="mb-4">
                                <!-- National Code -->
                                <div>
                                    <div class="w-full space-y-3">
                                        <label
                                            for="nCode"
                                            class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                        >
                                            <input
                                                v-model="nationalCodeForm.national_code"
                                                type="text"
                                                id="nCode"
                                                placeholder=" "
                                                class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                            />
                                            <span
                                                class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                            >
                                                کد ملی
                                            </span>
                                        </label>
                                        <p v-show="nationalCodeForm.errors.national_code" class="h-5 text-sm text-warning">
                                            {{nationalCodeForm.errors.national_code}}
                                        </p>
                                    </div>
                                </div>
                            </div>
                                <!-- Footer -->
                                <div class="flex justify-end gap-4">
                                    <button
                                        @click="editNationalCode"
                                        type="button"
                                        class="btn-primary w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        ویرایش
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- Phone Modal -->
    <TransitionRoot appear :show="activeModal === 'mobile'" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="closeModal"
        >
            <!-- Backdrop -->
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"/>
            </TransitionChild>
            <!-- Modal -->
            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-md overflow-hidden rounded-lg border bg-muted shadow">
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="md:text-lg">
                                        تغییر موبایل
                                    </DialogTitle>
                                    <button
                                        type="button"
                                        @click="closeModal"
                                        class="text-text/60 duration-300 hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                    </button>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <div class="mb-4">
                                    <!-- mobile -->
                                    <div>
                                        <div class="w-full space-y-3">
                                            <label
                                                for="phone"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="mobileForm.mobile"
                                                    type="text"
                                                    id="phone"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                                    شماره موبایل
                                                </span>
                                            </label>
                                            <p v-show="mobileForm.errors.mobile" class="h-5 text-sm text-warning">
                                                {{mobileForm.errors.mobile}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Footer -->
                                <div class="flex justify-end gap-4">
                                    <button
                                        @click="editMobile"
                                        type="button"
                                        class="btn-primary w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        ویرایش
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- Email Modal -->
    <TransitionRoot appear :show="activeModal === 'email'" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="closeModal"
        >
            <!-- Backdrop -->
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"/>
            </TransitionChild>
            <!-- Modal -->
            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-md overflow-hidden rounded-lg border bg-muted shadow">
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="md:text-lg">
                                        تغییر ایمیل
                                    </DialogTitle>
                                    <button
                                        type="button"
                                        @click="closeModal"
                                        class="text-text/60 duration-300 hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                    </button>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <div class="mb-4">
                                    <!-- email -->
                                    <div>
                                        <div class="w-full space-y-3">
                                            <label
                                                for="email"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    type="text"
                                                    id="email"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                                    ایمیل
                                                </span>
                                            </label>
                                            <p class="h-5 text-sm text-warning">
                                                <!--                                این فیلد اجباری می باشد-->
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Footer -->
                                <div class="flex justify-end gap-4">
                                    <button
                                        type="button"
                                        class="btn-primary w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        ویرایش
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- Password Modal -->
    <TransitionRoot appear :show="activeModal === 'password'" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="closeModal"
        >
            <!-- Backdrop -->
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"/>
            </TransitionChild>
            <!-- Modal -->
            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-md overflow-hidden rounded-lg border bg-muted shadow">
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="md:text-lg">
                                        تغییر کلمه عبور
                                    </DialogTitle>
                                    <button
                                        type="button"
                                        @click="closeModal"
                                        class="text-text/60 duration-300 hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                    </button>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <!-- password -->
                                <div class="mb-4 w-full space-y-3">
                                    <label
                                        for="password"
                                        class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                    >
                                        <input
                                            v-model="passwordForm.password"
                                            dir="ltr"
                                            type="password"
                                            id="password"
                                            placeholder=" "
                                            class="peer w-full rounded-lg bg-transparent p-3 text-left placeholder-transparent outline-none focus:ring-0 xs:p-4"
                                        />
                                        <span
                                            class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                        >
                                            کلمه عبور جدید
                                        </span>
                                    </label>
                                    <p v-if="passwordForm.errors.password" class="h-5 text-sm text-warning">
                                        {{passwordForm.errors.password}}
                                    </p>
                                </div>
                                <!-- Validate -->
                                <div id="passwordValidation" class="mb-8">
                                    <div class="mb-4 flex items-center gap-x-2">
                                        <div
                                            v-for="(cls,index) in indicatorClasses"
                                            :key="index"
                                            class="h-[3px] w-full rounded-full"
                                            :class="cls">
                                        </div>
                                    </div>
                                    <div>
                                        <ul
                                            id="validationItems"
                                            class="select-none list-disc space-y-2 px-4 text-xs text-text/60 md:text-sm"
                                        >
                                            <li v-show="!validations.length" id="lengthValidation">
                                                <p>حداقل 8 و حداکثر 255 حرف</p>
                                            </li>
                                            <li v-show="!validations.lowercase" id="lowercaseValidation">
                                                <p>شامل یک حرف کوچک</p>
                                            </li>
                                            <li v-show="!validations.uppercase" id="uppercaseValidation">
                                                <p>شامل یک حرف بزرگ</p>
                                            </li>
                                            <li v-show="!validations.number" id="numberValidation">
                                                <p>شامل عدد</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Confirm Password -->
                                <div class="mb-4 space-y-3">
                                    <label
                                        for="confirm_password"
                                        class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                    >
                                        <input
                                            v-model="passwordForm.password_confirmation"
                                            dir="ltr"
                                            type="password"
                                            id="confirm_password"
                                            placeholder=" "
                                            class="peer w-full rounded-lg bg-transparent p-3 text-left placeholder-transparent outline-none focus:ring-0 xs:p-4"
                                        />
                                        <span
                                            class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                        >
                                            کلمه عبور جدید تکرار
                                        </span>
                                    </label>
                                </div>
                                <!-- Footer -->
                                <div class="flex justify-end gap-4">
                                    <button
                                        @click="editPassword"
                                        type="button"
                                        class="btn-primary w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        ویرایش
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<style scoped>

</style>
