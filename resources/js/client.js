import axios from 'axios'

const client = axios.create({
    baseURL: 'http://localhost:8000/api',
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json'
    }
})

// Request interceptor - add token
client.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token')
        if (token) {
            config.headers.Authorization = `Bearer ${token}`
        }
        return config
    },
    (error) => Promise.reject(error)
)

// Response interceptor - handle BOM
client.interceptors.response.use(
    (response) => {
        // Check if response data is a string and remove BOM
        if (typeof response.data === 'string') {
            response.data = response.data.replace(/^\uFEFF/, '').replace(/^\uFFFE/, '').replace(/^ï»¿/, '')
        }
        return response
    },
    (error) => {
        return Promise.reject(error)
    }
)

export default client