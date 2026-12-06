// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  css: [
    'bootstrap/dist/css/bootstrap.min.css',
    'bootstrap-icons/font/bootstrap-icons.css',
    '~/assets/css/main.css',
    '~/assets/css/custom.css'
  ],
  devtools: { enabled: true },
  
  plugins: [
    '~/plugins/auth.client.js',
    '~/plugins/bootstrap.client.js'
  ],
  
  imports: {
    dirs: ['composables']
  },

  postcss: {
    plugins: {
      '@tailwindcss/postcss': {},
      autoprefixer: {}
    }
  },

  pages: true,
  experimental: {
    payloadExtraction: false
  },
  nitro: {
    preset: 'static',
    prerender: {
      failOnError: false,
      ignore: ['/test']
    }
  },
  vite: {
    define: {
      global: 'globalThis'
    }
  },
  ssr: true,
  runtimeConfig: {
    public: {
      apiBase: 'https://tickets-api-eb7o.onrender.com/api'
    }
  },
  
  app: {
    head: {
      htmlAttrs: { lang: 'ar', dir: 'rtl' },
      title: 'نظام إدارة التذاكر',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'description', content: 'نظام إدارة التذاكر والمشاريع' }
      ]
    }
  }
})
