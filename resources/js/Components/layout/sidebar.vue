<template>
  <div class="sidebar">
    <h2>Student Panel</h2>
    <ul>
      <li @click="$emit('show-view')">View Students</li>
      <li @click="$emit('show-add')">Add Student</li>
    </ul>
  </div>
</template>

<style>
.sidebar {
  width: 220px;
  height: 100vh;
  background: #1e1e2f;
  color: white;
  padding: 20px;
}
.sidebar ul {
  list-style: none;
  padding: 0;
}
.sidebar li {
  margin: 15px 0;
  cursor: pointer;
}
</style>
