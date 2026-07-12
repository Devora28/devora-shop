<script setup>
    import Main from "@/Layouts/Main.vue";
    import {useCartStore} from "@/stores/cart.js";
    import {computed, onMounted, ref} from "vue";
    import CartSummary from "@/Components/CartSummary.vue";
    import axios from "axios";
    import {toast} from "vue-sonner";
    import {Head, router, useForm, usePage} from "@inertiajs/vue3";
    defineOptions({layout:Main});
    const page = usePage();
    const props = defineProps({
        addresses: Object,
        address: Number
    });
    const cart = useCartStore();
    const selectedAddressId = ref(props.address ?? null);
    const selectedAddress = computed(() => {
        return props.addresses.find(i => i.id === selectedAddressId.value) ?? null;
    });
    const setAddress = async (id) => {
        if (!id) return;
        try {
            await axios.post(route('select-address'),{
                checkout_address_id: id
            });
            selectedAddressId.value = id;
            toast.success('آدرس مورد نظر انتخاب شد');
        } catch (e) {
            toast.error('مشکلی در انتخاب آدرس پیش آمد');
        }
    }
    import {
        Dialog,
        DialogPanel,
        DialogTitle,
        TransitionChild,
        TransitionRoot
    } from '@headlessui/vue';
    const isAddressModalOpen = ref(false);
    const openAddressModal = () => {
        isAddressModalOpen.value = true;
    };
    const isRemoveModalOpen = ref(false);
    const removeAddressId = ref(null);
    const openRemoveModal = (address) => {
        removeAddressId.value = address;
        isAddressModalOpen.value = false;
        isRemoveModalOpen.value = true;
    };
    const closeAddressModal = () => {
        isAddressModalOpen.value = false;
    };
    const isEditModalOpen = ref(false);
    const isAddressAddModalOpen = ref(false)
    const openAddressAddModal = () => {
        isAddressAddModalOpen.value = true
    }
    const addForm = useForm({
        first_name: '',
        last_name: '',
        mobile: '',
        national_code: '',
        address: '',
        state: '',
        city: '',
        plaque: '',
        unit: '',
        postal_code: '',
    });
    const createAddress = () => {
        addForm.post(route('create-user-address'), {
            onSuccess: () => {
                isAddressAddModalOpen.value = false
                toast.success('آدرس جدید ثبت شد')
                addForm.reset()
            }
        });
    }
    const editForm = useForm({
        id: null,
        first_name: '',
        last_name: '',
        mobile: '',
        national_code: '',
        state: '',
        city: '',
        address: '',
        plaque: '',
        unit: '',
        postal_code: '',
    });
    const openEditModal = (address) => {
        editForm.defaults({
            id: address.id,
            first_name: address.first_name,
            last_name: address.last_name,
            mobile: address.mobile,
            national_code: address.national_code,
            state: address.state,
            city: address.city,
            address: address.address,
            plaque: address.plaque,
            unit: address.unit,
            postal_code: address.postal_code,
        });
        editForm.reset();
        isAddressModalOpen.value = false;
        isEditModalOpen.value = true;
    };
    const editAddress = () => {
        editForm.put(route('edit-user-address',{id:editForm.id}),{
            onSuccess: () => {
                isEditModalOpen.value = false;
                toast.success('آدرس مورد نظر به‌روزرسانی شد');
            }
        });
    }
    const deleteAddress = () => {
        router.delete(route('delete-user-address',{id:removeAddressId.value}),{
            onSuccess: () => {
                isRemoveModalOpen.value = false;
                toast.success('آدرس مورد نظر حذف شد');
            }
        });
    }
</script>

<template>
    <Head title="آدرس سفارش"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container pb-28 pt-6 lg:pb-10">
            <!--  Breadcrumb -->
            <div class="mb-2 rounded-lg bg-muted shadow lg:mb-6">
                <ol class="relative grid grid-cols-3 overflow-hidden rounded-lg">
                    <li
                        class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary/50 sm:text-sm md:text-base"
                    >
                        <div class="i-lucide-shopping-cart h-6 w-6 md:h-8 md:w-8"></div>
                        <p class="leading-none">سبد خرید</p>
                    </li>
                    <li
                        class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary sm:text-sm md:text-base"
                    >
                        <div
                            class="i-lucide-clipboard-pen-line h-6 w-6 md:h-8 md:w-8"
                        ></div>

                        <p class="leading-none">شیوه ارسال</p>
                    </li>
                    <li
                        class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary/50 sm:text-sm md:text-base"
                    >
                        <div class="i-lucide-credit-card h-6 w-6 md:h-8 md:w-8"></div>

                        <p class="leading-none">پرداخت</p>
                    </li>
                    <!--  for position set value 0 , 33.33% , 66.66%  -->
                    <div
                        class="absolute bottom-0 z-0 h-full w-1/3 touch-none bg-primary/10 transition-all duration-300"
                        style="inset-inline-start: 33.33%"
                    ></div>
                </ol>
            </div>
            <!-- Content -->
            <div class="grid grid-cols-12 gap-2 lg:gap-6">
                <div class="col-span-12 lg:col-span-8">
                    <div class="rounded-lg bg-muted p-4 shadow">
                        <div>
                            <div class="flex items-center justify-between gap-2 pb-4">
                                <h1 class="flex items-center gap-x-4 text-sm xs:text-base md:text-lg">
                                    آدرس تحویل سفارش
                                </h1>
                                <div>
                                    <button
                                        @click="openAddressAddModal"
                                        class="inline-flex items-center gap-1 text-sm text-primary duration-200 hover:text-primary/80"
                                        type="button"
                                    >
                                        <div class="i-material-symbols-add-location-alt-outline-rounded size-6"></div>
                                        <span> آدرس جدید </span>
                                    </button>
                                </div>
                            </div>
                            <div v-if="selectedAddress" class="mb-6">
                                <div class="relative block rounded-lg border p-4 shadow hover:border-border/50">
                                    <div class="mb-4 flex justify-between gap-x-2 sm:mb-2">
                                        <div class="line-clamp-1 text-sm text-text/95 xs:text-base">
                                            <div class="flex gap-1">
                                                <div class="flex min-w-fit">
                                                    <p>{{selectedAddress.state}},</p>
                                                    <p>{{selectedAddress.city}}</p>
                                                </div>
                                                <p>{{selectedAddress.address}}</p>
                                            </div>
                                            <div class="flex gap-1">
                                                <p> پلاک {{selectedAddress.plaque}}</p>
                                                <p> - واحد {{selectedAddress.unit}}</p>
                                                <p>- کد پستی {{selectedAddress.postal_code}}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between gap-x-2">
                                        <p class="line-clamp-1 text-sm text-text/60">
                                            {{selectedAddress.first_name && selectedAddress.last_name ? `${selectedAddress.first_name} ${selectedAddress.last_name}` : 'بی نام'}}
                                        </p>
                                        <div class="flex justify-end">
                                            <button
                                                @click="openAddressModal"
                                                type="button"
                                                class="inline-flex h-10 cursor-pointer items-center justify-center gap-1 whitespace-nowrap rounded-md bg-primary/10 px-4 py-3 text-sm font-medium text-primary transition-colors hover:bg-primary/20 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                                            >
                                                <div class="i-material-symbols-location-on-outline-rounded size-6"></div>
                                                تغییر
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="mb-6">
                                <button
                                    @click="openAddressModal"
                                    class="not-prose relative flex w-full cursor-pointer rounded-md border text-sm transition-all duration-150 hover:bg-background hover:text-primary disabled:cursor-not-allowed disabled:blur"
                                    type="button"
                                >
                                    <span class="w-full">
                                        <span class="relative flex h-20 w-full select-none items-center justify-center overflow-hidden rounded opacity-75">
                                            <svg class="absolute inset-0 h-full w-full stroke-border" fill="none">
                                                <defs>
                                                    <pattern
                                                        id="pattern-5c1e4f0e-62d5-498b-8ff0-cf77bb448c8e"
                                                        x="0"
                                                        y="0"
                                                        width="10"
                                                        height="10"
                                                        patternUnits="userSpaceOnUse">
                                                        <path
                                                            d="M-3 13 15-5M-5 5l18-18M-1 21 17 3">
                                                        </path>
                                                    </pattern>
                                                </defs>
                                                <rect
                                                    stroke="none"
                                                    fill="url(#pattern-5c1e4f0e-62d5-498b-8ff0-cf77bb448c8e)"
                                                    width="100%"
                                                    height="100%">
                                                </rect>
                                            </svg>
                                            <span class="z-10">
                                                انتخاب , تغییر یا ویرایش آدرس
                                            </span>
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2 pb-4">
                                <h2 class="flex items-center gap-x-4 text-sm xs:text-base md:text-lg">
                                    شیوه ارسال
                                </h2>
                            </div>
                            <fieldset v-if="selectedAddress" class="grid grid-cols-1 sm:grid-cols-1">
                                <legend class="sr-only">Delivery</legend>
                                <div>
                                    <input
                                        type="radio"
                                        name="delivery"
                                        value="delivery-1"
                                        id="delivery-1"
                                        class="peer hidden"
                                        checked
                                    />
                                    <label
                                        for="delivery-1"
                                        class="relative block h-[116px] cursor-pointer rounded-lg border p-4 shadow hover:border-border/50 peer-checked:border-primary"
                                    >
                                        <div class="mb-4 flex items-center justify-center gap-x-2 sm:mb-2">
                                            <p class="line-clamp-1 text-sm text-text/90 xs:text-base">
                                                تیپاکس
                                            </p>
                                            <img
                                                src="/images/tipax.avif"
                                                alt=""
                                                class="w-25"
                                            />
                                        </div>
                                        <div class="mb-1 text-primary text-center">
                                            <span>80,000</span>
                                            <span class="text-sm"> تومان</span>
                                        </div>
                                        <div class="text-sm text-primary text-center">
                                            <span> بالای 5,000,000 تومان رایگان </span>
                                        </div>
                                    </label>
                                </div>
                            </fieldset>
                            <div v-else class="relative">
                                <div class="h-20 bg-background blur-md"></div>
                                <div class="absolute inset-0 translate-y-1/3 text-center text-text/60">
                                    آدرسی انتخاب نشده
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <CartSummary
                    @checkout-summary="router.get(route('checkout-payment'))"
                />
            </div>
        </div>
    </main>
    <!-- Address Add modal -->
    <TransitionRoot appear :show="isAddressAddModalOpen" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="isAddressAddModalOpen = false"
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
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" />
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
                        <DialogPanel class="w-full max-w-xl overflow-hidden rounded-lg border bg-muted shadow">
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="md:text-lg">
                                        ثبت آدرس جدید
                                    </DialogTitle>
                                    <button
                                        type="button"
                                        @click="isAddressAddModalOpen = false"
                                        class="text-text/60 duration-300 hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                        <span class="sr-only">Close menu</span>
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
                                                    v-model="addForm.first_name"
                                                    type="text"
                                                    id="name"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        نام گیرنده
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.first_name" class="h-5 text-sm text-warning">
                                                {{addForm.errors.first_name}}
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
                                                    v-model="addForm.last_name"
                                                    type="text"
                                                    id="family"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        نام خانوادگی گیرنده
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.last_name" class="h-5 text-sm text-warning">
                                                {{addForm.errors.last_name}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Phone -->
                                    <div class="col-span-2 sm:col-span-1">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="phone"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="addForm.mobile"
                                                    type="text"
                                                    id="phone"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        شماره تماس گیرنده
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.mobile" class="h-5 text-sm text-warning">
                                                {{addForm.errors.mobile}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- National Code-->
                                    <div class="col-span-2 sm:col-span-1">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="nCode"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="addForm.national_code"
                                                    type="text"
                                                    id="nCode"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        کد ملی گیرنده
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.national_code" class="h-5 text-sm text-warning">
                                                {{addForm.errors.national_code}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Address -->
                                    <div class="col-span-2">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="address"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                    <textarea
                                        v-model="addForm.address"
                                        type="text"
                                        id="address"
                                        placeholder=" "
                                        rows="2"
                                        class="peer w-full resize-none rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                    ></textarea>
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        نشانی گیرنده
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.address" class="h-5 text-sm text-warning">
                                                {{addForm.errors.address}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Province -->
                                    <div class="col-span-2 sm:col-span-1">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="province"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="addForm.state"
                                                    type="text"
                                                    id="province"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        استان
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.state" class="h-5 text-sm text-warning">
                                                {{addForm.errors.state}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- City -->
                                    <div class="col-span-2 sm:col-span-1">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="city"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="addForm.city"
                                                    type="text"
                                                    id="city"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        شهر
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.city" class="h-5 text-sm text-warning">
                                                {{addForm.errors.city}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Building Number , Building Unit-->
                                    <div class="col-span-2 flex w-full items-center gap-x-4 gap-y-5 sm:col-span-1 sm:gap-6">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="bNumber"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="addForm.plaque"
                                                    type="text"
                                                    id="bNumber"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        پلاک
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.plaque" class="h-5 text-sm text-warning">
                                                {{addForm.errors.plaque}}
                                            </p>
                                        </div>
                                        <div class="w-full space-y-3">
                                            <label
                                                for="bUnit"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="addForm.unit"
                                                    type="text"
                                                    id="bUnit"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        واحد
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.unit" class="h-5 text-sm text-warning">
                                                {{addForm.errors.unit}}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Postal Code -->
                                    <div class="col-span-2 sm:col-span-1">
                                        <div class="w-full space-y-3">
                                            <label
                                                for="pCode"
                                                class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                            >
                                                <input
                                                    v-model="addForm.postal_code"
                                                    type="text"
                                                    id="pCode"
                                                    placeholder=" "
                                                    class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                />
                                                <span
                                                    class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                >
                                        کد پستی
                                    </span>
                                            </label>
                                            <p v-show="addForm.errors.postal_code" class="h-5 text-sm text-warning">
                                                {{addForm.errors.postal_code}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Footer -->
                                <div class="flex justify-end">
                                    <button
                                        @click="createAddress"
                                        type="button"
                                        class="btn-primary flex w-full items-center gap-1 px-4 py-3 md:w-auto"
                                    >
                                        <span class="i-material-symbols-add-location-alt-outline-rounded size-6"></span>
                                        <span>ثبت آدرس جدید</span>
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- Address Select modal -->
    <TransitionRoot appear :show="isAddressModalOpen" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="closeAddressModal"
        >
            <!-- Backdrop -->
            <TransitionChild
                as="template"
                enter="duration-300 ease-out"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="duration-200 ease-in"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" />
            </TransitionChild>
            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="duration-300 ease-out"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="duration-200 ease-in"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel
                            class="w-full max-w-xl overflow-hidden rounded-lg border bg-muted shadow"
                        >
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="text-lg">
                                        آدرس‌های شما
                                    </DialogTitle>
                                    <button
                                        @click="closeAddressModal"
                                        class="text-text/60 transition hover:text-text"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                    </button>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <ul v-if="addresses.length" class="space-y-4">
                                    <li
                                        v-for="address in addresses"
                                        :key="address.id"
                                    >
                                        <div class="relative rounded-lg border p-4 shadow hover:border-border/50">
                                            <div class="mb-4 flex justify-between gap-2">
                                                <div class="text-sm">
                                                    <div class="flex gap-1">
                                                        <span>{{ address.state }},</span>
                                                        <span>{{ address.city }}</span>
                                                        <span>{{ address.address }}</span>
                                                    </div>
                                                    <div class="flex gap-1">
                                                        <span>پلاک {{ address.plaque }}</span>
                                                        <span>واحد {{ address.unit }}</span>
                                                        <span>کدپستی {{ address.postal_code }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                                <p class="text-sm text-text/60">
                                                    {{
                                                        address.first_name && address.last_name
                                                            ? `${address.first_name} ${address.last_name}`
                                                            : 'بی‌نام'
                                                    }}
                                                </p>
                                                <div class="grid w-full grid-cols-2 gap-2 sm:w-fit sm:grid-cols-3">
                                                    <button
                                                        @click="openRemoveModal(address.id)"
                                                        type="button"
                                                        class="inline-flex h-8 w-full items-center justify-center gap-x-2 whitespace-nowrap rounded-md bg-warning/10 px-3 text-sm font-medium text-warning ring-offset-background transition-colors hover:bg-warning/20 focus-visible:outline-none focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50"
                                                    >
                                                        <div class="i-material-symbols-wrong-location-outline-rounded size-5"></div>
                                                        حذف
                                                    </button>
                                                    <button
                                                        @click="openEditModal(address)"
                                                        type="button"
                                                        class="inline-flex h-8 w-full items-center justify-center gap-x-2 whitespace-nowrap rounded-md bg-success/10 px-3 text-sm font-medium text-success ring-offset-background transition-colors hover:bg-success/20 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                                                    >
                                                        <div class="i-material-symbols-edit-location-alt-outline-rounded size-5"></div>
                                                        ویرایش
                                                    </button>
                                                    <button
                                                        @click="() => {
                                                        setAddress(address.id)
                                                        closeAddressModal()
                                                    }"
                                                        class="inline-flex h-8 w-full items-center justify-center gap-x-2 whitespace-nowrap rounded-md bg-primary/10 px-3 text-sm font-medium text-primary ring-offset-background transition-colors hover:bg-primary/20 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                                                    >
                                                        <div class="i-material-symbols-location-on-outline-rounded size-5"></div>
                                                        انتخاب
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                                <div v-else class="text-center">هیچ آدرسی برای شما وجود ندارد</div>
                                <div class="flex justify-end">
                                    <button
                                        @click="closeAddressModal"
                                        type="button"
                                        class="btn-warning w-full px-4 py-2 md:w-20"
                                    >
                                        <span> بستن </span>
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- Address Edit modal -->
    <TransitionRoot appear :show="isEditModalOpen" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="isEditModalOpen = false"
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
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" />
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
                        <DialogPanel class="relative w-full max-w-xl">
                            <div class="overflow-hidden rounded-lg border bg-muted shadow">
                                <!-- Header -->
                                <div class="px-4 py-5 sm:px-6">
                                    <div class="flex items-center justify-between">
                                        <DialogTitle class="md:text-lg">
                                            ویرایش آدرس
                                        </DialogTitle>
                                        <button
                                            type="button"
                                            @click="isEditModalOpen = false"
                                            class="text-text/60 duration-300 hover:text-text/95"
                                        >
                                            <div class="i-lucide-x size-6"></div>
                                            <span class="sr-only">Close menu</span>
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
                                                    for="nameEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.first_name"
                                                        type="text"
                                                        id="nameEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                                                        نام گیرنده
                                                    </span>
                                                </label>
                                                <p v-show="editForm.errors.first_name" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.first_name}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- Family -->
                                        <div class="col-span-2 sm:col-span-1">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="familyEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.last_name"
                                                        type="text"
                                                        id="familyEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                      نام خانوادگی گیرنده
                    </span>
                                                </label>
                                                <p v-show="editForm.errors.last_name" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.last_name}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- Phone -->
                                        <div class="col-span-2 sm:col-span-1">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="phoneEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.mobile"
                                                        type="text"
                                                        id="phoneEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                      شماره تماس گیرنده
                    </span>
                                                </label>
                                                <p v-show="editForm.errors.mobile" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.mobile}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- National Code-->
                                        <div class="col-span-2 sm:col-span-1">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="nCodeEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.national_code"
                                                        type="text"
                                                        id="nCodeEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                      کد ملی گیرنده
                    </span>
                                                </label>
                                                <p v-show="editForm.errors.national_code" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.national_code}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- Address -->
                                        <div class="col-span-2">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="addressEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <textarea
                                                        v-model="editForm.address"
                                                        type="text"
                                                        id="addressEdit"
                                                        placeholder=" "
                                                        rows="2"
                                                        class="peer w-full resize-none rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    >
                                                    </textarea>
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                                                        نشانی گیرنده
                                                    </span>
                                                </label>
                                                <p v-show="editForm.errors.address" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.address}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- Province -->
                                        <div class="col-span-2 sm:col-span-1">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="provinceEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.state"
                                                        type="text"
                                                        id="provinceEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                                                        استان
                                                    </span>
                                                </label>
                                                <p v-show="editForm.errors.state" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.state}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- City -->
                                        <div class="col-span-2 sm:col-span-1">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="cityEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.city"
                                                        type="text"
                                                        id="cityEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                                                        شهر
                                                    </span>
                                                </label>
                                                <p v-show="editForm.errors.city" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.city}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- Building Number , Building Unit-->
                                        <div class="col-span-2 flex w-full items-center gap-x-4 gap-y-5 sm:col-span-1 sm:gap-6">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="bNumberEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.plaque"
                                                        type="text"
                                                        id="bNumberEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                                                        پلاک
                                                    </span>
                                                </label>
                                                <p v-show="editForm.errors.plaque" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.plaque}}
                                                </p>
                                            </div>
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="bUnitEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.unit"
                                                        type="text"
                                                        id="bUnitEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                                                        واحد
                                                    </span>
                                                </label>
                                                <p v-show="editForm.errors.unit" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.unit}}
                                                </p>
                                            </div>
                                        </div>
                                        <!-- Postal Code -->
                                        <div class="col-span-2 sm:col-span-1">
                                            <div class="w-full space-y-3">
                                                <label
                                                    for="pCodeEdit"
                                                    class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                                                >
                                                    <input
                                                        v-model="editForm.postal_code"
                                                        type="text"
                                                        id="pCodeEdit"
                                                        placeholder=" "
                                                        class="peer w-full rounded-lg bg-transparent p-2 placeholder-transparent outline-none focus:ring-0 xs:px-4 xs:py-3"
                                                    />
                                                    <span
                                                        class="pointer-events-none absolute start-3 -translate-y-1/2 rounded-full bg-muted px-2 text-xs text-text/80 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:text-xs peer-focus:peer-placeholder-shown:top-0 xs:text-sm md:text-sm md:peer-placeholder-shown:text-base md:peer-focus:text-sm lg:start-5"
                                                    >
                      کد پستی
                    </span>
                                                </label>
                                                <p v-show="editForm.errors.postal_code" class="h-5 text-sm text-warning">
                                                    {{editForm.errors.postal_code}}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="border-t px-4 py-4 sm:px-6">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            @click="editAddress"
                                            type="button"
                                            class="btn-primary flex items-center gap-1 px-4 py-2"
                                        >
                                            <span class="i-material-symbols-edit-location-alt-outline-rounded size-6"></span>
                                            <span>ویرایش آدرس</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- Address Remove Modal -->
    <TransitionRoot appear :show="isRemoveModalOpen" as="template">
        <Dialog
            as="div"
            class="relative z-50"
            @close="isRemoveModalOpen = false"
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
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" />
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
                        <DialogPanel
                            class="w-full max-w-sm overflow-hidden rounded-lg border bg-muted shadow"
                        >
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="md:text-lg">
                                        حذف آدرس
                                    </DialogTitle>

                                    <button
                                        type="button"
                                        @click="isRemoveModalOpen = false"
                                        class="text-text/60 duration-300 hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                        <span class="sr-only">Close menu</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <p>آیا از حذف این آدرس اطمینان دارید؟</p>
                            </div>

                            <!-- Footer -->
                            <div class="border-t px-4 py-4 sm:px-6">
                                <div class="flex justify-end gap-4">
                                    <button
                                        type="button"
                                        @click="isRemoveModalOpen = false"
                                        class="btn-secondary w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        <span>انصراف</span>
                                    </button>

                                    <button
                                        type="button"
                                        @click="deleteAddress"
                                        class="btn-warning w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        <span>حذف آدرس</span>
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
