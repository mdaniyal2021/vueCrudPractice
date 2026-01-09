<template>
  <div class="container">
    <Sidebar @show-add="showAdd = true" @show-view="showAdd = false" />

    <div class="content">
      <view-students v-if="!showAdd" />
      <add-students v-else />
    </div>
  </div>
</template>

<script>
import Sidebar from '../layout/sidebar.vue';
import ViewStudents from '../students/view_students.vue';
import AddStudents from '../students/add_students.vue';
import EditStudents from '../students/edit_students.vue';


export default {
  components: {
    Sidebar,
    ViewStudents,
    AddStudents
  },
  data() {
    return {
      showAdd: false
    };
  }
}
</script>

<style>
.container {
  display: flex;
}
.content {
  flex: 1;
  padding: 20px;
}
</style>
