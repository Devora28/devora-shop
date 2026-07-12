import {defineStore} from "pinia";
import {computed, ref} from "vue";
import axios from "axios";
import debounce from "lodash.debounce";
import {router, usePage} from "@inertiajs/vue3";
import {toast} from "vue-sonner";
export const useCartStore = defineStore('cart', () => {
    const items = ref([]);
    const loading = ref(false);

    const count = computed(() =>
        items.value.reduce((sum,item) => sum + item.quantity,0)
    )
    const totalPrice = computed(() =>
        items.value.reduce((sum, item) => {
            return sum + (item.finalPrice * item.quantity)
        }, 0)
    )
    const page = usePage();
    const load = async () => {
        const user = page.props.auth.user
        if (user) {
            const { data } = await axios.get(route('get-cart'))
            items.value = data.items ?? [];
        } else {
            const data = localStorage.getItem('cart')
            items.value = data ? JSON.parse(data) : []
        }
    }
    const save = () => {
        localStorage.setItem('cart', JSON.stringify(items.value))
    }
    const add = async (product, variant = null, quantity = 1) => {
        if (quantity <= 0) return
        const user = page.props.auth.user;
        try {
            if (user) {
                await axios.post(route('add-cart'), {
                    product_id: product.id,
                    variant_id: variant?.id ?? null,
                    quantity
                });
                await load();
            }
            else {
                const existing = items.value.find(item =>
                    item.product_id === product.id &&
                    item.variant_id === (variant?.id ?? null)
                );
                if (existing) {
                    existing.quantity += quantity
                } else {
                    items.value.push({
                        product_id: product.id,
                        slug: product.slug,
                        variant_id: variant ? variant.id : null,
                        title: product.title,
                        image: product.main_image,
                        price: variant ? variant.price : product.price,
                        finalPrice: variant ? variant.price - (variant.price * product.discount / 100) : product.price - (product.price * product.discount / 100),
                        color: variant?.color_name || null,
                        size: variant?.size || null,
                        quantity
                    });
                }
                save();
            }
            toast.success('کالا به سبد خرید اضافه شد',{
                action: {
                    label: 'مشاهده سبد خرید',
                    onClick: () => router.get(route('checkout-cart'))
                }
            });
        } catch (e) {
            toast.error('خطا در افزودن به سبد خرید');
        }
    }
    const remove =  async (productId, variantId = null) => {
        const user = page.props.auth.user
        if (user) {
            await axios.post(route('delete-once-cart'),{
                product_id: productId,
                variant_id: variantId ?? null
            })
            await load();
            return
        }
        items.value = items.value.filter(item => {
            if (variantId) {
                return item.variant_id !== variantId;
            }
            return item.product_id !== productId;
        })
        if (items.value.length === 0) {
            localStorage.removeItem('cart')
        } else {
            save()
        }
    }
    const updateQty = debounce(async (productId, variantId, qty) => {
        if (qty <= 0) {
            await remove(productId,variantId);
            return;
        }
        const user = page.props.auth.user;
        if (user) {
            await axios.post(route('update-cart-item-quantity'),{
                product_id: productId,
                variant_id: variantId ?? null,
                quantity: qty
            });
            await load();
            return;
        }
        const item = items.value.find(i =>
            variantId
                ? i.variant_id === variantId
                : i.product_id === productId && !i.variant_id
        );
        if (!item) return;
        item.quantity = qty;
        save();
    },350)
    const clear = () => {
        localStorage.removeItem('cart');
        items.value = [];
    }
    const merge = async () => {
        if (!items.value.length) return
        loading.value = true
        try {
            await axios.post(route('merge-cart'),{
                items: items.value
            })
            clear();
            await load();
        } finally {
            loading.value = false
        }
    }
    return {
        items,
        loading,
        count,
        totalPrice,
        add,
        remove,
        updateQty,
        clear,
        load,
        merge
    }
});
