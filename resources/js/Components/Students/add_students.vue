<template>
  <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-lg">
      <h2 class="text-2xl font-bold mb-6 text-center">Add Student</h2>
      <form @submit.prevent="addStudent" class="space-y-4">
        <!-- First Row -->
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block mb-1 font-medium">Student Name:</label>
            <input v-model="name" type="text" placeholder="Enter Name"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
          </div>

          <div>
            <label class="block mb-1 font-medium">Roll Number:</label>
            <input v-model="roll" type="text" placeholder="Enter Roll Number"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
          </div>
        </div>

        <!-- Second Row -->
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block mb-1 font-medium">Phone:</label>
            <input v-model="phone" type="tel" placeholder="Enter Phone"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
          </div>

          <div>
            <label class="block mb-1 font-medium">Class:</label>
            <input v-model="className" type="text" placeholder="Enter Class"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
          </div>
        </div>

        <!-- Button -->
        <div class="text-center mt-4">
          <button type="submit"
                  class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 transition-colors duration-300">
            Add Student
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      name: '',
      roll: '',
      phone: '',
      className: ''
    };
  },
  methods: {
    async addStudent() {
      try {
        const response = await axios.post('/students/store', {
          name: this.name,
          roll_number: this.roll,
          phone: this.phone,
          class: this.className
        });

        if (response.data.success) {
          alert(response.data.message); // Success alert
          location.reload(); // Reload page
        } else {
          alert(response.data.message); // Error alert
        }
      } catch (error) {
        if (error.response && error.response.data.message) {
          alert(error.response.data.message); // Backend validation message
        } else {
          alert('Something went wrong.'); // Generic error
        }
      }
    }
  }
}
</script>
