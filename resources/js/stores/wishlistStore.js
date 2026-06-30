import { defineStore } from 'pinia'
import axios from 'axios'

export const useWishlistStore = defineStore('wishlist', {
    state: () => ({
        items: [],
        loading: false,
        error: null
    }),

    getters: {
        totalItems: (state) => state.items.length,
        isInWishlist: (state) => (productId) => {
            return state.items.some(item => 
                item.product_id === productId || 
                item.product?.id === productId
            )
        }
    },

    actions: {
        async fetchWishlist() {
            try {
                this.loading = true
                this.error = null
                
                const token = localStorage.getItem('token')
                if (!token) {
                    this.items = []
                    return { success: false, message: 'Not authenticated' }
                }

                const response = await axios.get('/api/wishlist', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                })
                
                if (response.data.success) {
                    this.items = response.data.data || []
                }
                return response.data
            } catch (error) {
                console.error('Error fetching wishlist:', error)
                this.error = error.response?.data?.message || 'Failed to fetch wishlist'
                return { success: false, message: this.error }
            } finally {
                this.loading = false
            }
        },

        async addToWishlist(productId) {
            try {
                this.loading = true
                this.error = null
                
                const token = localStorage.getItem('token')
                if (!token) {
                    return { success: false, message: 'Not authenticated' }
                }

                const response = await axios.post('/api/wishlist', 
                    { product_id: productId },
                    {
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    }
                )
                
                if (response.data.success) {
                    await this.fetchWishlist()
                }
                return response.data
            } catch (error) {
                console.error('Error adding to wishlist:', error)
                this.error = error.response?.data?.message || 'Failed to add to wishlist'
                return { success: false, message: this.error }
            } finally {
                this.loading = false
            }
        },

        async removeFromWishlist(productId) {
            try {
                this.loading = true
                this.error = null
                
                const token = localStorage.getItem('token')
                if (!token) {
                    return { success: false, message: 'Not authenticated' }
                }

                const response = await axios.delete(`/api/wishlist/${productId}`, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                })
                
                if (response.data.success) {
                    this.items = this.items.filter(item => 
                        item.product_id !== productId && 
                        item.product?.id !== productId
                    )
                }
                return response.data
            } catch (error) {
                console.error('Error removing from wishlist:', error)
                this.error = error.response?.data?.message || 'Failed to remove from wishlist'
                return { success: false, message: this.error }
            } finally {
                this.loading = false
            }
        },

        async toggleWishlist(productId) {
            if (this.isInWishlist(productId)) {
                return await this.removeFromWishlist(productId)
            } else {
                return await this.addToWishlist(productId)
            }
        }
    }
})