import { defineConfig } from 'vite'
import {fileURLToPath, URL} from 'node:url'
import vue from '@vitejs/plugin-vue'

// https://vite.dev/config/
export default defineConfig({
  plugins: [vue()],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src', import.meta.url)),
    },
  },
  server: {
    port: 5173, // tu peux changer le port si besoin
    strictPort: true, // échoue si le port est déjà utilisé
  },
  optimizeDeps: {
    include: [
      'vue',
      'vue-router',
      'pinia'
    ]
  }

})
