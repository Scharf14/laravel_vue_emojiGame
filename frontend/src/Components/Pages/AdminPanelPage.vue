<script setup>
import Layout from "@/Components/Layout.vue";
import AdminPanel from "@/Components/AdminPanel.vue";

</script>

<template>
  <Layout>
    <div class="admin-wrapper">
      <AdminPanel/>
    </div>
  </Layout>
</template>

<style scoped>
.admin-wrapper {
  display: flex;
  justify-content: center;
  margin-top: 140px;
}
</style>