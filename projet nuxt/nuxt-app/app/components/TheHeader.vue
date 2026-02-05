<script setup>
const { loggedIn, user, clear} = useUserSession();

const loginWithGitHub = () => {
  // Redirect to the server route that initiates the GitHub OAuth flow
  window.location.href = "/api/auth/github";
};

const logout = async () => {
  await clear();
  // Optionally, redirect to homepage or login page
  // await navigateTo('/')
};
</script>

<template>
  <nav>
    <div v-if="loggedIn && user">
      Welcome, {{ user.name || user.login }}!
      <img
        v-if="user.avatarUrl"
        :src="user.avatarUrl"
        alt="User Avatar"
        width="30"
        height="30"
        style="border-radius: 50%; margin-left: 10px;"
      />
      <button @click="logout">Logout</button>
    </div>
    <div v-else>
      <button @click="loginWithGitHub">Login with GitHub</button>
    </div>
  </nav>
</template>