import react from '@vitejs/plugin-react'
import { defineConfig } from 'vite'

export default defineConfig({
  plugins: [react()],
  server: {
    // proxy: {
    //   '/api': {
    //     target: 'http://avi-dveri.local',   // <-- HTTP, не HTTPS
    //     headers: {
    //       'Host': 'avi-dveri.local'         // <-- явно говорим серверу, какой хост нужен
    //     }
    //     // changeOrigin не нужен
    //   }
    // }
  }
})