<template>
  <div>
    <ProfilAdmin v-if="user.role === 'admin'" />
    <ProfilUser v-else />
  </div>
</template>

<script>
import ProfilAdmin from './ProfilAdmin.vue';
import ProfilUser from './ProfilUser.vue';

export default {
  components: { ProfilAdmin, ProfilUser },
  data() {
    return {
      user: {}, // les infos du user connecté
    };
  },
  mounted() {
    axios.get('/api/user') // Breeze expose souvent cette route
      .then(res => this.user = res.data)
      .catch(err => console.error(err));
  }
};
</script>
