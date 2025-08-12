<template>
    <header class="w-full p-4 border-b border-gray-100">
        Market Admin
    </header>
    <section class="flex min-h-screen">
        <aside class="w-1/4 bg-gray-900 ">
            <nav>
                <Link :href="route('dashboard')" class="block p-4 text-white border-b border-gray-500">Дашбоард</Link>
                <Link :href="route('admin.product-groups.index')" class="block p-4 text-white border-b border-gray-500">Группа продуктов</Link>
                <Link :href="route('admin.products.index')" class="block p-4 text-white border-b border-gray-500">Продукт</Link>
                <Link :href="route('admin.categories.index')" class="block p-4 text-white border-b border-gray-500">Категории</Link>
                <Link :href="route('admin.params.index')" class="block p-4 text-white border-b border-gray-500">Характериситики</Link>

            </nav>
        </aside>
        <article class="w-3/4 bg-gray-100 p-4">
            <slot />
        </article>
    </section>
    <footer>

    </footer>

</template>

<script setup>
import { Link } from '@inertiajs/vue3';

// export default {
//     name: 'AdminLayout',

//     components: {
//         Link
//     }
// }

</script>

<style scoped></style>