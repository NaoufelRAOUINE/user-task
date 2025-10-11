import { defineStore } from "pinia";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null, // infos utlisateur,
    token: null, // token d'authentification JWT
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
  },
  actions: {
    async login(email, password) {
       try {

        const res = await fetch('http://localhost:8000/api/login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, password }),
                   
        })

        if (!res.ok) throw new Error('Login failed')

        const data = await res.json()
        this.token = data.token
        this.user = data.user
        localStorage.setItem('token', this.token)
      } catch (err) {
        console.error(err)
        throw err
      }
    },
    logout() {
      this.user = null;
      this.token = null;
      localStorage.removeItem("token");
    },
    loadToken() {
      const token = localStorage.getItem("token");
      if (token) {
        this.token = token;
      }
    },
  },
});
