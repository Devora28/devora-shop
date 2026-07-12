<script setup>
    import {toggleDark} from "@/Scripts/theme.js";
    import {Head, Link, router, useForm, usePage} from "@inertiajs/vue3";
    import {computed, nextTick, onBeforeUnmount, onMounted, ref, watch} from "vue";
    import {toast} from "vue-sonner";
    const page = usePage();
    const otp = ref(['', '', '', '']);
    const inputs = ref([]);
    const onInput = (e, index) => {
        const value = e.target.value
        if (!/^[0-9]$/.test(value)){
            otp.value[index] = '';
            return
        }
        otp.value[index] = value
        if (index < otp.value.length - 1){
            nextTick(() => {
                inputs.value[index + 1]?.focus();
            })
        }
    }
    const onBackspace = (index) => {
        if (otp.value[index]){
            otp.value[index] = '';
            return
        }
        if (index > 0){
            nextTick(() => {
                inputs.value[index - 1]?.focus();
            })
        }
    }
    const form = useForm({
        otp: ''
    });
    const submitOtp = () => {
        form.transform((data)=> ({
            ...data,
            otp: otp.value.join('')
        })).post(route('verify-otp'),{
            onSuccess: () => {
                toast.success('ورود به حساب کاربری');
            }
        });
    }
    const timeLeft = ref(0);
    const otpExpire = ref(null);
    let timer = null;
    onMounted(() => {
        otpExpire.value = page.props.otp_expire || null;
    });
    watch(
        otpExpire,
        (newExpire) => {
            if (!newExpire) return;
            clearInterval(timer);
            const expireTime = new Date(newExpire).getTime();
            timer = setInterval(() => {
                const diff = expireTime - Date.now();

                if (diff <= 0) {
                    clearInterval(timer);
                    timeLeft.value = 0;
                    return;
                }
                timeLeft.value = diff;
            }, 1000);
        },
        { immediate: true }
    );
    const formatTime = computed(() => {
        const total = Math.floor(timeLeft.value / 1000);
        const minutes = Math.floor(total / 60);
        const seconds = total % 60;
        return `${minutes}:${seconds.toString().padStart(2, "0")}`;
    });
    const resendOtp = () => {
        router.post(route("resend-otp"), {}, {
            onSuccess: (page) => {
                otpExpire.value = page.props.otp_expire;
                toast.success("کد یکبار مصرف مجددا ارسال شد");
            },
            onError: () => {
                toast.error("خطا در ارسال کد");
            },
        });
    };
    onBeforeUnmount(() => {
        if (timer) clearInterval(timer);
    });
</script>

<template>
    <Head title="ورود / ثبت نام"/>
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
            <div
                class="relative mx-auto bg-muted px-4 py-8 xs:max-w-[440px] xs:rounded-xl lg:px-10 lg:py-12"
            >
                <!-- Return previous Section -->
                <Link
                    :href="route('auth-page')"
                    class="absolute right-2 top-2 flex size-10 items-center justify-center rounded-full border bg-background text-primary duration-300 hover:bg-primary-btn hover:text-background xs:-right-2 xs:-top-2"
                >
                    <i class="i-carbon-chevron-right size-7 stroke-2"></i>
                </Link>
                <form @submit.prevent="submitOtp" class="flex flex-col">
                    <!-- logo -->
                    <Link :href="route('home')" class="mb-10">
                        <img
                            src="/images/logo.png"
                            alt="logo"
                            class="mx-auto h-10 xs:h-12"
                        />
                    </Link>
                    <h1 class="mb-8 text-center font-medium xs:text-lg">
                        کد تایید را وارد کنید
                    </h1>
                    <!-- otp -->
                    <div class="mb-4 w-full space-y-6">
                        <div
                            id="otp-form"
                            class="flex items-center justify-between gap-x-2"
                            dir="ltr"
                        >
                            <input
                                v-for="(digit, index) in otp"
                                :key="index"
                                ref="inputs"
                                v-model="otp[index]"
                                type="text"
                                inputmode="numeric"
                                maxlength="1"
                                class="otp-input h-14 w-14 rounded-lg border bg-muted text-center text-lg xs:h-16 xs:w-16 md:text-xl"
                                @input="onInput($event, index)"
                                @keydown.backspace="onBackspace(index)"
                            />
                        </div>
                        <p v-if="form.errors.otp" class="h-5 text-sm text-warning">{{form.errors.otp}}</p>
                    </div>
                    <ul class="mb-6 space-y-4">
                        <li>
                            <p v-if="timeLeft > 0" class="text-sm text-primary/60" id="countdownSection">
                                زمان باقی‌مانده تا ارسال مجدد
                                <span id="countdown" class="font-bold">{{formatTime}}</span>
                            </p>
                            <button
                                v-else
                                type="button"
                                @click="resendOtp"
                                id="resendButton"
                                class="text-sm text-primary"
                            >
                                <span> ارسال مجدد کد تایید </span>
                                <span>
                                    <svg class="h-5 w-5">
                                        <use xlink:href="#chevron-left" />
                                    </svg>
                                </span>
                            </button>
                        </li>
                        <li>
                            <Link :href="route('login-password-page')" class="flex items-center gap-1 text-sm text-primary duration-200 hover:text-primary/80">
                                ورود با کلمه عبور
                                <i class="i-carbon-chevron-left size-4"></i>
                            </Link>
                        </li>
                    </ul>
                    <button type="submit" class="btn-primary py-3">
                        تایید
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
