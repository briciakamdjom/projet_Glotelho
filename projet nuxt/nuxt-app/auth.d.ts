// auth.d.ts
import type { AxiosInstance } from 'axios'

declare module "#auth-utils" {
  interface User {
    githubId?: string;
    login?: string;
    name?: string;
    avatarUrl?: string;
    // Add any other custom fields you stored from GitHub
  }
  interface UserSession {
    loggedInAt?: number; // if you store this as a timestamp
    // Add any other custom fields to the session itself
  }
}

declare module '@nuxt/app' {
  interface NuxtApp {
    $axios: AxiosInstance
  }
}

export {};