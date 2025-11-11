import { useEffect } from 'react';
import { useNavigate } from 'react-router-dom';

export default function App({ children}) {
  const navigate = useNavigate();

  useEffect(() => {
    const token = localStorage.getItem("token");
    if(!token) navigate("/");
  }, [navigate]);

  return (
    <div style={{ padding: 24 }}>
      <header style={{ marginBottom:16, display:'flex', gap: 12 }}>
        <a href="/dashboard">Dashboard</a>
        <button onClick={() => {
          localStorage.removeItem('token');
          window.location.href = "/";
        }}>Logout</button>
      </header>
      { children }
    </div>
  );
}