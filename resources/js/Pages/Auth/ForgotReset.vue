<script setup>
    import {toggleDark} from "@/Scripts/theme.js";
    import {Head, Link, useForm, usePage} from "@inertiajs/vue3";
    import {computed} from "vue";
    import {toast} from "vue-sonner";
    const page = usePage();
    const form = useForm({
        token: '',
        password: '',
        password_confirmation: '',
    });
    const validations = computed(() => ({
        length: form.password.length >= 8 && form.password.length <= 128,
        lowercase: /[a-z]/.test(form.password),
        uppercase: /[A-Z]/.test(form.password),
        number: /\d/.test(form.password),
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
    const submit = () => {
        form.token = page.props.token
        form.post(route('password.update'),{
            onSuccess: () => {
                toast.success(page.props.flash?.success);
            },
            onError: (error) => {
                console.log(error)
            }
        });
    }
</script>

<template>
    <Head title="بازنشانی رمزعبور"/>
    <div
        class="bg-dot-rgba(1,1,1,0.1) dark:bg-dot-rgba(254,254,255,0.1) relative flex min-h-screen w-full items-center justify-center overflow-x-hidden bg-background"
    >
        <div
            class="pointer-events-none absolute inset-0 flex items-center justify-center bg-background [mask-image:radial-gradient(ellipse_at_center,transparent_80%,black)] lg:[mask-image:radial-gradient(ellipse_at_center,transparent_20%,black)]"
        ></div>
        <!-- background -->
        <div
            class="pointer-events-none absolute inset-0 flex w-screen items-center justify-center overflow-hidden [mask-image:radial-gradient(transparent_15%,white)]"
        >
            <svg
                class="absolute left-0 top-0 h-full w-full stroke-black/10 stroke-[2] [mask-image:linear-gradient(transparent_15%,white,transparent_85%)] dark:stroke-white/10"
                data-n-ids='{"1a4MN34vH0:0":"1a4MN34vH0:0"}'
            >
                <rect
                    width="100%"
                    height="100%"
                    stroke-width="0"
                    fill="url(#grid-pattern-1a4MN34vH0:0)"
                ></rect>
                <svg>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="97"
                        y="97"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="385"
                        y="193"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="193"
                        y="289"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="673"
                        y="289"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="481"
                        y="385"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="1249"
                        y="97"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="1"
                        y="481"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="577"
                        y="481"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="1441"
                        y="385"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="1057"
                        y="289"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="961"
                        y="481"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                    <rect
                        stroke-width="0"
                        width="95"
                        height="95"
                        x="1249"
                        y="577"
                        class="pointer-events-auto fill-black/5 transition duration-500 hover:fill-black/10 dark:fill-white/5 dark:hover:fill-white/10"
                    ></rect>
                </svg>
                <defs>
                    <pattern
                        id="grid-pattern-1a4MN34vH0:0"
                        viewBox="0 0 64 64"
                        width="96"
                        height="96"
                        patternUnits="userSpaceOnUse"
                    >
                        <path d="M64 0H0V64" fill="none"></path>
                    </pattern>
                </defs>
            </svg>

            <svg
                width="1512"
                height="1714"
                viewBox="0 0 1512 1714"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                class="pointer-events-none absolute left-0 top-0 h-auto w-full lg:w-1/2"
            >
                <g clip-path="url(#clip0_143_13)">
                    <g filter="url(#filter0_f_143_13)">
                        <path
                            d="M1045.18 982.551C1129.83 903.957 204.996 477.237 -235.529 294L-339.645 584.211C59.2367 752.376 960.521 1061.15 1045.18 982.551Z"
                            fill="white"
                            fill-opacity="0.15"
                        ></path>
                    </g>
                </g>
                <defs>
                    <filter
                        id="filter0_f_143_13"
                        x="-595.645"
                        y="38"
                        width="1902.26"
                        height="1213.13"
                        filterUnits="userSpaceOnUse"
                        color-interpolation-filters="sRGB"
                    >
                        <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                        <feBlend
                            mode="normal"
                            in="SourceGraphic"
                            in2="BackgroundImageFix"
                            result="shape"
                        ></feBlend>
                        <feGaussianBlur
                            stdDeviation="64"
                            result="effect1_foregroundBlur_143_13"
                        ></feGaussianBlur>
                    </filter>
                    <clipPath id="clip0_143_13">
                        <rect width="1512" height="1714" fill="white"></rect>
                    </clipPath>
                </defs>
            </svg>
        </div>
        <div class="absolute left-2 top-2">
            <button @click="toggleDark" class="icon-btn h-10 w-10">
                <i class="i-carbon-moon !h-6 !w-6 dark:i-carbon-sun"></i>
            </button>
        </div>

        <div class="z-10 w-full py-10 xs:container">
            <div class="relative mx-auto bg-muted px-4 py-8 xs:max-w-[440px] xs:rounded-xl lg:px-10 lg:py-12">
                <!-- Return previous Section -->
                <Link
                    :href="route('login-password-page')"
                    class="absolute right-2 top-2 flex size-10 items-center justify-center rounded-full border bg-background text-primary duration-300 hover:bg-primary-btn hover:text-background xs:-right-2 xs:-top-2"
                >
                    <i class="i-carbon-chevron-right size-7 stroke-2"></i>
                </Link>
                <form @submit.prevent="submit" class="flex flex-col">
                    <!-- logo -->
                    <Link :href="route('home')" class="mb-10">
                        <img
                            src="/images/logo.png"
                            alt="logo"
                            class="mx-auto h-10 xs:h-12"
                        />
                    </Link>
                    <h1 class="mb-8 text-center font-medium xs:text-lg">
                        تغییر کلمه عبور
                    </h1>
                    <!-- password -->
                    <div class="mb-4 w-full space-y-3">
                        <label
                            for="password"
                            class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                        >
                            <input
                                v-model="form.password"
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
                        <p v-if="form.errors.email || form.errors.password" class="h-5 text-sm text-warning">
                            {{form.errors.email || form.errors.password}}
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
                            <ul class="select-none list-disc space-y-2 px-4 text-xs text-text/60 md:text-sm">
                                <li v-show="!validations.length">
                                    <p>حداقل 8 و حداکثر 128 حرف</p>
                                </li>
                                <li v-show="!validations.lowercase">
                                    <p>شامل یک حرف کوچک</p>
                                </li>
                                <li v-show="!validations.uppercase">
                                    <p>شامل یک حرف بزرگ</p>
                                </li>
                                <li v-show="!validations.number">
                                    <p>شامل عدد</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Confirm Password -->
                    <div class="mb-4 w-full space-y-3">
                        <label
                            for="confirm_password"
                            class="relative block w-full rounded-lg border bg-muted shadow-sm duration-300 focus-within:border-primary"
                        >
                            <input
                                v-model="form.password_confirmation"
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
                    <button type="submit" class="btn-primary py-3">تایید</button>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
