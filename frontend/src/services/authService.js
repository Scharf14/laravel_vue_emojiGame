class AuthService {

    getToken() {
        return localStorage.getItem('token')
    }

    isAuthenticated() {
        const token = this.getToken()

        if (!token) return false

        return true
    }
}

export default new AuthService()