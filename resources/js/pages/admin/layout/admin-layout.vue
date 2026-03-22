<script setup>
import adminNavbar from '../components/admin-navbar.vue';
import adminSidebar from '../components/admin-sidebar.vue';
</script>

<template>
    <div class="bg-gray-50 antialiased dark:bg-gray-900">
        <!-- Navbar -->
        <admin-navbar />
        <!-- Sidebar -->
        <admin-sidebar />

        <slot />
    </div>
</template>
