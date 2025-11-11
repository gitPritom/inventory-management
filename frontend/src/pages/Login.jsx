import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../services/api.js';

export default function Login() {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [loading, setLoading] = useState(false);
    const navigate = useNavigate();

    const handleLogin = async (e) => {
        e.preventDefault();
        setLoading(true);
        try {
            const res = await api.post('/login', { email, password });
            localStorage.setItem('token', res.data.token);
            navigate("/dashboard");
        } catch (err) {
            alert('Login failed. Check email/password.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div style={{ maxWidth: 360, margin: "64px auto" }}>
            <h2>Login</h2>
            <form onSubmit={handleLogin}>
                <label htmlFor="">Email</label>
                <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} required/>

                <label htmlFor="">Password</label>
                <input type="password" value={password} onChange={(e) => setPassword(e.target.value)} required style={{ width: '100%', marginBottom: 12 }}/>

                <button type='submit' disabled={loading}>
                    {loading ? 'Signing in..' : 'login'}
                </button>
            </form>
        </div>
    );
}