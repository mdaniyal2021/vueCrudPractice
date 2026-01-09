<template>
  <div class="p-6">
    <h2 class="text-2xl font-bold mb-4">All Students</h2>
    <table class="min-w-full border border-gray-300">
      <thead>
        <tr class="bg-gray-200">
          <th class="border px-4 py-2">ID</th>
          <th class="border px-4 py-2">Name</th>
          <th class="border px-4 py-2">Roll Number</th>
          <th class="border px-4 py-2">Phone</th>
          <th class="border px-4 py-2">Class</th>
          <th class="border px-4 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="student in students" :key="student.id">
          <td class="border px-4 py-2">{{ student.id }}</td>
          <td class="border px-4 py-2">{{ student.name }}</td>
          <td class="border px-4 py-2">{{ student.roll_number }}</td>
          <td class="border px-4 py-2">{{ student.phone }}</td>
          <td class="border px-4 py-2">{{ student.class }}</td>
          <td class="border px-4 py-2">
            <button @click="editStudent(student.id)"
                    class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 mr-2">
              Edit
            </button>

            <button @click="deleteStudent(student.id)"
                    class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  data() {
    return {
      students: []
    };
  },
  mounted() {
    this.fetchStudents(); // Fetch data when component mounts
  },
  methods: {
    // Fetch all students from Laravel backend
    async fetchStudents() {
      try {
        const response = await this.$axios.get('/students'); // GET request to /students
        this.students = response.data;
      } catch (error) {
        console.error(error);
        alert('Failed to fetch students.');
      }
    },

    // Redirect to edit page for selected student
    editStudent(id) {
      window.location.href = `/students/${id}/edit`; // Laravel edit route
    },

    // Delete student
    async deleteStudent(id) {
      if (!confirm('Are you sure you want to delete this student?')) return;

      try {
        const response = await this.$axios.delete(`/students/${id}`);
        if (response.data.success) {
          alert(response.data.message);
          this.fetchStudents(); // Refresh table
        } else {
          alert(response.data.message);
        }
      } catch (error) {
        console.error(error);
        alert('Failed to delete student.');
      }
    }
  }
}
</script>

<style>
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  padding: 10px;
  text-align: left;
}
</style>
