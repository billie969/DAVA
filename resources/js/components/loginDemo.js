/**
 * Komponen Alpine.js Pengalih Akun Uji Coba Login RBAC
 */
export function loginDemo(defaultEmail = 'admin@dava.go.id') {
    return {
        email: defaultEmail,
        password: 'password123',
        selectRole(userEmail, userPass) {
            this.email = userEmail;
            this.password = userPass;
        }
    };
}
